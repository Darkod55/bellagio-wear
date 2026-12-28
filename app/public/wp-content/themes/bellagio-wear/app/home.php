<?php

/**
 * Homepage content: native meta fields, with catalogue defaults.
 */

namespace App;

/**
 * @return array<string, string>
 */
function bellagio_home_meta_keys(): array
{
    return [
        'hero_off' => 'bw_home_hero_off',
        'hero_product' => 'bw_home_hero_product',
        'hero_phone_image' => 'bw_home_hero_phone_image',
        'hero_focal_x' => 'bw_home_hero_focal_x',
        'hero_focal_y' => 'bw_home_hero_focal_y',
        'hero_link' => 'bw_home_hero_link',
        'new_off' => 'bw_home_new_off',
        'new_heading' => 'bw_home_new_heading',
        'new_products' => 'bw_home_new_products',
        'feature_off' => 'bw_home_feature_off',
        'feature_product' => 'bw_home_feature_product',
        'feature_text' => 'bw_home_feature_text',
        'feature_link' => 'bw_home_feature_link',
        'category_off' => 'bw_home_category_off',
        'category_id' => 'bw_home_category_id',
        'category_heading' => 'bw_home_category_heading',
        'accessories_off' => 'bw_home_accessories_off',
        'accessories_id' => 'bw_home_accessories_id',
        'accessories_heading' => 'bw_home_accessories_heading',
    ];
}

function bellagio_home_meta(int $pageId, string $key, string $default = ''): string
{
    $keys = bellagio_home_meta_keys();
    $metaKey = $keys[$key] ?? $key;
    $value = get_post_meta($pageId, $metaKey, true);

    return is_string($value) && $value !== '' ? $value : $default;
}

function bellagio_home_section_off(int $pageId, string $key): bool
{
    return bellagio_home_meta($pageId, $key) === '1';
}

/**
 * @return \WC_Product[]
 */
function bellagio_query_products(array $args = []): array
{
    if (! function_exists('wc_get_products')) {
        return [];
    }

    $products = wc_get_products(array_merge([
        'status' => 'publish',
        'limit' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'return' => 'objects',
        'visibility' => 'catalog',
    ], $args));

    return is_array($products) ? array_values(array_filter($products, static fn ($product) => $product instanceof \WC_Product)) : [];
}

function bellagio_product_image_count(\WC_Product $product): int
{
    $count = $product->get_image_id() ? 1 : 0;

    return $count + count($product->get_gallery_image_ids());
}

/**
 * @param  array<int, int>  $ids
 * @return \WC_Product[]
 */
function bellagio_products_by_ids(array $ids): array
{
    $ids = array_values(array_filter(array_map('absint', $ids)));

    if ($ids === []) {
        return [];
    }

    return bellagio_query_products([
        'include' => $ids,
        'limit' => count($ids),
        'orderby' => 'post__in',
    ]);
}

/**
 * @return array<int, int>
 */
function bellagio_parse_id_list(string $value): array
{
    return array_values(array_filter(array_map('absint', preg_split('/[,\s]+/', $value) ?: [])));
}

function bellagio_find_product_cat(array $slugs, array $nameNeedles = []): ?\WP_Term
{
    foreach ($slugs as $slug) {
        $term = get_term_by('slug', $slug, 'product_cat');

        if ($term instanceof \WP_Term) {
            return $term;
        }
    }

    $terms = get_terms([
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
    ]);

    if (! is_array($terms)) {
        return null;
    }

    foreach ($nameNeedles as $needle) {
        foreach ($terms as $term) {
            if ($term instanceof \WP_Term && stripos($term->name, $needle) !== false) {
                return $term;
            }
        }
    }

    return null;
}

function bellagio_default_clothing_category(): ?\WP_Term
{
    return bellagio_find_product_cat(
        ['womens-clothing', 'mens-clothing', 'clothing'],
        ["Women's Clothing", "Men's Clothing", 'Clothing']
    );
}

function bellagio_default_accessories_category(): ?\WP_Term
{
    return bellagio_find_product_cat(
        ['womens-accessories', 'accessories', 'womens-bags-and-accessories', 'bags-and-accessories', 'mens-accessories'],
        ["Women's Accessories", 'Accessories', 'Bags and Accessories']
    );
}

function bellagio_featured_product_default(): ?\WC_Product
{
    foreach (bellagio_query_products(['limit' => 24]) as $product) {
        if (bellagio_product_image_count($product) >= 2) {
            return $product;
        }
    }

    $products = bellagio_query_products(['limit' => 1]);

    return $products[0] ?? null;
}

/**
 * @return array<string, mixed>
 */
function bellagio_home_context(?int $pageId = null): array
{
    $pageId = $pageId ?: (int) get_queried_object_id();

    $heroProduct = null;
    $heroId = absint(bellagio_home_meta($pageId, 'hero_product'));
    if ($heroId > 0) {
        $heroProduct = wc_get_product($heroId) ?: null;
    }
    if (! $heroProduct instanceof \WC_Product) {
        $heroProduct = bellagio_featured_product_default();
    }

    $newIds = bellagio_parse_id_list(bellagio_home_meta($pageId, 'new_products'));
    $newProducts = $newIds !== [] ? bellagio_products_by_ids($newIds) : bellagio_query_products(['limit' => 4]);

    $featureProduct = null;
    $featureId = absint(bellagio_home_meta($pageId, 'feature_product'));
    if ($featureId > 0) {
        $featureProduct = wc_get_product($featureId) ?: null;
    }
    if (! $featureProduct instanceof \WC_Product) {
        $featureProduct = bellagio_featured_product_default();
    }

    $categoryId = absint(bellagio_home_meta($pageId, 'category_id'));
    $category = $categoryId > 0 ? get_term($categoryId, 'product_cat') : bellagio_default_clothing_category();
    $category = $category instanceof \WP_Term ? $category : null;
    $categoryProducts = $category ? bellagio_query_products([
        'limit' => 3,
        'category' => [$category->slug],
    ]) : [];

    $accessoriesId = absint(bellagio_home_meta($pageId, 'accessories_id'));
    $accessories = $accessoriesId > 0 ? get_term($accessoriesId, 'product_cat') : bellagio_default_accessories_category();
    $accessories = $accessories instanceof \WP_Term ? $accessories : null;
    $accessoryProducts = $accessories ? bellagio_query_products([
        'limit' => 4,
        'category' => [$accessories->slug],
    ]) : [];

    return [
        'page_id' => $pageId,
        'hero_off' => bellagio_home_section_off($pageId, 'hero_off'),
        'hero_product' => $heroProduct,
        'hero_phone_image' => absint(bellagio_home_meta($pageId, 'hero_phone_image')),
        'hero_focal_x' => bellagio_home_meta($pageId, 'hero_focal_x', '50'),
        'hero_focal_y' => bellagio_home_meta($pageId, 'hero_focal_y', '50'),
        'hero_link' => bellagio_home_meta($pageId, 'hero_link'),
        'new_off' => bellagio_home_section_off($pageId, 'new_off'),
        'new_heading' => bellagio_home_meta($pageId, 'new_heading', __('New in', 'sage')),
        'new_products' => $newProducts,
        'feature_off' => bellagio_home_section_off($pageId, 'feature_off'),
        'feature_product' => $featureProduct,
        'feature_text' => bellagio_home_meta($pageId, 'feature_text'),
        'feature_link' => bellagio_home_meta($pageId, 'feature_link'),
        'category_off' => bellagio_home_section_off($pageId, 'category_off'),
        'category' => $category,
        'category_heading' => bellagio_home_meta($pageId, 'category_heading', $category ? $category->name : ''),
        'category_products' => $categoryProducts,
        'accessories_off' => bellagio_home_section_off($pageId, 'accessories_off'),
        'accessories' => $accessories,
        'accessories_heading' => bellagio_home_meta($pageId, 'accessories_heading', $accessories ? $accessories->name : __('Accessories', 'sage')),
        'accessory_products' => $accessoryProducts,
    ];
}

function bellagio_product_price_line(\WC_Product $product): string
{
    $colours = bellagio_product_colour_names($product);
    $price = wp_strip_all_tags($product->get_price_html());
    $parts = [];

    if ($colours !== []) {
        $parts[] = implode(', ', $colours);
    }

    if ($price !== '') {
        $parts[] = $price;
    }

    return implode(', ', $parts);
}

if (function_exists('add_action')) {
    add_action('add_meta_boxes_page', function () {
        $frontId = (int) get_option('page_on_front');
        $screenPost = isset($_GET['post']) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

        if ($frontId < 1 || ($screenPost > 0 && $screenPost !== $frontId)) {
            return;
        }

        add_meta_box(
            'bw_home_sections',
            __('Homepage sections', 'sage'),
            function (\WP_Post $post) {
                wp_nonce_field('bw_home_sections_save', 'bw_home_sections_nonce');
                $fields = [
                    'hero_off' => __('Hide hero', 'sage'),
                    'hero_product' => __('Hero product ID', 'sage'),
                    'hero_phone_image' => __('Hero phone image ID', 'sage'),
                    'hero_focal_x' => __('Hero focal point X (0-100)', 'sage'),
                    'hero_focal_y' => __('Hero focal point Y (0-100)', 'sage'),
                    'hero_link' => __('Hero link label', 'sage'),
                    'new_off' => __('Hide New in', 'sage'),
                    'new_heading' => __('New in heading', 'sage'),
                    'new_products' => __('New in product IDs, comma separated', 'sage'),
                    'feature_off' => __('Hide feature product', 'sage'),
                    'feature_product' => __('Feature product ID', 'sage'),
                    'feature_text' => __('Feature short text', 'sage'),
                    'feature_link' => __('Feature link label', 'sage'),
                    'category_off' => __('Hide category section', 'sage'),
                    'category_id' => __('Category section category ID', 'sage'),
                    'category_heading' => __('Category section heading', 'sage'),
                    'accessories_off' => __('Hide accessories section', 'sage'),
                    'accessories_id' => __('Accessories category ID', 'sage'),
                    'accessories_heading' => __('Accessories heading', 'sage'),
                ];

                echo '<p>' . esc_html__('Leave a field empty to use catalogue defaults. Tick hide to turn a section off.', 'sage') . '</p>';

                foreach ($fields as $key => $label) {
                    $value = bellagio_home_meta($post->ID, $key);
                    $name = bellagio_home_meta_keys()[$key];
                    echo '<p><label for="' . esc_attr($name) . '">' . esc_html($label) . '</label><br>';

                    if (str_ends_with($key, '_off')) {
                        echo '<input type="checkbox" id="' . esc_attr($name) . '" name="' . esc_attr($name) . '" value="1"' . checked($value, '1', false) . '>';
                    } elseif ($key === 'feature_text') {
                        echo '<textarea class="widefat" rows="3" id="' . esc_attr($name) . '" name="' . esc_attr($name) . '">' . esc_textarea($value) . '</textarea>';
                    } else {
                        echo '<input class="widefat" type="text" id="' . esc_attr($name) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '">';
                    }

                    echo '</p>';
                }
            },
            'page',
            'normal',
            'high'
        );
    });

    add_action('save_post_page', function ($postId) {
        if (! isset($_POST['bw_home_sections_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bw_home_sections_nonce'])), 'bw_home_sections_save')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (! current_user_can('edit_page', $postId)) {
            return;
        }

        foreach (bellagio_home_meta_keys() as $key => $metaKey) {
            if (str_ends_with($key, '_off')) {
                update_post_meta($postId, $metaKey, isset($_POST[$metaKey]) ? '1' : '');
                continue;
            }

            $raw = isset($_POST[$metaKey]) ? wp_unslash($_POST[$metaKey]) : '';
            $value = $key === 'feature_text' ? sanitize_textarea_field((string) $raw) : sanitize_text_field((string) $raw);
            update_post_meta($postId, $metaKey, $value);
        }
    });
}
