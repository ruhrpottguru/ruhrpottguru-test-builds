<?php
/**
 * Plugin Name: PottFuchs Overpass-Wartezeit und Ausweichserver
 * Description: Places-Kommunen-Synchronisation (OSM/Overpass): (1) Wartezeit 22 -> 40 s, (2) probiert vor den bisherigen drei Servern zuerst overpass.kumi.systems; klappt das nicht, laeuft alles wie bisher. Aendert keine Daten, keine Abfragen, kein Places-Plugin.
 * Version: 1.1.0
 * Author: PottFuchs
 *
 * Hintergrund (19.11.2026): Seit 14.11. gelingen nur ca. 1-2 von ~95 Laeufen pro Tag (cURL error 28, HTTP 502).
 * Auch mit 40 s Wartezeit antworten die drei fest eingebauten Server oft nicht. Deshalb ein vierter Server als erste Wahl.
 * Wirkt nur auf Kommunen-Sync-Abfragen: Hosts overpass.private.coffee / maps.mail.ru / overpass-api.de, Pfad /api/interpreter,
 * Abfragetext enthaelt 'rpgNwArea'. Rollback: Plugin deaktivieren (oder v1.0.0 einspielen).
 * Abschalten des Ausweichservers: add_filter('pottfuchs_overpass_extra_providers', '__return_empty_array');
 */
if (!defined('ABSPATH')) exit;

if (!function_exists('pottfuchs_overpass_is_sync_request')) {
    function pottfuchs_overpass_is_sync_request($args, $url) {
        if (!is_array($args) || !is_string($url)) return false;
        $host = (string) wp_parse_url($url, PHP_URL_HOST);
        if (!in_array($host, array('overpass.private.coffee', 'maps.mail.ru', 'overpass-api.de'), true)) return false;
        if (strpos($url, '/api/interpreter') === false) return false;
        $body = isset($args['body']) ? $args['body'] : '';
        $data = is_array($body) ? (isset($body['data']) ? (string) $body['data'] : '') : (string) $body;
        return strpos($data, 'rpgNwArea') !== false;
    }
}

if (!function_exists('pottfuchs_overpass_timeout_args')) {
    function pottfuchs_overpass_timeout_args($args, $url) {
        if (!pottfuchs_overpass_is_sync_request($args, $url)) return $args;
        $limit = (int) apply_filters('pottfuchs_overpass_timeout_seconds', 40);
        $limit = max(22, min(60, $limit));
        if (!isset($args['timeout']) || (float) $args['timeout'] < $limit) $args['timeout'] = $limit;
        return $args;
    }
    add_filter('http_request_args', 'pottfuchs_overpass_timeout_args', 20, 2);
}

if (!function_exists('pottfuchs_overpass_extra_first')) {
    // Greift bei der ersten Anfrage des Places-Plugins (Host overpass.private.coffee). Gibt eine fertige, geprueft gueltige Antwort
    // eines Ausweichservers zurueck oder false (dann laeuft die normale Kette unveraendert weiter).
    function pottfuchs_overpass_extra_first($pre, $args, $url) {
        static $busy = false;
        if ($pre !== false || $busy) return $pre;
        if ((string) wp_parse_url($url, PHP_URL_HOST) !== 'overpass.private.coffee') return $pre;
        if (!pottfuchs_overpass_is_sync_request($args, $url)) return $pre;
        $providers = apply_filters('pottfuchs_overpass_extra_providers', array('https://overpass.kumi.systems/api/interpreter'));
        if (!is_array($providers) || !$providers) return $pre;
        $busy = true;
        try {
            foreach ($providers as $provider) {
                $provider = (string) $provider;
                if (strpos($provider, 'https://') !== 0) continue;
                $try = $args;
                $try['timeout'] = 35;
                $response = wp_remote_post($provider, $try);
                if (is_wp_error($response)) continue;
                $code = (int) wp_remote_retrieve_response_code($response);
                $payload = json_decode((string) wp_remote_retrieve_body($response), true);
                if ($code < 200 || $code >= 300 || !is_array($payload) || !isset($payload['elements']) || !is_array($payload['elements']) || !empty($payload['remark'])) continue;
                $busy = false;
                return $response;
            }
        } catch (\Throwable $e) {
            // bei jedem Fehler normal weiter
        }
        $busy = false;
        return $pre;
    }
    add_filter('pre_http_request', 'pottfuchs_overpass_extra_first', 10, 3);
}
