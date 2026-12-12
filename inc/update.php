<?php

function coffin_is_valid_version($version)
{
    return is_string($version) && (bool) preg_match('/^\d+\.\d+\.\d+(?:-[0-9A-Za-z.-]+)?$/', $version);
}

function coffin_get_latest_version()
{
    $cached = get_transient('coffin_latest');
    if ($cached !== false) {
        return coffin_is_valid_version($cached) ? $cached : false;
    }

    $response = wp_remote_get('https://v.wpista.com/latest?theme=coffin', [
        'timeout'   => 5,
        'sslverify' => true,
    ]);

    if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
        // Short negative cache so upstream outages never block admin page loads
        set_transient('coffin_latest', 'error', HOUR_IN_SECONDS);
        return false;
    }

    $body   = json_decode(wp_remote_retrieve_body($response), true);
    $latest = (is_array($body) && isset($body['version'])) ? trim((string) $body['version']) : '';

    if (!coffin_is_valid_version($latest)) {
        set_transient('coffin_latest', 'error', HOUR_IN_SECONDS);
        return false;
    }

    set_transient('coffin_latest', $latest, DAY_IN_SECONDS);
    return $latest;
}

function coffin_is_get_new()
{
    $latest = coffin_get_latest_version();
    if (!$latest) {
        return false;
    }
    return version_compare(COFFIN_VERSION, $latest, '<');
}

function coffin_maybe_show_update_notice()
{
    global $coffinSetting;

    if (!current_user_can('update_themes')) {
        return;
    }

    if (!$coffinSetting->get_setting('auto_update')) {
        return;
    }

    $latest = coffin_get_latest_version();
    if (!$latest || !version_compare(COFFIN_VERSION, $latest, '<')) {
        return;
    }

    add_thickbox();
    $upgrade_url = wp_nonce_url(
        add_query_arg(
            [
                'action'    => 'coffin_theme_update',
                'TB_iframe' => 'true',
                'width'     => '772',
                'height'    => '312',
            ],
            admin_url('admin-ajax.php')
        ),
        'coffin_theme_update'
    );

    printf(
        '<div class="notice notice-info"><p>%s <a class="thickbox" href="%s">%s</a></p></div>',
        esc_html(
            sprintf(
                __('A new version of Coffin (%1$s) is available (current: %2$s). Please back up your files before upgrading.', 'Coffin'),
                $latest,
                COFFIN_VERSION
            )
        ),
        esc_url($upgrade_url),
        esc_html__('Confirm upgrade', 'Coffin')
    );
}
if (is_admin()) {
    add_action('admin_notices', 'coffin_maybe_show_update_notice');
}

/**
 * Rename GitHub tag archive folder (Coffin-x.y.z) back to Coffin during upgrade.
 */
function coffin_fix_github_source_folder($source, $remote_source, $upgrader, $hook_extra)
{
    global $wp_filesystem;

    if (!isset($hook_extra['theme']) || $hook_extra['theme'] !== 'Coffin') {
        return $source;
    }

    $corrected = trailingslashit($remote_source) . 'Coffin/';
    if ($source !== $corrected && $wp_filesystem && $wp_filesystem->move($source, $corrected)) {
        return $corrected;
    }

    return $source;
}

add_action('wp_ajax_coffin_theme_update', 'coffin_theme_update_callback');
function coffin_theme_update_callback()
{
    if (!current_user_can('update_themes')) {
        wp_die(esc_html__('You do not have permission to update themes.', 'Coffin'), 403);
    }

    check_ajax_referer('coffin_theme_update');

    $version = coffin_get_latest_version();
    if (!$version) {
        wp_die(esc_html__('Unable to determine latest theme version.', 'Coffin'), 500);
    }

    include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

    $slug          = 'Coffin';
    $download_link = 'https://github.com/bigfa/Coffin/archive/refs/tags/v' . rawurlencode($version) . '.zip';

    delete_site_transient('update_themes');

    $themes  = wp_get_themes();
    $current = (object) [
        'last_checked' => time(),
        'checked'      => [],
        'response'     => [],
        'translations' => [],
    ];

    foreach ($themes as $stylesheet => $theme_obj) {
        $current->checked[$stylesheet] = $theme_obj->get('Version');
    }

    $current->response[$slug] = [
        'theme'       => $slug,
        'new_version' => $version,
        'url'         => 'https://github.com/bigfa/Coffin',
        'package'     => $download_link,
    ];

    set_site_transient('update_themes', $current);

    $title = __('Update Theme', 'Coffin');
    $nonce = 'upgrade-theme_' . $slug;
    $url   = 'update.php?action=upgrade-theme&theme=' . rawurlencode($slug);
    $theme = $slug;

    add_filter('upgrader_source_selection', 'coffin_fix_github_source_folder', 10, 4);
    $upgrader = new Theme_Upgrader(new Theme_Upgrader_Skin(compact('title', 'nonce', 'url', 'theme')));
    $upgrader->upgrade($slug);
    remove_filter('upgrader_source_selection', 'coffin_fix_github_source_folder', 10, 4);

    exit;
}
