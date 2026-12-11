<?php
/**
 * Plugin Name: PottFuchs Parken
 * Description: Eigene Tabelle mit Parkhäusern und Parkplätzen (OpenStreetMap) für "Parken in der Nähe". Version 0.2.0: nur Daten und Import (eine oder mehrere Städte je Datei), keine Anzeige für Besucher.
 * Version: 0.2.0
 * Author: PottFuchs
 * License: GPL-2.0-or-later
 * Requires PHP: 7.4
 *
 * Schutzgrenzen: berührt weder rg_places noch Suche, Filter, Ranking, Sitemaps, REST oder App.
 * Datenquelle: OpenStreetMap (ODbL), (c) OpenStreetMap-Mitwirkende.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PF_PARKEN_VERSION', '0.2.0');
define('PF_PARKEN_DB_VERSION', '1');
define('PF_PARKEN_DIR', plugin_dir_path(__FILE__));

/* ---------------------------------------------------------------
 * Tabelle
 * ------------------------------------------------------------- */

function pf_parken_table() {
    global $wpdb;
    return $wpdb->prefix . 'rg_parking';
}

function pf_parken_install() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $t = pf_parken_table();
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE {$t} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  osm_type char(1) NOT NULL,
  osm_id bigint(20) unsigned NOT NULL,
  kind varchar(10) NOT NULL,
  name varchar(190) NOT NULL DEFAULT '',
  city varchar(120) NOT NULL DEFAULT '',
  municipality_slug varchar(100) NOT NULL DEFAULT '',
  lat decimal(10,7) NOT NULL,
  lng decimal(10,7) NOT NULL,
  capacity int(10) unsigned DEFAULT NULL,
  access varchar(20) NOT NULL DEFAULT '',
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY osm_key (osm_type,osm_id),
  KEY geo (lat,lng),
  KEY muni (municipality_slug)
) {$charset};";
    dbDelta($sql);
    update_option('pf_parken_db_version', PF_PARKEN_DB_VERSION, false);
}

register_activation_hook(__FILE__, 'pf_parken_install');

add_action('plugins_loaded', function () {
    if (get_option('pf_parken_db_version') !== PF_PARKEN_DB_VERSION) {
        pf_parken_install();
    }
});

/* ---------------------------------------------------------------
 * Reine Hilfsfunktionen (ohne Datenbank, testbar)
 * ------------------------------------------------------------- */

function pf_parken_haversine_m($lat1, $lng1, $lat2, $lng2) {
    $r = 6371000.0;
    $p1 = deg2rad($lat1);
    $p2 = deg2rad($lat2);
    $dp = deg2rad($lat2 - $lat1);
    $dl = deg2rad($lng2 - $lng1);
    $a = pow(sin($dp / 2), 2) + cos($p1) * cos($p2) * pow(sin($dl / 2), 2);
    return 2 * $r * asin(min(1.0, sqrt($a)));
}

/**
 * Sortiert Kandidaten: Parkhäuser/Tiefgaragen zuerst, dann Flächenparkplätze, je nach Entfernung.
 * $rows: Liste von Arrays mit id, kind, name, lat, lng, capacity.
 */
function pf_parken_rank($rows, $lat, $lng, $radius_m, $limit) {
    $out = array();
    foreach ((array) $rows as $r) {
        $d = pf_parken_haversine_m($lat, $lng, (float) $r['lat'], (float) $r['lng']);
        if ($d > $radius_m) {
            continue;
        }
        $out[] = array(
            'id'         => (int) $r['id'],
            'kind'       => (string) $r['kind'],
            'name'       => (string) $r['name'],
            'lat'        => (float) $r['lat'],
            'lng'        => (float) $r['lng'],
            'capacity'   => isset($r['capacity']) && $r['capacity'] !== null ? (int) $r['capacity'] : null,
            'distance_m' => (int) round($d),
        );
    }
    usort($out, function ($a, $b) {
        $ga = $a['kind'] === 'garage' ? 0 : 1;
        $gb = $b['kind'] === 'garage' ? 0 : 1;
        if ($ga !== $gb) {
            return $ga <=> $gb;
        }
        if ($a['distance_m'] !== $b['distance_m']) {
            return $a['distance_m'] <=> $b['distance_m'];
        }
        return $a['id'] <=> $b['id'];
    });
    return array_slice($out, 0, max(1, (int) $limit));
}

/**
 * Prüft und bereinigt den Inhalt einer Datendatei. Gibt null bei Fehler zurück ($err gesetzt).
 * Zwei Formate:
 *  - Eine Stadt: "city", "municipality_slug" und "items" (ohne "m" je Eintrag).
 *  - Mehrere Städte: "cities" {slug: Name} und "items" mit "m" (Kürzel) je Eintrag.
 * Rückgabe: array('groups' => array(slug => array('city' => Name, 'rows' => array(...))), 'skipped' => n, 'total' => n)
 */
function pf_parken_normalize($data, &$err) {
    $err = '';
    if (!is_array($data) || empty($data['items']) || !is_array($data['items'])) {
        $err = 'Keine Einträge in der Datei.';
        return null;
    }
    $cities = array();
    if (isset($data['cities']) && is_array($data['cities'])) {
        foreach ($data['cities'] as $k => $v) {
            $ck = sanitize_title((string) $k);
            $cv = sanitize_text_field((string) $v);
            if ($ck !== '' && $cv !== '') {
                $cities[$ck] = $cv;
            }
        }
    }
    $defaultSlug = sanitize_title(isset($data['municipality_slug']) ? (string) $data['municipality_slug'] : '');
    $defaultCity = sanitize_text_field(isset($data['city']) ? (string) $data['city'] : '');
    if ($defaultSlug !== '' && $defaultCity !== '') {
        $cities[$defaultSlug] = $defaultCity;
    } else {
        $defaultSlug = '';
    }
    if (!$cities) {
        $err = 'Stadt oder Kürzel (municipality_slug) fehlt in der Datei.';
        return null;
    }
    $groups = array();
    $seen = array();
    $skipped = 0;
    $total = 0;
    foreach ($data['items'] as $it) {
        if (!is_array($it)) {
            $skipped++;
            continue;
        }
        $slug = isset($it['m']) ? sanitize_title((string) $it['m']) : $defaultSlug;
        $type = isset($it['t']) ? (string) $it['t'] : '';
        $id   = isset($it['i']) ? (int) $it['i'] : 0;
        $kind = isset($it['k']) ? (string) $it['k'] : '';
        $lat  = isset($it['la']) ? (float) $it['la'] : 0.0;
        $lng  = isset($it['lo']) ? (float) $it['lo'] : 0.0;
        if ($slug === '' || !isset($cities[$slug]) || !in_array($type, array('n', 'w', 'r'), true) || $id <= 0 || !in_array($kind, array('garage', 'surface'), true)) {
            $skipped++;
            continue;
        }
        if ($lat < 50.0 || $lat > 53.0 || $lng < 5.5 || $lng > 9.0) {
            $skipped++;
            continue;
        }
        $key = $type . $id;
        if (isset($seen[$key])) {
            $skipped++;
            continue;
        }
        $seen[$key] = true;
        $name = sanitize_text_field(isset($it['n']) ? (string) $it['n'] : '');
        $name = function_exists('mb_substr') ? mb_substr($name, 0, 190) : substr($name, 0, 190);
        $cap = null;
        if (isset($it['c']) && is_numeric($it['c']) && (int) $it['c'] > 0 && (int) $it['c'] < 100000) {
            $cap = (int) $it['c'];
        }
        $access = substr(sanitize_key(isset($it['a']) ? (string) $it['a'] : ''), 0, 20);
        if (!isset($groups[$slug])) {
            $groups[$slug] = array('city' => $cities[$slug], 'rows' => array());
        }
        $groups[$slug]['rows'][] = array(
            'type' => $type, 'id' => $id, 'kind' => $kind, 'name' => $name,
            'lat' => $lat, 'lng' => $lng, 'cap' => $cap, 'access' => $access,
        );
        $total++;
    }
    if (!$groups) {
        $err = 'Keine gültigen Einträge in der Datei.';
        return null;
    }
    return array('groups' => $groups, 'skipped' => $skipped, 'total' => $total);
}

/* ---------------------------------------------------------------
 * Import
 * ------------------------------------------------------------- */

/**
 * Liest eine Datendatei ein. Gibt array(bool ok, string Meldung) zurück.
 * Nur die eigene Tabelle wird verändert. Je Stadt der Datei werden Einträge, die nicht mehr in der Datei stehen, entfernt.
 * Städte, die nicht in der Datei vorkommen, bleiben unberührt. Vor dem Schreiben wird jede Stadt geprüft;
 * hat eine Stadt weniger als die Hälfte der bisherigen Einträge, wird alles abgebrochen und nichts verändert.
 */
function pf_parken_import_file($path) {
    global $wpdb;
    if (!is_readable($path) || filesize($path) > 20 * 1024 * 1024) {
        return array(false, 'Datei nicht lesbar oder größer als 20 MB.');
    }
    $data = json_decode((string) file_get_contents($path), true);
    if (!is_array($data)) {
        return array(false, 'Datei ist kein gültiges JSON.');
    }
    $err = '';
    $norm = pf_parken_normalize($data, $err);
    if (!$norm) {
        return array(false, $err);
    }
    pf_parken_install_if_missing();
    $t = pf_parken_table();
    foreach ($norm['groups'] as $slug => $g) {
        $existing = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$t} WHERE municipality_slug = %s", $slug));
        $new = count($g['rows']);
        if ($existing > 0 && $new < $existing * 0.5) {
            return array(false, 'Abbruch bei ' . $g['city'] . ': Die Datei hat nur ' . $new . ' Einträge, in der Tabelle stehen ' . $existing . '. Nichts verändert.');
        }
    }
    $now = current_time('mysql');
    $written = 0;
    $deleted = 0;
    foreach ($norm['groups'] as $slug => $g) {
        foreach (array_chunk($g['rows'], 100) as $chunk) {
            $vals = array();
            foreach ($chunk as $r) {
                $capSql = $r['cap'] === null ? 'NULL' : '%d';
                $args = array($r['type'], $r['id'], $r['kind'], $r['name'], $g['city'], $slug, sprintf('%.7F', $r['lat']), sprintf('%.7F', $r['lng']));
                if ($r['cap'] !== null) {
                    $args[] = $r['cap'];
                }
                $args[] = $r['access'];
                $args[] = $now;
                $vals[] = $wpdb->prepare("(%s,%d,%s,%s,%s,%s,%s,%s,{$capSql},%s,%s)", $args);
            }
            $sql = "INSERT INTO {$t} (osm_type,osm_id,kind,name,city,municipality_slug,lat,lng,capacity,access,updated_at) VALUES "
                . implode(',', $vals)
                . " ON DUPLICATE KEY UPDATE kind=VALUES(kind),name=VALUES(name),city=VALUES(city),municipality_slug=VALUES(municipality_slug),lat=VALUES(lat),lng=VALUES(lng),capacity=VALUES(capacity),access=VALUES(access),updated_at=VALUES(updated_at)";
            if ($wpdb->query($sql) === false) {
                return array(false, 'Datenbankfehler bei ' . $g['city'] . ': ' . $wpdb->last_error);
            }
            $written += count($chunk);
        }
        $deleted += (int) $wpdb->query($wpdb->prepare("DELETE FROM {$t} WHERE municipality_slug = %s AND updated_at < %s", $slug, $now));
    }
    return array(true, count($norm['groups']) . ' Stadt/Städte: ' . $written . ' Einträge eingelesen, ' . $deleted . ' alte entfernt, ' . $norm['skipped'] . ' ungültige übersprungen.');
}

function pf_parken_install_if_missing() {
    global $wpdb;
    $t = pf_parken_table();
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $t)) !== $t) {
        pf_parken_install();
    }
}

/* ---------------------------------------------------------------
 * Abfrage für spätere Anzeige (Schritt 2). Wird bisher nirgends aufgerufen.
 * ------------------------------------------------------------- */

/**
 * Nächste Parkmöglichkeiten um einen Punkt. Parkhäuser zuerst, dann Flächenparkplätze, je nach Entfernung.
 * Gibt eine leere Liste zurück, wenn nichts gefunden wird oder die Tabelle fehlt.
 */
function pf_parken_nearby($lat, $lng, $radius_m = 800, $limit = 3) {
    global $wpdb;
    $lat = (float) $lat;
    $lng = (float) $lng;
    $radius_m = max(100, min(3000, (int) $radius_m));
    $limit = max(1, min(10, (int) $limit));
    if ($lat == 0.0 && $lng == 0.0) {
        return array();
    }
    $t = pf_parken_table();
    $dlat = $radius_m / 111320.0;
    $cos = max(0.2, cos(deg2rad($lat)));
    $dlng = $radius_m / (111320.0 * $cos);
    $rows = $wpdb->get_results($wpdb->prepare(
        "SELECT id, kind, name, lat, lng, capacity FROM {$t} WHERE lat BETWEEN %f AND %f AND lng BETWEEN %f AND %f LIMIT 300",
        $lat - $dlat, $lat + $dlat, $lng - $dlng, $lng + $dlng
    ), ARRAY_A);
    if (!$rows) {
        return array();
    }
    return pf_parken_rank($rows, $lat, $lng, $radius_m, $limit);
}

/* ---------------------------------------------------------------
 * Verwaltungsseite: Werkzeuge > PottFuchs Parken
 * ------------------------------------------------------------- */

function pf_parken_data_files() {
    $files = array();
    foreach ((array) glob(PF_PARKEN_DIR . 'data/*.json') as $p) {
        $files['bundled:' . basename($p)] = $p;
    }
    $up = wp_upload_dir();
    if (!empty($up['basedir'])) {
        foreach ((array) glob(trailingslashit($up['basedir']) . 'pottfuchs-parken/*.json') as $p) {
            $files['upload:' . basename($p)] = $p;
        }
    }
    ksort($files);
    return $files;
}

add_action('admin_menu', function () {
    add_management_page('PottFuchs Parken', 'PottFuchs Parken', 'manage_options', 'pottfuchs-parken', 'pf_parken_admin_page');
});

add_action('admin_post_pf_parken_import', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Keine Berechtigung.');
    }
    check_admin_referer('pf_parken_import');
    $key = isset($_POST['file']) ? sanitize_text_field(wp_unslash($_POST['file'])) : '';
    $files = pf_parken_data_files();
    if (!isset($files[$key])) {
        $msg = array(false, 'Unbekannte Datei.');
    } else {
        $msg = pf_parken_import_file($files[$key]);
    }
    set_transient('pf_parken_notice_' . get_current_user_id(), $msg, 120);
    wp_safe_redirect(admin_url('tools.php?page=pottfuchs-parken'));
    exit;
});

function pf_parken_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    global $wpdb;
    pf_parken_install_if_missing();
    $t = pf_parken_table();
    $notice = get_transient('pf_parken_notice_' . get_current_user_id());
    if ($notice) {
        delete_transient('pf_parken_notice_' . get_current_user_id());
        echo '<div class="notice ' . ($notice[0] ? 'notice-success' : 'notice-error') . '"><p>' . esc_html($notice[1]) . '</p></div>';
    }
    $stats = $wpdb->get_results("SELECT municipality_slug, city, SUM(kind = 'garage') AS g, SUM(kind = 'surface') AS s, MAX(updated_at) AS u FROM {$t} GROUP BY municipality_slug, city ORDER BY city", ARRAY_A);
    echo '<div class="wrap"><h1>PottFuchs Parken</h1>';
    echo '<p>Version ' . esc_html(PF_PARKEN_VERSION) . '. Parkhäuser und Parkplätze für „Parken in der Nähe“. Diese Version speichert nur Daten, Besucher sehen noch nichts.</p>';
    echo '<h2>Gespeicherte Daten</h2>';
    if (!$stats) {
        echo '<p>Noch keine Daten eingelesen.</p>';
    } else {
        echo '<table class="widefat striped" style="max-width:700px"><thead><tr><th>Stadt</th><th>Parkhäuser</th><th>Parkplätze</th><th>Stand</th></tr></thead><tbody>';
        foreach ($stats as $r) {
            echo '<tr><td>' . esc_html($r['city']) . '</td><td>' . (int) $r['g'] . '</td><td>' . (int) $r['s'] . '</td><td>' . esc_html($r['u']) . '</td></tr>';
        }
        echo '</tbody></table>';
    }
    echo '<h2>Datendateien</h2>';
    $files = pf_parken_data_files();
    if (!$files) {
        echo '<p>Keine Dateien gefunden.</p>';
    } else {
        echo '<p>Mitgelieferte Dateien und eigene Dateien aus <code>wp-content/uploads/pottfuchs-parken/</code>.</p>';
        foreach ($files as $key => $path) {
            echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="margin:6px 0">';
            wp_nonce_field('pf_parken_import');
            echo '<input type="hidden" name="action" value="pf_parken_import">';
            echo '<input type="hidden" name="file" value="' . esc_attr($key) . '">';
            echo '<code>' . esc_html($key) . '</code> (' . esc_html(size_format((int) filesize($path))) . ') ';
            echo '<button type="submit" class="button button-primary">Einlesen</button>';
            echo '</form>';
        }
    }
    echo '<p style="margin-top:20px;color:#555">Datenquelle: OpenStreetMap, © OpenStreetMap-Mitwirkende (ODbL). Einlesen ersetzt die Einträge der jeweiligen Stadt, sonst wird nichts verändert.</p>';
    echo '</div>';
}
