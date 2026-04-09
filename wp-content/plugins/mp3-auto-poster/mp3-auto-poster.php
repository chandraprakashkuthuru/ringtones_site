<?php
/*
Plugin Name: Auto Ringtone Importer
Description: Automatically fetches ringtone pages and creates posts from download links.
Version: 1.2
*/

if (!defined('ABSPATH')) exit;

// Schedule event on activation
register_activation_hook(__FILE__, function () {
    if (!wp_next_scheduled('ari_cron_event')) {
        wp_schedule_event(time(), 'hourly', 'ari_cron_event');
    }
});

// Clear schedule on deactivation
register_deactivation_hook(__FILE__, function () {
    wp_clear_scheduled_hook('ari_cron_event');
});

// Cron job hook
add_action('ari_cron_event', 'ari_fetch_ringtones');

// Also allow running after WP loads (for local testing)
add_action('init', 'ari_fetch_ringtones');

function ari_fetch_ringtones() {

    $url = 'https://www.downringtone.com/ringtones/telugu.html';

    $response = wp_remote_get($url);
    if (is_wp_error($response)) {
        echo "Request failed";
        return;
    }

    $html = wp_remote_retrieve_body($response);

    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    @$dom->loadHTML($html);
    libxml_clear_errors();

    $links = $dom->getElementsByTagName('a');

    $count = 0;

    foreach ($links as $link) {
        $href  = $link->getAttribute('href');
        $title = trim($link->nodeValue);

        if (!empty($href) && strpos($href, 'download') !== false) {

            $full_url = 'https://www.downringtone.com' . $href;

            if (empty($title)) $title = "Ringtone " . rand(1000,9999);

            // Prevent duplicates
            if (function_exists('post_exists') && post_exists($title)) continue;

            wp_insert_post([
                'post_title'   => sanitize_text_field($title),
                'post_content' => 'Download here: <a href="' . esc_url($full_url) . '" target="_blank">Click to Download</a>',
                'post_status'  => 'publish',
                'post_type'    => 'post'
            ]);

            $count++;
        }
    }

    echo "Imported $count post(s)<br>";
}