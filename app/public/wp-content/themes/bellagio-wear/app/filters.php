<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});

/**
 * Breadcrumb separators match the design comps (` / `).
 *
 * @param  array<string, mixed>  $defaults
 * @return array<string, mixed>
 */
add_filter('woocommerce_breadcrumb_defaults', function (array $defaults) {
    $defaults['delimiter'] = ' <span class="woocommerce-breadcrumb__sep">/</span> ';
    $defaults['wrap_before'] = '<nav class="woocommerce-breadcrumb mpx-product-breadcrumb" aria-label="Breadcrumb">';
    $defaults['wrap_after'] = '</nav>';

    return $defaults;
});

/**
 * Disable FlexSlider’s built-in thumbnail strip — theme uses Alpine thumbs.
 *
 * @param  array<string, mixed>  $options
 * @return array<string, mixed>
 */
add_filter('woocommerce_single_product_carousel_options', function (array $options) {
    $options['controlNav'] = false;

    return $options;
});

/**
 * Brand page chrome. Post meta kogler_brand, or a dedicated brand template.
 *
 * @param  array<int, string>  $classes
 * @return array<int, string>
 */
add_filter('body_class', function (array $classes) {
    if (! function_exists('App\\helpers')) {
        return $classes;
    }

    $brand = \App\helpers()->brandTheme();

    if ($brand !== '') {
        $classes[] = 'brand-' . sanitize_html_class($brand);
    }

    return $classes;
});

/**
 * Native select for kogler_brand. The Brand Page template reads this.
 */
add_action('add_meta_boxes_page', function () {
    add_meta_box(
        'kogler_brand',
        __('Brand', 'sage'),
        function (\WP_Post $post) {
            $current = (string) get_post_meta($post->ID, 'kogler_brand', true);
            $choices = [
                '' => __('Default (site navy)', 'sage'),
                'kogler-sleep' => __('Kögler Sleep', 'sage'),
                'goliath-steel' => __('Goliath Steel', 'sage'),
                'kogler-outdoor' => __('Kögler Outdoor', 'sage'),
            ];

            wp_nonce_field('kogler_brand_save', 'kogler_brand_nonce');
            echo '<p><label for="kogler-brand-select">' . esc_html__('Brand theme for the Brand Page template.', 'sage') . '</label></p>';
            echo '<div class="kogler-brand-field">';
            echo '<select id="kogler-brand-select" name="kogler_brand">';

            foreach ($choices as $value => $label) {
                printf(
                    '<option value="%s"%s>%s</option>',
                    esc_attr($value),
                    selected($current, $value, false),
                    esc_html($label)
                );
            }

            echo '</select>';
            echo '</div>';
        },
        'page',
        'side'
    );
});

/**
 * The closed select sizes itself to its longest option, which is wider
 * than the block-editor sidebar and makes that column scroll sideways.
 */
add_action('admin_head', function () {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;

    if (! $screen || $screen->base !== 'post' || $screen->post_type !== 'page') {
        return;
    }

    echo '<style>
        #kogler_brand .inside { min-width: 0; max-width: 100%; }
        #kogler_brand .inside p { max-width: 100%; overflow-wrap: break-word; }
        #kogler_brand .kogler-brand-field { display: grid; grid-template-columns: minmax(0, 1fr); max-width: 100%; }
        #kogler_brand select { box-sizing: border-box; width: 100%; max-width: 100%; min-width: 0; }
    </style>';
});

add_action('save_post_page', function ($post_id) {
    if (! isset($_POST['kogler_brand_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['kogler_brand_nonce'])), 'kogler_brand_save')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (! current_user_can('edit_page', $post_id)) {
        return;
    }

    $brand = isset($_POST['kogler_brand']) ? sanitize_text_field(wp_unslash($_POST['kogler_brand'])) : '';
    $allowed = ['kogler-sleep', 'goliath-steel', 'kogler-outdoor'];

    if (! in_array($brand, $allowed, true)) {
        delete_post_meta($post_id, 'kogler_brand');

        return;
    }

    update_post_meta($post_id, 'kogler_brand', $brand);
});

/**
 * Ordering cards on the Goliath Steel brand page.
 * The repeater is label, headline, and detail. It only appears once ACF
 * is installed, and only on a Brand Page set to Goliath Steel.
 */
add_action('acf/init', function () {
    // Previous site field groups are no longer registered.
    return;

    if (! function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_kogler_goliath_ordering',
        'title' => __('Goliath Ordering Information', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_goliath_ordering',
                'label' => __('Ordering Information', 'sage'),
                'name' => 'goliath_ordering',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => __('Add card', 'sage'),
                'sub_fields' => [
                    [
                        'key' => 'field_kogler_goliath_ordering_label',
                        'label' => __('Label', 'sage'),
                        'name' => 'label',
                        'type' => 'text',
                        'instructions' => __('Stored in normal case. The page uppercases it.', 'sage'),
                    ],
                    [
                        'key' => 'field_kogler_goliath_ordering_headline',
                        'label' => __('Headline', 'sage'),
                        'name' => 'headline',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_kogler_goliath_ordering_detail',
                        'label' => __('Detail', 'sage'),
                        'name' => 'detail',
                        'type' => 'textarea',
                        'rows' => 2,
                        'new_lines' => '',
                    ],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'tpl-brand-page.blade.php',
                ],
                [
                    'param' => 'kogler_brand',
                    'operator' => '==',
                    'value' => 'goliath-steel',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_who_we_are',
        'title' => __('Who We Are Sections', 'sage'),
        'fields' => [
            ['key' => 'field_wwa_brands_title', 'label' => __('Our Brands Title', 'sage'), 'name' => 'wwa_brands_title', 'type' => 'text'],
            ['key' => 'field_wwa_brands_intro', 'label' => __('Our Brands Intro', 'sage'), 'name' => 'wwa_brands_intro', 'type' => 'textarea', 'rows' => 2, 'new_lines' => ''],
            ['key' => 'field_wwa_we_are_title', 'label' => __('We Are Title', 'sage'), 'name' => 'wwa_we_are_title', 'type' => 'text'],
            ['key' => 'field_wwa_we_are_intro', 'label' => __('We Are Intro', 'sage'), 'name' => 'wwa_we_are_intro', 'type' => 'textarea', 'rows' => 2, 'new_lines' => ''],
            ['key' => 'field_wwa_we_serve_title', 'label' => __('We Serve Title', 'sage'), 'name' => 'wwa_we_serve_title', 'type' => 'text'],
            ['key' => 'field_wwa_we_serve_intro', 'label' => __('We Serve Intro', 'sage'), 'name' => 'wwa_we_serve_intro', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
            ['key' => 'field_wwa_hours_title', 'label' => __('Hours Title', 'sage'), 'name' => 'wwa_hours_title', 'type' => 'text', 'instructions' => __('End the title with HOURS to keep that word in the italic style.', 'sage')],
            ['key' => 'field_wwa_hours_intro', 'label' => __('Hours Intro', 'sage'), 'name' => 'wwa_hours_intro', 'type' => 'textarea', 'rows' => 2, 'new_lines' => ''],
            ['key' => 'field_wwa_leadership_title', 'label' => __('Leadership Title', 'sage'), 'name' => 'wwa_leadership_title', 'type' => 'text'],
            ['key' => 'field_wwa_leadership_intro', 'label' => __('Leadership Intro', 'sage'), 'name' => 'wwa_leadership_intro', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
            ['key' => 'field_wwa_cta_intro', 'label' => __('Closing Intro', 'sage'), 'name' => 'wwa_cta_intro', 'type' => 'textarea', 'rows' => 2, 'new_lines' => ''],
        ],
        'location' => [
            [
                [
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'tpl-who-we-are.blade.php',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_outdoor_products',
        'title' => __('Outdoor Products', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_outdoor_products',
                'label' => __('Outdoor Products', 'sage'),
                'name' => 'outdoor_products',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => __('Add product', 'sage'),
                'sub_fields' => [
                    [
                        'key' => 'field_kogler_outdoor_product_title',
                        'label' => __('Title', 'sage'),
                        'name' => 'title',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_kogler_outdoor_product_image',
                        'label' => __('Image', 'sage'),
                        'name' => 'image',
                        'type' => 'image',
                        'return_format' => 'id',
                        'preview_size' => 'medium',
                        'library' => 'all',
                    ],
                    [
                        'key' => 'field_kogler_outdoor_product_detail',
                        'label' => __('Detail', 'sage'),
                        'name' => 'detail',
                        'type' => 'text',
                        'instructions' => __('Sizes or the marine list. Leave empty to hide the line.', 'sage'),
                    ],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'tpl-brand-page.blade.php',
                ],
                [
                    'param' => 'kogler_brand',
                    'operator' => '==',
                    'value' => 'kogler-outdoor',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_hero',
        'title' => __('Homepage Hero', 'sage'),
        'fields' => [
            ['key' => 'field_hero_title_line_1', 'label' => __('Title Line 1', 'sage'), 'name' => 'hero_title_line_1', 'type' => 'text'],
            ['key' => 'field_hero_title_line_2', 'label' => __('Title Line 2', 'sage'), 'name' => 'hero_title_line_2', 'type' => 'text', 'instructions' => __('Rendered in italic.', 'sage')],
            ['key' => 'field_hero_text', 'label' => __('Text', 'sage'), 'name' => 'hero_text', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
            ['key' => 'field_hero_button_primary', 'label' => __('Primary Button', 'sage'), 'name' => 'hero_button_primary', 'type' => 'link', 'return_format' => 'array', 'instructions' => __('Filled white button. Default: Find a Distributor.', 'sage')],
            ['key' => 'field_hero_button_secondary', 'label' => __('Secondary Button', 'sage'), 'name' => 'hero_button_secondary', 'type' => 'link', 'return_format' => 'array', 'instructions' => __('Outline button. Default: Become a Distributor.', 'sage')],
            ['key' => 'field_hero_video', 'label' => __('Background Video', 'sage'), 'name' => 'hero_video', 'type' => 'file', 'return_format' => 'array', 'mime_types' => 'mp4,webm'],
            ['key' => 'field_hero_video_poster', 'label' => __('Video Poster', 'sage'), 'name' => 'hero_video_poster', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium'],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_proof_strip',
        'title' => __('Homepage Proof Strip', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_proof_strip',
                'label' => __('Proof Strip', 'sage'),
                'name' => 'proof_strip',
                'type' => 'repeater',
                'layout' => 'block',
                'min' => 5,
                'max' => 5,
                'button_label' => __('Add fact', 'sage'),
                'instructions' => __('Exactly five facts. The unit is optional and shows after the big text in the primary colour.', 'sage'),
                'sub_fields' => [
                    ['key' => 'field_kogler_proof_big', 'label' => __('Big Text', 'sage'), 'name' => 'big', 'type' => 'text'],
                    ['key' => 'field_kogler_proof_unit', 'label' => __('Unit', 'sage'), 'name' => 'unit', 'type' => 'text', 'instructions' => __('Optional. For example: Yrs in HD.', 'sage')],
                    ['key' => 'field_kogler_proof_small', 'label' => __('Small Text', 'sage'), 'name' => 'small', 'type' => 'text'],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_product_tiles',
        'title' => __('Homepage Product Tiles', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_product_tiles',
                'label' => __('Product Tiles', 'sage'),
                'name' => 'product_tiles',
                'type' => 'repeater',
                'layout' => 'block',
                'min' => 5,
                'max' => 5,
                'button_label' => __('Add tile', 'sage'),
                'instructions' => __('Exactly five tiles. The first one is the tall tile.', 'sage'),
                'sub_fields' => [
                    ['key' => 'field_kogler_tile_title', 'label' => __('Title', 'sage'), 'name' => 'title', 'type' => 'text'],
                    [
                        'key' => 'field_kogler_tile_brand',
                        'label' => __('Brand', 'sage'),
                        'name' => 'brand',
                        'type' => 'select',
                        'choices' => [
                            'sleep' => __('Kögler Sleep', 'sage'),
                            'goliath' => __('Goliath Steel', 'sage'),
                            'outdoor' => __('Kögler Outdoor', 'sage'),
                        ],
                        'default_value' => 'sleep',
                        'ui' => 1,
                        'instructions' => __('Sets the tile colour and logo.', 'sage'),
                    ],
                    ['key' => 'field_kogler_tile_copy', 'label' => __('Copy', 'sage'), 'name' => 'copy', 'type' => 'textarea', 'rows' => 2, 'new_lines' => ''],
                    ['key' => 'field_kogler_tile_link', 'label' => __('Link', 'sage'), 'name' => 'link', 'type' => 'link', 'return_format' => 'array'],
                    [
                        'key' => 'field_kogler_tile_image',
                        'label' => __('Image', 'sage'),
                        'name' => 'image',
                        'type' => 'image',
                        'return_format' => 'id',
                        'preview_size' => 'medium',
                        'instructions' => __('Optional. Empty leaves the coloured media panel.', 'sage'),
                    ],
                    ['key' => 'field_kogler_tile_tall', 'label' => __('Tall', 'sage'), 'name' => 'tall', 'type' => 'true_false', 'ui' => 1, 'instructions' => __('First row only. Spans two rows on desktop.', 'sage')],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_buy_sell',
        'title' => __('Homepage Buy or Sell', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_buy',
                'label' => __('Buy (Left Lane)', 'sage'),
                'name' => 'buy',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_kogler_buy_heading', 'label' => __('Heading', 'sage'), 'name' => 'heading', 'type' => 'text'],
                    ['key' => 'field_kogler_buy_audience', 'label' => __('Audience', 'sage'), 'name' => 'audience', 'type' => 'text', 'instructions' => __('Shown as a sentence under the heading. Start with "For".', 'sage')],
                    ['key' => 'field_kogler_buy_body', 'label' => __('Body', 'sage'), 'name' => 'body', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
                    ['key' => 'field_kogler_buy_button', 'label' => __('Button', 'sage'), 'name' => 'button', 'type' => 'link', 'return_format' => 'array'],
                ],
            ],
            [
                'key' => 'field_kogler_sell',
                'label' => __('Sell (Right Lane)', 'sage'),
                'name' => 'sell',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_kogler_sell_heading', 'label' => __('Heading', 'sage'), 'name' => 'heading', 'type' => 'text'],
                    ['key' => 'field_kogler_sell_audience', 'label' => __('Audience', 'sage'), 'name' => 'audience', 'type' => 'text', 'instructions' => __('Shown as a sentence under the heading. Start with "For".', 'sage')],
                    ['key' => 'field_kogler_sell_body', 'label' => __('Body', 'sage'), 'name' => 'body', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
                    ['key' => 'field_kogler_sell_button', 'label' => __('Button', 'sage'), 'name' => 'button', 'type' => 'link', 'return_format' => 'array'],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_safety',
        'title' => __('Homepage Built for Safety', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_safety_points',
                'label' => __('Safety Points', 'sage'),
                'name' => 'safety_points',
                'type' => 'repeater',
                'layout' => 'block',
                'min' => 4,
                'max' => 4,
                'button_label' => __('Add point', 'sage'),
                'instructions' => __('Exactly four points. The title is the lead sentence (Title Case), the body is the rest of the paragraph.', 'sage'),
                'sub_fields' => [
                    ['key' => 'field_kogler_safety_title', 'label' => __('Title', 'sage'), 'name' => 'title', 'type' => 'text'],
                    ['key' => 'field_kogler_safety_body', 'label' => __('Body', 'sage'), 'name' => 'body', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
                    ['key' => 'field_kogler_safety_image', 'label' => __('Image', 'sage'), 'name' => 'image', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium'],
                    [
                        'key' => 'field_kogler_safety_image_fit',
                        'label' => __('Image Fit', 'sage'),
                        'name' => 'image_fit',
                        'type' => 'select',
                        'choices' => [
                            'cover' => __('Cover (photo)', 'sage'),
                            'contain' => __('Contain (product cut-out)', 'sage'),
                        ],
                        'default_value' => 'cover',
                        'ui' => 1,
                    ],
                ],
            ],
            ['key' => 'field_kogler_safety_button', 'label' => __('Button', 'sage'), 'name' => 'safety_button', 'type' => 'link', 'return_format' => 'array'],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_usa',
        'title' => __('Homepage Made in the USA', 'sage'),
        'fields' => [
            ['key' => 'field_kogler_usa_title_line_1', 'label' => __('Title Line 1', 'sage'), 'name' => 'usa_title_line_1', 'type' => 'text'],
            ['key' => 'field_kogler_usa_title_line_2', 'label' => __('Title Line 2', 'sage'), 'name' => 'usa_title_line_2', 'type' => 'text', 'instructions' => __('Rendered in italic.', 'sage')],
            ['key' => 'field_kogler_usa_text', 'label' => __('Text', 'sage'), 'name' => 'usa_text', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
            ['key' => 'field_kogler_usa_link', 'label' => __('Link', 'sage'), 'name' => 'usa_link', 'type' => 'link', 'return_format' => 'array'],
            ['key' => 'field_kogler_usa_image', 'label' => __('Image', 'sage'), 'name' => 'usa_image', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'instructions' => __('Plant photo. Its alt text is used; add one in the Media Library.', 'sage')],
            ['key' => 'field_kogler_usa_video', 'label' => __('Process and Warranty Video', 'sage'), 'name' => 'usa_video', 'type' => 'file', 'return_format' => 'id', 'mime_types' => 'mp4,webm'],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_inside',
        'title' => __('Homepage What’s Inside', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_inside_image',
                'label' => __('Cross-section', 'sage'),
                'name' => 'inside_image',
                'type' => 'image',
                'return_format' => 'id',
                'preview_size' => 'medium',
                'instructions' => __('Attachment ID of the plain cross-section. The four numbered markers stay on the layers.', 'sage'),
            ],
            [
                'key' => 'field_kogler_inside_features',
                'label' => __('Features', 'sage'),
                'name' => 'inside_features',
                'type' => 'repeater',
                'layout' => 'block',
                'min' => 4,
                'max' => 4,
                'button_label' => __('Add feature', 'sage'),
                'instructions' => __('Keep these four rows in order: cover, foam, core, edges. The markers do not follow a reorder.', 'sage'),
                'sub_fields' => [
                    [
                        'key' => 'field_kogler_inside_feature_title',
                        'label' => __('Title', 'sage'),
                        'name' => 'title',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_kogler_inside_feature_text',
                        'label' => __('Text', 'sage'),
                        'name' => 'text',
                        'type' => 'textarea',
                        'rows' => 3,
                        'new_lines' => '',
                    ],
                ],
            ],
            [
                'key' => 'field_kogler_inside_video',
                'label' => __('Process Video', 'sage'),
                'name' => 'inside_video',
                'type' => 'file',
                'return_format' => 'id',
                'mime_types' => 'mp4,webm',
                'instructions' => __('Attachment ID. Empty uses the mattress video already in the media library.', 'sage'),
            ],
            [
                'key' => 'field_kogler_inside_video_poster',
                'label' => __('Video Poster', 'sage'),
                'name' => 'inside_video_poster',
                'type' => 'image',
                'return_format' => 'id',
                'preview_size' => 'medium',
                'instructions' => __('Attachment ID of a still from the mattress video.', 'sage'),
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_benefits',
        'title' => __('Homepage Benefits', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_benefits_image',
                'label' => __('Photo', 'sage'),
                'name' => 'benefits_image',
                'type' => 'image',
                'return_format' => 'id',
                'preview_size' => 'medium',
                'instructions' => __('Attachment ID. Empty uses the night-truck photo, 398.', 'sage'),
            ],
            [
                'key' => 'field_kogler_benefits',
                'label' => __('Benefits', 'sage'),
                'name' => 'benefits',
                'type' => 'repeater',
                'layout' => 'block',
                'max' => 3,
                'button_label' => __('Add benefit', 'sage'),
                'instructions' => __('Up to three. Leave empty to use the defaults.', 'sage'),
                'sub_fields' => [
                    [
                        'key' => 'field_kogler_benefit_title',
                        'label' => __('Title', 'sage'),
                        'name' => 'title',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_kogler_benefit_text',
                        'label' => __('Text', 'sage'),
                        'name' => 'text',
                        'type' => 'textarea',
                        'rows' => 3,
                        'new_lines' => '',
                    ],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_partner_proof',
        'title' => __('Homepage Partner Proof', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_partner_logos',
                'label' => __('Partner Logos', 'sage'),
                'name' => 'partner_logos',
                'type' => 'repeater',
                'layout' => 'table',
                'max' => 12,
                'button_label' => __('Add logo', 'sage'),
                'instructions' => __('The section shows only when at least four logos are entered. Use a logo only with the distributor\'s permission.', 'sage'),
                'sub_fields' => [
                    ['key' => 'field_kogler_partner_logo', 'label' => __('Logo', 'sage'), 'name' => 'logo', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium'],
                    ['key' => 'field_kogler_partner_name', 'label' => __('Name', 'sage'), 'name' => 'name', 'type' => 'text', 'instructions' => __('The distributor\'s name. Used as the logo alt text.', 'sage')],
                    ['key' => 'field_kogler_partner_url', 'label' => __('URL', 'sage'), 'name' => 'url', 'type' => 'url', 'instructions' => __('Optional. Opens in a new tab.', 'sage')],
                ],
            ],
            [
                'key' => 'field_kogler_partner_quotes',
                'label' => __('Partner Quotes', 'sage'),
                'name' => 'partner_quotes',
                'type' => 'repeater',
                'layout' => 'block',
                'max' => 2,
                'button_label' => __('Add quote', 'sage'),
                'instructions' => __('Optional. Real quotes only, used with permission. Leave empty to hide the row.', 'sage'),
                'sub_fields' => [
                    ['key' => 'field_kogler_partner_quote', 'label' => __('Quote', 'sage'), 'name' => 'quote', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
                    ['key' => 'field_kogler_partner_quote_name', 'label' => __('Name', 'sage'), 'name' => 'name', 'type' => 'text'],
                    ['key' => 'field_kogler_partner_quote_title', 'label' => __('Title', 'sage'), 'name' => 'title', 'type' => 'text'],
                    ['key' => 'field_kogler_partner_quote_company', 'label' => __('Company', 'sage'), 'name' => 'company', 'type' => 'text'],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_testimonials',
        'title' => __('Homepage Testimonials', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_testimonials',
                'label' => __('Testimonials', 'sage'),
                'name' => 'testimonials',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => __('Add testimonial', 'sage'),
                'instructions' => __('Real quotes only. Leave empty to show the one published driver quote. Do not add placeholders.', 'sage'),
                'sub_fields' => [
                    [
                        'key' => 'field_kogler_testimonial_quote',
                        'label' => __('Quote', 'sage'),
                        'name' => 'quote',
                        'type' => 'textarea',
                        'rows' => 4,
                        'new_lines' => '',
                        'instructions' => __('Type the quote without quotation marks.', 'sage'),
                    ],
                    [
                        'key' => 'field_kogler_testimonial_name',
                        'label' => __('Name', 'sage'),
                        'name' => 'name',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_kogler_testimonial_role',
                        'label' => __('Role', 'sage'),
                        'name' => 'role',
                        'type' => 'text',
                    ],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_home_contact',
        'title' => __('Homepage Contact', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_cta_title',
                'label' => __('Title', 'sage'),
                'name' => 'cta_title',
                'type' => 'text',
                'instructions' => __('The last two words are set in italic.', 'sage'),
            ],
            [
                'key' => 'field_kogler_cta_text',
                'label' => __('Text', 'sage'),
                'name' => 'cta_text',
                'type' => 'textarea',
                'rows' => 3,
                'new_lines' => '',
            ],
            [
                'key' => 'field_kogler_cta_form',
                'label' => __('Fluent Form ID', 'sage'),
                'name' => 'cta_form',
                'type' => 'number',
                'instructions' => __('ID of the imported Homepage – Quote Request form. Set Form Style to None.', 'sage'),
                'min' => 0,
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kogler_distributor_location',
        'title' => __('Distributor Location Details', 'sage'),
        'fields' => [
            [
                'key' => 'field_kogler_location_name',
                'label' => __('Location Name', 'sage'),
                'name' => 'location_name',
                'type' => 'text',
                'instructions' => __('Branch name from the Location column, for example Shorewood.', 'sage'),
            ],
            [
                'key' => 'field_kogler_location_street',
                'label' => __('Street Address', 'sage'),
                'name' => 'street_address',
                'type' => 'text',
            ],
            [
                'key' => 'field_kogler_location_city',
                'label' => __('City', 'sage'),
                'name' => 'city',
                'type' => 'text',
            ],
            [
                'key' => 'field_kogler_location_state',
                'label' => __('State', 'sage'),
                'name' => 'state',
                'type' => 'text',
                'instructions' => __('Use the 2-letter uppercase code.', 'sage'),
            ],
            [
                'key' => 'field_kogler_location_zip',
                'label' => __('ZIP', 'sage'),
                'name' => 'zip',
                'type' => 'text',
                'instructions' => __('Keep leading zeros, for example 01090.', 'sage'),
            ],
            [
                'key' => 'field_kogler_location_phone',
                'label' => __('Phone', 'sage'),
                'name' => 'phone',
                'type' => 'text',
                'instructions' => __('Use the format (XXX) XXX-XXXX.', 'sage'),
            ],
            [
                'key' => 'field_kogler_location_type',
                'label' => __('Type', 'sage'),
                'name' => 'location_type',
                'type' => 'text',
                'instructions' => __('The sheet\'s Type column, kept as entered. Values mix dealer brands and facility kinds.', 'sage'),
            ],
            [
                'key' => 'field_kogler_location_sleep_status',
                'label' => __('Kögler Sleep', 'sage'),
                'name' => 'sleep_status',
                'type' => 'select',
                'choices' => [
                    'stocking' => __('Stocking', 'sage'),
                    'non_stocking' => __('Non-stocking (carries it, orders on demand)', 'sage'),
                ],
                'allow_null' => 1,
                'ui' => 1,
                'instructions' => __('Leave empty if this branch does not carry Kögler Sleep, or if it is not known yet.', 'sage'),
            ],
            [
                'key' => 'field_kogler_location_goliath_status',
                'label' => __('Goliath Steel', 'sage'),
                'name' => 'goliath_status',
                'type' => 'select',
                'choices' => [
                    'stocking' => __('Stocking', 'sage'),
                    'non_stocking' => __('Non-stocking (carries it, orders on demand)', 'sage'),
                ],
                'allow_null' => 1,
                'ui' => 1,
                'instructions' => __('Leave empty if this branch does not carry Goliath Steel, or if it is not known yet.', 'sage'),
            ],
            [
                'key' => 'field_kogler_location_map',
                'label' => __('Map Location', 'sage'),
                'name' => 'map_location',
                'type' => 'google_map',
                'instructions' => __('Stores the address, latitude, and longitude. A Google Maps API key is required in ACF → Settings.', 'sage'),
                'center_lat' => '39.8',
                'center_lng' => '-98.6',
                'zoom' => 4,
                'height' => 300,
            ],
            [
                'key' => 'field_kogler_location_import_notes',
                'label' => __('Import Notes', 'sage'),
                'name' => 'import_notes',
                'type' => 'textarea',
                'rows' => 3,
                'new_lines' => '',
                'instructions' => __('Internal notes from the sheet, for example "Assumed match - confirm". Not shown on the site.', 'sage'),
            ],
            [
                'key' => 'field_kogler_location_source_row',
                'label' => __('Source Row', 'sage'),
                'name' => 'source_row',
                'type' => 'number',
                'readonly' => 1,
                'step' => 1,
                'min' => 1,
                'instructions' => __('Spreadsheet row number. Re-imports update the location with this number instead of creating a new one.', 'sage'),
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'distributor_location',
                ],
            ],
        ],
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'show_in_rest' => 1,
    ]);
});

add_filter('acf/location/rule_types', function ($choices) {
    if (! is_array($choices)) {
        return $choices;
    }

    if (! isset($choices['Page']) || ! is_array($choices['Page'])) {
        $choices['Page'] = [];
    }

    $choices['Page']['kogler_brand'] = __('Brand', 'sage');

    return $choices;
});

add_filter('acf/location/rule_values/kogler_brand', function ($choices) {
    if (! is_array($choices)) {
        $choices = [];
    }

    $choices['goliath-steel'] = __('Goliath Steel', 'sage');
    $choices['kogler-outdoor'] = __('Kögler Outdoor', 'sage');

    return $choices;
});

add_filter('acf/location/rule_match/kogler_brand', function ($match, $rule, $screen) {
    $postId = is_array($screen) ? (int) ($screen['post_id'] ?? 0) : 0;
    $brand = $postId > 0 ? (string) get_post_meta($postId, 'kogler_brand', true) : '';
    $isMatch = $brand === (string) ($rule['value'] ?? '');

    if (($rule['operator'] ?? '==') === '!=') {
        return ! $isMatch;
    }

    return $isMatch;
}, 10, 3);

