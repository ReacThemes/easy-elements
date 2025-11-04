<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Define SVG allowed HTML tags for wp_kses
 *
 * @return array Array of allowed tags and attributes for SVG
 */
if (!function_exists('helper_svg_allowed_html')) {
    function helper_svg_allowed_html() {
        return array(
            'svg' => array(
                'xmlns' => true,
                'fill' => true,
                'viewbox' => true,
                'role' => true,
                'aria-hidden' => true,
                'focusable' => true,
                'class' => true,
                'width' => true,
                'height' => true,
            ),
            'path' => array(
                'd' => true,
                'fill' => true,
            ),
            'polygon' => array(
                'fill' => true,
                'points' => true,
            ),
            'circle' => array(
                'cx' => true,
                'cy' => true,
                'r' => true,
                'fill' => true,
            ),
        );
    }
}

if (!function_exists('get_easyel_breadcrumb')) {
    function get_easyel_breadcrumb($custom_title='', $custom_path='', $custom_separator='', $custom_home_title='', $search_custom_title='', $search_result_title='', $show_category_path = true, $home_icon_url = '', $home_icon_picker = ''){    
        global $post;
        $post = get_queried_object();
        $object_id = get_queried_object_id();
        $home_title = !empty($custom_home_title) ? $custom_home_title : 'Home';

        // Separator - if not empty, it's already rendered HTML from Elementor's render_icon
        $separator = '<span class="breadcrumb-separator">/</span>';
        if (!empty($custom_separator)) {
            $separator = $custom_separator;
        }

        // Home icon - if not empty, it's already rendered HTML from Elementor's render_icon
        $home_icon = '';
        if (!empty($home_icon_picker)) {
            $home_icon = $home_icon_picker;
        }

        // Add space after icon only if icon exists
        $home_link = '<a href="' . esc_url(home_url('/')) . '">' . $home_icon . (!empty($home_icon) ? ' ' : '') . '<span class="breadcrumb-home-text">' . esc_html($home_title) . '</span></a>';
        $output = $home_link;

        // Single post
        if (is_single()) {
            $post_type = get_post_type();
            if ($post_type != 'post') {
                $post_type_object = get_post_type_object($post_type);
                if ($post_type_object && $post_type_object->has_archive) {
                    $output .= $separator . '<a href="' . esc_url(get_post_type_archive_link($post_type)) . '">' . esc_html($post_type_object->labels->name) . '</a>';
                }
                if ($show_category_path) {
                    $taxonomies = get_object_taxonomies($post_type, 'objects');
                    foreach ($taxonomies as $taxonomy) {
                        if ($taxonomy->hierarchical) {
                            $terms = get_the_terms($object_id, $taxonomy->name);
                            if ($terms && !is_wp_error($terms)) {
                                $main_term = $terms[0];
                                if ($main_term->parent != 0) {
                                    $ancestors = get_ancestors($main_term->term_id, $taxonomy->name);
                                    $ancestors = array_reverse($ancestors);
                                    foreach ($ancestors as $ancestor) {
                                        $ancestor_term = get_term($ancestor, $taxonomy->name);
                                        $output .= $separator . '<a href="' . esc_url(get_term_link($ancestor_term)) . '">' . esc_html($ancestor_term->name) . '</a>';
                                    }
                                }
                                $output .= $separator . '<a href="' . esc_url(get_term_link($main_term)) . '">' . esc_html($main_term->name) . '</a>';
                            }
                        }
                    }
                }
                $output .= $separator;
            } else if ($show_category_path) {
                $categories = get_the_category();
                if ($categories) {
                    $category = $categories[0];
                    $cat_parents = get_category_parents($category, true, $separator);
                    // Wrap text outside <a> tags with span
                    $cat_parents = preg_replace('/(?<!>)\b([^<]+)\b(?!<\/a>)/', '<span class="breadcrumb-text">$1</span>', $cat_parents);
                    $output .= $separator . $cat_parents;
                }
            } else if (!$show_category_path) {
                $output .= $separator . '<span class="breadcrumb-text">' . esc_html(get_the_title()) . '</span>';
            }
            $output .= $separator . '<span class="breadcrumb-text">' . esc_html(get_the_title()) . '</span>';
        }

        // Pages
        elseif (is_page()) {
            if ($post->post_parent) {
                $ancestors = get_post_ancestors($post->ID);
                $ancestors = array_reverse($ancestors);
                foreach ($ancestors as $ancestor) {
                    $output .= $separator . '<a href="' . esc_url(get_permalink($ancestor)) . '">' . esc_html(get_the_title($ancestor)) . '</a>';
                }
            }
            $output .= $separator . '<span class="breadcrumb-text">' . esc_html(get_the_title()) . '</span>';
        }

        // Categories / Tags / Taxonomies
        elseif (is_category() || is_tag() || is_tax()) {
            $term = get_queried_object();
            if ($term && !is_wp_error($term)) {
                if ($term->parent != 0) {
                    $ancestors = get_ancestors($term->term_id, $term->taxonomy);
                    $ancestors = array_reverse($ancestors);
                    foreach ($ancestors as $ancestor) {
                        $ancestor_term = get_term($ancestor, $term->taxonomy);
                        $output .= $separator . '<a href="' . esc_url(get_term_link($ancestor_term)) . '">' . esc_html($ancestor_term->name) . '</a>';
                    }
                }
                $output .= $separator . '<span class="breadcrumb-text">' . esc_html(single_term_title('', false)) . '</span>';
            }
        }

        // Post type archive
        elseif (is_post_type_archive()) {
            $output .= $separator . '<span class="breadcrumb-text">' . esc_html(post_type_archive_title('', false)) . '</span>';
        }

        // Blog home
        elseif (is_home() && !is_front_page()) {
            $blog_title = get_the_title(get_option('page_for_posts', true));
            $output .= $separator . '<span class="breadcrumb-text">' . esc_html($blog_title) . '</span>';
        }

        // Search results
        elseif (is_search()) {
            $output .= $separator . '<span class="breadcrumb-text">' . esc_html__('Search Results for:', 'easy-elements') . ' ' . esc_html(get_search_query()) . '</span>';
        }

        // 404 page
        elseif (is_404()) {
            $output .= $separator . '<span class="breadcrumb-text">' . esc_html__('404 Not Found', 'easy-elements') . '</span>';
        }

        // Combine wp_kses_post allowed tags with SVG tags
        $allowed_tags = wp_kses_allowed_html( 'post' );
        $allowed_tags = array_merge( $allowed_tags, helper_svg_allowed_html() );

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo '<div class="eel-breadcrumb"><div class="breadcrumb-path">' . wp_kses( $output, $allowed_tags ) . '</div></div>';
    }
}
?>
