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
        'hero_heading' => 'bw_home_hero_heading',
        'hero_text' => 'bw_home_hero_text',
        'hero_products' => 'bw_home_hero_products',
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

    if ((! is_string($value) || $value === '') && $key === 'hero_products') {
        $legacy = get_post_meta($pageId, 'bw_home_hero_product', true);
        $value = is_string($legacy) ? $legacy : '';
    }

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

/**
 * @return array<int, array{label: string, url: string}>
 */
function bellagio_home_shop_links(): array
{
    $links = [];

    foreach ([['women', __('Shop women', 'sage')], ['men', __('Shop men', 'sage')]] as [$slug, $label]) {
        $term = get_term_by('slug', $slug, 'product_cat');

        if (! $term instanceof \WP_Term) {
            continue;
        }

        $url = get_term_link($term);

        if (is_string($url) && $url !== '') {
            $links[] = ['label' => $label, 'url' => $url];
        }
    }

    if ($links === []) {
        $links[] = ['label' => __('Shop', 'sage'), 'url' => bellagio_shop_url()];
    }

    return $links;
}

function bellagio_product_brand_key(\WC_Product $product): string
{
    foreach (['Brand', 'brand', 'pa_brand'] as $attribute) {
        $value = trim((string) $product->get_attribute($attribute));

        if ($value !== '') {
            return strtolower($value);
        }
    }

    $tags = get_the_terms($product->get_id(), 'product_tag');

    if (is_array($tags)) {
        foreach ($tags as $tag) {
            if ($tag instanceof \WP_Term && $tag->name !== '') {
                return strtolower($tag->name);
            }
        }
    }

    return 'product-'.$product->get_id();
}

/**
 * Round-robin products so one imported brand does not fill a section.
 *
 * @param  array<int, array{id: int, brand: string}>  $items
 * @param  array<int, int>  $exclude
 * @return array<int, int>
 */
function bellagio_pick_mixed_ids(array $items, int $limit, array $exclude = []): array
{
    $exclude = array_fill_keys(array_map('intval', $exclude), true);
    $buckets = [];

    foreach ($items as $item) {
        $id = (int) ($item['id'] ?? 0);
        $brand = (string) ($item['brand'] ?? '');

        if ($id < 1 || isset($exclude[$id])) {
            continue;
        }

        $buckets[$brand !== '' ? $brand : 'product-'.$id][] = $id;
    }

    $picked = [];

    while (count($picked) < $limit && $buckets !== []) {
        foreach (array_keys($buckets) as $brand) {
            if ($buckets[$brand] === []) {
                unset($buckets[$brand]);

                continue;
            }

            $picked[] = array_shift($buckets[$brand]);

            if ($buckets[$brand] === []) {
                unset($buckets[$brand]);
            }

            if (count($picked) >= $limit) {
                break;
            }
        }
    }

    return $picked;
}

/**
 * @param  array<string, mixed>  $args
 * @return array<int, int>
 */
function bellagio_recent_product_ids_with_images(array $args = [], int $limit = 80, int $offset = 0): array
{
    $query = [
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'offset' => $offset,
        'fields' => 'ids',
        'orderby' => 'date',
        'order' => 'DESC',
        'no_found_rows' => true,
        'ignore_sticky_posts' => true,
        'meta_query' => [
            [
                'key' => '_thumbnail_id',
                'value' => '0',
                'compare' => '>',
                'type' => 'NUMERIC',
            ],
        ],
        'tax_query' => [
            [
                'taxonomy' => 'product_visibility',
                'field' => 'name',
                'terms' => ['exclude-from-catalog'],
                'operator' => 'NOT IN',
            ],
        ],
    ];

    if (! empty($args['category']) && is_string($args['category'])) {
        $query['tax_query'][] = [
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => [$args['category']],
        ];
    }

    $ids = get_posts($query);

    return array_values(array_map('intval', is_array($ids) ? $ids : []));
}

/**
 * @param  array<string, mixed>  $args
 * @return array<int, array{id: int, brand: string, images: int}>
 */
function bellagio_home_candidate_items(array $args = [], int $scan = 400): array
{
    $items = [];
    $offset = 0;
    $brands = [];

    while ($offset < $scan) {
        $ids = bellagio_recent_product_ids_with_images($args, 80, $offset);

        if ($ids === []) {
            break;
        }

        update_meta_cache('post', $ids);

        foreach ($ids as $id) {
            $product = wc_get_product($id);

            if (! $product instanceof \WC_Product || ! $product->get_image_id()) {
                continue;
            }

            $brand = bellagio_product_brand_key($product);
            $brands[$brand] = true;
            $items[] = [
                'id' => $id,
                'brand' => $brand,
                'images' => bellagio_product_image_count($product),
            ];
        }

        if (count($brands) >= 8 && count($items) >= 24) {
            break;
        }

        $offset += 80;
    }

    return $items;
}

/**
 * @return array{mixed: array<int, array{id: int, brand: string, images: int}>, clothing: array<int, array{id: int, brand: string, images: int}>, accessories: array<int, array{id: int, brand: string, images: int}>}
 */
function bellagio_home_default_pools(): array
{
    $cached = get_transient('bellagio_home_defaults');

    if (is_array($cached) && isset($cached['mixed'], $cached['clothing'], $cached['accessories'])) {
        return $cached;
    }

    $clothing = bellagio_default_clothing_category();
    $accessories = bellagio_default_accessories_category();

    $pools = [
        'mixed' => bellagio_home_candidate_items(),
        'clothing' => $clothing ? bellagio_home_candidate_items(['category' => $clothing->slug], 240) : [],
        'accessories' => $accessories ? bellagio_home_candidate_items(['category' => $accessories->slug], 240) : [],
    ];

    set_transient('bellagio_home_defaults', $pools, 12 * HOUR_IN_SECONDS);

    return $pools;
}

function bellagio_home_clear_defaults(): void
{
    delete_transient('bellagio_home_defaults');
}

/**
 * @param  array<int, array{id: int, brand: string, images: int}>  $items
 * @param  array<int, int>  $exclude
 * @return array<int, int>
 */
function bellagio_home_pick_ids(array $items, int $limit, array $exclude = [], int $minImages = 1): array
{
    $filtered = array_values(array_filter(
        $items,
        static fn (array $item) => (int) ($item['images'] ?? 0) >= $minImages
    ));

    $picked = bellagio_pick_mixed_ids($filtered, $limit, $exclude);

    if (count($picked) < $limit && $minImages > 1) {
        $picked = array_values(array_unique(array_merge(
            $picked,
            bellagio_pick_mixed_ids($items, $limit, array_merge($exclude, $picked))
        )));
        $picked = array_slice($picked, 0, $limit);
    }

    return $picked;
}

/**
 * @param  array<int, int>  $ids
 * @return array<int, int>
 */
function bellagio_home_mark_used(array $used, array $ids): array
{
    foreach ($ids as $id) {
        $used[] = (int) $id;
    }

    return array_values(array_unique(array_filter($used)));
}

/**
 * @return array<string, mixed>
 */
function bellagio_home_context(?int $pageId = null): array
{
    $pageId = $pageId ?: (int) get_queried_object_id();
    $pools = function_exists('wc_get_product') ? bellagio_home_default_pools() : ['mixed' => [], 'clothing' => [], 'accessories' => []];
    $used = [];

    $reservedAccessoryIds = array_map(static fn (array $item) => (int) $item['id'], $pools['accessories']);
    $heroOff = bellagio_home_section_off($pageId, 'hero_off');
    $heroIds = bellagio_parse_id_list(bellagio_home_meta($pageId, 'hero_products'));
    if ($heroIds === []) {
        $heroIds = bellagio_home_pick_ids($pools['mixed'], 3, array_merge($used, $reservedAccessoryIds));
        if (count($heroIds) < 2) {
            $heroIds = bellagio_home_pick_ids($pools['mixed'], 3, $used);
        }
    }
    $heroProducts = bellagio_products_by_ids($heroIds);
    if (! $heroOff) {
        $used = bellagio_home_mark_used($used, array_map(static fn ($product) => $product->get_id(), $heroProducts));
    }

    $newOff = bellagio_home_section_off($pageId, 'new_off');
    $newIds = bellagio_parse_id_list(bellagio_home_meta($pageId, 'new_products'));
    if ($newIds === []) {
        $newIds = bellagio_home_pick_ids($pools['mixed'], 4, array_merge($used, $reservedAccessoryIds));
        if (count($newIds) < 4) {
            $newIds = bellagio_home_pick_ids($pools['mixed'], 4, $used);
        }
    }
    $newProducts = bellagio_products_by_ids($newIds);
    if (! $newOff) {
        $used = bellagio_home_mark_used($used, array_map(static fn ($product) => $product->get_id(), $newProducts));
    }

    $featureOff = bellagio_home_section_off($pageId, 'feature_off');
    $featureProduct = null;
    $featureId = absint(bellagio_home_meta($pageId, 'feature_product'));
    if ($featureId > 0) {
        $featureProduct = wc_get_product($featureId) ?: null;
    }
    if (! $featureProduct instanceof \WC_Product) {
        $featureIds = bellagio_home_pick_ids($pools['clothing'], 1, $used, 2);
        if ($featureIds === []) {
            $featureIds = bellagio_home_pick_ids($pools['mixed'], 1, array_merge($used, $reservedAccessoryIds), 2);
        }
        if ($featureIds === []) {
            $featureIds = bellagio_home_pick_ids($pools['mixed'], 1, $used, 2);
        }
        $featureProduct = $featureIds !== [] ? (wc_get_product($featureIds[0]) ?: null) : null;
    }
    if (! $featureOff && $featureProduct instanceof \WC_Product) {
        $used = bellagio_home_mark_used($used, [$featureProduct->get_id()]);
    }

    $categoryId = absint(bellagio_home_meta($pageId, 'category_id'));
    $category = $categoryId > 0 ? get_term($categoryId, 'product_cat') : bellagio_default_clothing_category();
    $category = $category instanceof \WP_Term ? $category : null;
    $categoryOff = bellagio_home_section_off($pageId, 'category_off');
    $categoryPool = $pools['clothing'];
    if ($category && ($categoryId > 0 || $categoryPool === [])) {
        $categoryPool = bellagio_home_candidate_items(['category' => $category->slug], 240);
    }
    $categoryProducts = $category ? bellagio_products_by_ids(bellagio_home_pick_ids($categoryPool, 3, $used)) : [];
    if (! $categoryOff) {
        $used = bellagio_home_mark_used($used, array_map(static fn ($product) => $product->get_id(), $categoryProducts));
    }

    $accessoriesId = absint(bellagio_home_meta($pageId, 'accessories_id'));
    $accessories = $accessoriesId > 0 ? get_term($accessoriesId, 'product_cat') : bellagio_default_accessories_category();
    $accessories = $accessories instanceof \WP_Term ? $accessories : null;
    $accessoriesOff = bellagio_home_section_off($pageId, 'accessories_off');
    $accessoryPool = $pools['accessories'];
    if ($accessories && ($accessoriesId > 0 || $accessoryPool === [])) {
        $accessoryPool = bellagio_home_candidate_items(['category' => $accessories->slug], 240);
    }
    $accessoryProducts = $accessories ? bellagio_products_by_ids(bellagio_home_pick_ids($accessoryPool, 4, $used)) : [];

    return [
        'page_id' => $pageId,
        'hero_off' => $heroOff,
        'hero_heading' => bellagio_home_meta($pageId, 'hero_heading', __('The collection', 'sage')),
        'hero_text' => bellagio_home_meta($pageId, 'hero_text', __('Clothing, shoes, bags and accessories.', 'sage')),
        'hero_products' => $heroProducts,
        'hero_links' => bellagio_home_shop_links(),
        'new_off' => $newOff,
        'new_heading' => bellagio_home_meta($pageId, 'new_heading', __('New in', 'sage')),
        'new_products' => $newProducts,
        'feature_off' => $featureOff,
        'feature_product' => $featureProduct,
        'feature_text' => bellagio_home_meta($pageId, 'feature_text'),
        'feature_link' => bellagio_home_meta($pageId, 'feature_link'),
        'category_off' => $categoryOff,
        'category' => $category,
        'category_heading' => bellagio_home_meta($pageId, 'category_heading', $category ? $category->name : ''),
        'category_products' => $categoryProducts,
        'accessories_off' => $accessoriesOff,
        'accessories' => $accessories,
        'accessories_heading' => bellagio_home_meta($pageId, 'accessories_heading', $accessories ? $accessories->name : __('Accessories', 'sage')),
        'accessory_products' => $accessoryProducts,
    ];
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
                    'hero_heading' => __('Hero heading', 'sage'),
                    'hero_text' => __('Hero short line', 'sage'),
                    'hero_products' => __('Hero product IDs, comma separated (2 or 3)', 'sage'),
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

                echo '<p>'.esc_html__('Leave a field empty to use catalogue defaults. Tick hide to turn a section off.', 'sage').'</p>';

                foreach ($fields as $key => $label) {
                    $value = bellagio_home_meta($post->ID, $key);
                    $name = bellagio_home_meta_keys()[$key];
                    echo '<p><label for="'.esc_attr($name).'">'.esc_html($label).'</label><br>';

                    if (str_ends_with($key, '_off')) {
                        echo '<input type="checkbox" id="'.esc_attr($name).'" name="'.esc_attr($name).'" value="1"'.checked($value, '1', false).'>';
                    } elseif (in_array($key, ['feature_text', 'hero_text'], true)) {
                        echo '<textarea class="widefat" rows="3" id="'.esc_attr($name).'" name="'.esc_attr($name).'">'.esc_textarea($value).'</textarea>';
                    } else {
                        echo '<input class="widefat" type="text" id="'.esc_attr($name).'" name="'.esc_attr($name).'" value="'.esc_attr($value).'">';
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
            $value = in_array($key, ['feature_text', 'hero_text'], true) ? sanitize_textarea_field((string) $raw) : sanitize_text_field((string) $raw);
            update_post_meta($postId, $metaKey, $value);
        }
    });

    add_action('save_post_product', __NAMESPACE__.'\\bellagio_home_clear_defaults');
    add_action('woocommerce_update_product', __NAMESPACE__.'\\bellagio_home_clear_defaults');
    add_action('woocommerce_new_product', __NAMESPACE__.'\\bellagio_home_clear_defaults');
    add_action('before_delete_post', function ($postId) {
        if (get_post_type($postId) === 'product') {
            bellagio_home_clear_defaults();
        }
    });
    add_action('set_object_terms', function ($objectId, $terms, $ttIds, $taxonomy) {
        if (in_array($taxonomy, ['product_cat', 'product_tag'], true) && get_post_type($objectId) === 'product') {
            bellagio_home_clear_defaults();
        }
    }, 10, 4);
}
