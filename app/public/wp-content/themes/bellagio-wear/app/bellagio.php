<?php

/**
 * Bellagio Wear step 1: shared chrome, product cards, image sizes.
 */

namespace App;

/**
 * @return array<string, array{width: int, height: int, crop: bool}>
 */
function bellagio_image_sizes(): array
{
    return [
        'bellagio_card' => ['width' => 800, 'height' => 1000, 'crop' => true],
        'bellagio_square' => ['width' => 1200, 'height' => 1200, 'crop' => true],
        'bellagio_wide' => ['width' => 1600, 'height' => 1000, 'crop' => true],
        'bellagio_hero' => ['width' => 1920, 'height' => 1080, 'crop' => true],
    ];
}

/**
 * @param  array<string, array<int, string>|string>  $attributes
 * @return array<int, string>
 */
function bellagio_colour_names_from_attributes(array $attributes): array
{
    foreach ($attributes as $name => $values) {
        $key = strtolower((string) $name);
        $key = preg_replace('/^pa_/', '', $key) ?? $key;

        if (! in_array($key, ['colour', 'color', 'colours', 'colors'], true)) {
            continue;
        }

        $names = [];

        foreach ((array) $values as $value) {
            $label = trim((string) $value);

            if ($label !== '') {
                $names[] = $label;
            }
        }

        return array_values(array_unique($names));
    }

    return [];
}

/**
 * @param  array<int, string>  $colours
 */
function bellagio_card_meta_text(bool $soldOut, array $colours): string
{
    if ($soldOut) {
        return function_exists('__') ? __('Sold out', 'sage') : 'Sold out';
    }

    return implode(', ', $colours);
}

/**
 * @return array<int, string>
 */
function bellagio_product_colour_names(\WC_Product $product): array
{
    $attributes = [];

    foreach ($product->get_attributes() as $attribute) {
        if (! $attribute instanceof \WC_Product_Attribute) {
            continue;
        }

        $name = $attribute->get_name();
        $values = [];

        if ($attribute->is_taxonomy()) {
            $terms = wc_get_product_terms($product->get_id(), $name, ['fields' => 'names']);
            $values = is_array($terms) ? $terms : [];
        } else {
            $values = $attribute->get_options();
        }

        $attributes[$name] = $values;
    }

    return bellagio_colour_names_from_attributes($attributes);
}

function bellagio_cart_count(): int
{
    if (! function_exists('WC') || ! WC() || ! WC()->cart) {
        return 0;
    }

    return (int) WC()->cart->get_cart_contents_count();
}

function bellagio_cart_url(): string
{
    if (function_exists('wc_get_cart_url')) {
        return (string) wc_get_cart_url();
    }

    return home_url('/cart/');
}

function bellagio_account_url(): string
{
    if (function_exists('wc_get_page_permalink')) {
        $url = wc_get_page_permalink('myaccount');

        if (is_string($url) && $url !== '') {
            return $url;
        }
    }

    return home_url('/my-account/');
}

function bellagio_shop_url(): string
{
    if (function_exists('wc_get_page_permalink')) {
        $url = wc_get_page_permalink('shop');

        if (is_string($url) && $url !== '') {
            return $url;
        }
    }

    return home_url('/shop/');
}

function bellagio_is_overlay_header(): bool
{
    return function_exists('is_front_page') && is_front_page();
}

/**
 * @return array<int, array{label: string, url: string}>
 */
function bellagio_fallback_menu_items(string $location): array
{
    $categoryUrl = static function (array $slugs, array $names = []): string {
        if (function_exists('get_term_by')) {
            foreach ($slugs as $slug) {
                $term = get_term_by('slug', $slug, 'product_cat');

                if ($term instanceof \WP_Term) {
                    $link = get_term_link($term);

                    if (is_string($link) && $link !== '') {
                        return $link;
                    }
                }
            }

            foreach ($names as $name) {
                $term = get_term_by('name', $name, 'product_cat');

                if ($term instanceof \WP_Term) {
                    $link = get_term_link($term);

                    if (is_string($link) && $link !== '') {
                        return $link;
                    }
                }
            }
        }

        return bellagio_shop_url();
    };

    $pageUrl = static function (string $slug): string {
        if (function_exists('get_page_by_path')) {
            $page = get_page_by_path($slug);

            if ($page instanceof \WP_Post && $page->post_status === 'publish') {
                $link = get_permalink($page);

                if (is_string($link) && $link !== '') {
                    return $link;
                }
            }
        }

        return '';
    };

    $items = match ($location) {
        'primary_navigation' => [
            ['label' => __('Women', 'sage'), 'url' => $categoryUrl(['women'])],
            ['label' => __('Men', 'sage'), 'url' => $categoryUrl(['men'])],
            ['label' => __('Accessories', 'sage'), 'url' => $categoryUrl(['womens-accessories', 'accessories', 'womens-bags-and-accessories', 'bags-and-accessories', 'mens-accessories'], ["Women's Accessories", 'Accessories'])],
            ['label' => __('Contact', 'sage'), 'url' => $pageUrl('contact')],
        ],
        'footer_shop' => [
            ['label' => __('Women', 'sage'), 'url' => $categoryUrl(['women'])],
            ['label' => __('Men', 'sage'), 'url' => $categoryUrl(['men'])],
            ['label' => __('Shop', 'sage'), 'url' => bellagio_shop_url()],
        ],
        'footer_help' => [
            ['label' => __('Contact', 'sage'), 'url' => $pageUrl('contact')],
        ],
        'footer_account' => [
            ['label' => __('Account', 'sage'), 'url' => bellagio_account_url()],
            ['label' => __('Bag', 'sage'), 'url' => bellagio_cart_url()],
        ],
        'footer_legal' => array_values(array_filter([
            ['label' => __('Privacy', 'sage'), 'url' => $pageUrl('privacy-policy') ?: $pageUrl('legal')],
        ], static fn (array $item): bool => $item['url'] !== '')),
        default => [],
    };

    return array_values(array_filter($items, static fn (array $item): bool => ($item['url'] ?? '') !== ''));
}

if (function_exists('add_action')) {
    add_action('after_setup_theme', function () {
        foreach (bellagio_image_sizes() as $name => $size) {
            add_image_size($name, $size['width'], $size['height'], $size['crop']);
        }
    }, 30);

    add_action('after_setup_theme', function () {
        register_nav_menus([
            'primary_navigation' => __('Header', 'sage'),
            'footer_shop' => __('Footer — Shop', 'sage'),
            'footer_help' => __('Footer — Help', 'sage'),
            'footer_account' => __('Footer — Account', 'sage'),
            'footer_legal' => __('Footer — Legal', 'sage'),
        ]);
    }, 25);

    add_action('wp_enqueue_scripts', function () {
        if (function_exists('wp_enqueue_script') && wp_script_is('wc-cart-fragments', 'registered')) {
            wp_enqueue_script('wc-cart-fragments');
        }
    }, 20);
}

if (function_exists('add_filter')) {
    add_filter('woocommerce_add_to_cart_fragments', function (array $fragments): array {
        $count = bellagio_cart_count();
        $fragments['span.bag-count'] = '<span class="bag-count">' . esc_html((string) $count) . '</span>';

        return $fragments;
    });
}
