<?php

/**
 * Admin-only, noindex style guide.
 */

namespace App;

/**
 * True when the current request is the style guide page.
 */
function is_style_guide(): bool
{
    if (! function_exists('is_page') || ! is_page()) {
        return false;
    }

    $template = function_exists('get_page_template_slug') ? (string) get_page_template_slug() : '';

    return $template === 'tpl-style-guide.blade.php'
        || (function_exists('is_page_template') && is_page_template('tpl-style-guide.blade.php'));
}

/**
 * Create the style guide page if it is missing.
 */
function ensure_style_guide_page(): void
{
    if (! function_exists('get_page_by_path') || ! function_exists('wp_insert_post')) {
        return;
    }

    $existing = get_page_by_path('style-guide');

    if ($existing instanceof \WP_Post) {
        $template = (string) get_page_template_slug($existing->ID);

        if ($template !== 'tpl-style-guide.blade.php') {
            update_post_meta($existing->ID, '_wp_page_template', 'tpl-style-guide.blade.php');
        }

        return;
    }

    $id = wp_insert_post([
        'post_title' => 'Style guide',
        'post_name' => 'style-guide',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_content' => '',
    ], true);

    if (! is_wp_error($id) && $id) {
        update_post_meta($id, '_wp_page_template', 'tpl-style-guide.blade.php');
    }
}

add_action('after_switch_theme', __NAMESPACE__.'\\ensure_style_guide_page');
add_action('admin_init', __NAMESPACE__.'\\ensure_style_guide_page');

/**
 * Only logged-in administrators may open the style guide.
 */
add_action('template_redirect', function () {
    if (! is_style_guide()) {
        return;
    }

    if (current_user_can('manage_options')) {
        return;
    }

    global $wp_query;

    $wp_query->set_404();
    status_header(404);
    nocache_headers();

    include get_query_template('404');
    exit;
});

/**
 * Keep the style guide out of search indexes.
 *
 * @param  array<string, bool>  $robots
 * @return array<string, bool>
 */
add_filter('wp_robots', function (array $robots) {
    if (! is_style_guide()) {
        return $robots;
    }

    $robots['noindex'] = true;
    $robots['nofollow'] = true;

    return $robots;
});
