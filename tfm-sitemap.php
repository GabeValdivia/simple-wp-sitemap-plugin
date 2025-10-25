<?php
/**
 * Plugin Name: TFM Sitemap
 * Plugin URI: https://topfiremedia.com/
 * Description: Custom sitemap and content display shortcodes for TFM website
 * Version: 1.0.0
 * Author: Gabe Valdivia
 * License: GPL v2 or later
 * Text Domain: tfm-sitemap
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class TFM_Sitemap {
    
    private $shortcodes;
    private $option_name = 'tfm_sitemap_settings';
    
    public function __construct() {
        $this->shortcodes = array(
            'custom_sitemap' => array(
                'name' => 'Page Sitemap',
                'description' => 'Display hierarchical sitemap of pages',
                'function' => array($this, 'custom_sitemap_shortcode')
            ),
            'posts_by_category' => array(
                'name' => 'Posts by Category',
                'description' => 'Display posts grouped by category',
                'function' => array($this, 'posts_by_category_shortcode')
            )
        );
        
        add_action('init', array($this, 'init'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'admin_init'));
        add_action('plugins_loaded', array($this, 'load_textdomain'));
    }
    
    public function load_textdomain() {
        load_plugin_textdomain('tfm-sitemap', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    public function init() {
        $settings = get_option($this->option_name, array());
        
        foreach ($this->shortcodes as $shortcode => $data) {
            if (isset($settings[$shortcode]) && $settings[$shortcode] === 'on') {
                add_shortcode($shortcode, $data['function']);
            }
        }
        
        // Enqueue CSS
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
    }
    
    public function enqueue_styles() {
        wp_add_inline_style('wp-block-library', $this->get_css_styles());
    }
    
    private function get_css_styles() {
        return "
        /* TFM Sitemap Styles */
        
        /* Hierarchical Sitemap Styling */
        .custom-sitemap-list.hierarchical-sitemap {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .custom-sitemap-list.hierarchical-sitemap li {
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .custom-sitemap-list.hierarchical-sitemap li:last-child {
            border-bottom: none;
        }

        .custom-sitemap-list.hierarchical-sitemap li a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .custom-sitemap-list.hierarchical-sitemap li a:hover {
            color: #007cba;
        }

        /* Posts by Category Styling */
        .posts-by-category {
            font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif;
        }

        .category-group {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #007cba;
        }

        .category-title {
            color: #2c3338;
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0 0 1rem 0;
            padding: 0;
        }

        .category-title .post-count {
            color: #666;
            font-weight: normal;
            font-size: 0.9em;
        }

        .category-posts-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .category-post-item {
            padding: 0.5rem 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .category-post-item:last-child {
            border-bottom: none;
        }

        .category-post-item a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s ease;
            display: block;
            padding: 0.25rem 0;
        }

        .category-post-item a:hover {
            color: #007cba;
            text-decoration: underline;
        }
        ";
    }
    
    // Shortcode functions
    public function custom_sitemap_shortcode($atts) {
        $atts = shortcode_atts(
            array(
                'exclude' => '',
                'depth'   => '0',
            ),
            $atts,
            'custom_sitemap'
        );

        $exclude_ids = ! empty($atts['exclude']) ? array_map('intval', explode(',', $atts['exclude'])) : array();
        $depth = intval($atts['depth']);

        $output = wp_list_pages(array(
            'title_li'    => '',
            'echo'        => 0,
            'exclude'     => implode(',', $exclude_ids),
            'depth'       => $depth,
            'sort_column' => 'post_title',
            'post_type'   => 'page',
            'post_status' => 'publish'
        ));

        if (empty($output)) {
            return '<p>No published pages found.</p>';
        }

        return '<ul class="custom-sitemap-list hierarchical-sitemap">' . $output . '</ul>';
    }
    
    public function posts_by_category_shortcode($atts) {
        $atts = shortcode_atts(
            array(
                'exclude'    => '',
                'include'    => '',
                'orderby'    => 'name',
                'order'      => 'ASC',
                'post_order' => 'date',
                'post_order_dir' => 'DESC',
                'show_count' => 'false',
                'number'     => '-1',
            ),
            $atts,
            'posts_by_category'
        );

        $cat_args = array(
            'orderby'    => $atts['orderby'],
            'order'      => $atts['order'],
            'hide_empty' => true,
        );

        if (!empty($atts['exclude'])) {
            $cat_args['exclude'] = array_map('intval', explode(',', $atts['exclude']));
        }
        if (!empty($atts['include'])) {
            $cat_args['include'] = array_map('intval', explode(',', $atts['include']));
        }

        $categories = get_categories($cat_args);

        if (empty($categories)) {
            return '<p>No categories found.</p>';
        }

        $output = '<div class="posts-by-category">';

        foreach ($categories as $category) {
            $post_args = array(
                'category__in' => array($category->term_id),
                'orderby'      => $atts['post_order'],
                'order'        => $atts['post_order_dir'],
                'posts_per_page' => intval($atts['number']),
                'post_status'  => 'publish',
            );

            $posts = get_posts($post_args);

            if (empty($posts)) {
                continue;
            }

            $count_display = ($atts['show_count'] === 'true') ? ' <span class="post-count">(' . $category->count . ')</span>' : '';
            $output .= '<div class="category-group">';
            $output .= '<h3 class="category-title">' . esc_html($category->name) . $count_display . '</h3>';
            $output .= '<ul class="category-posts-list">';
            
            foreach ($posts as $post) {
                $output .= '<li class="category-post-item">';
                $output .= '<a href="' . esc_url(get_permalink($post->ID)) . '">' . esc_html($post->post_title) . '</a>';
                $output .= '</li>';
            }
            
            $output .= '</ul>';
            $output .= '</div>';
        }

        $output .= '</div>';
        return $output;
    }
    
    // Admin functions
    public function add_admin_menu() {
        add_options_page(
            __('TFM Sitemap Settings', 'tfm-sitemap'),
            __('TFM Sitemap', 'tfm-sitemap'),
            'manage_options',
            'tfm-sitemap',
            array($this, 'admin_page')
        );
    }
    
    public function admin_init() {
        register_setting('tfm_sitemap_settings_group', $this->option_name);
    }
    
    public function admin_page() {
        $settings = get_option($this->option_name, array());
        ?>
        <div class="wrap">
            <h1><?php _e('TFM Sitemap Settings', 'tfm-sitemap'); ?></h1>
            <p><?php _e('Enable or disable the shortcodes you want to use on your site.', 'tfm-sitemap'); ?></p>
            
            <form method="post" action="options.php">
                <?php 
                settings_fields('tfm_sitemap_settings_group');
                do_settings_sections('tfm_sitemap_settings_group');
                ?>
                
                <table class="form-table">
                    <?php foreach ($this->shortcodes as $shortcode => $data): ?>
                    <tr>
                        <th scope="row">
                            <label for="<?php echo esc_attr($shortcode); ?>">
                                <?php echo esc_html($data['name']); ?>
                            </label>
                        </th>
                        <td>
                            <input type="checkbox" 
                                   name="<?php echo esc_attr($this->option_name); ?>[<?php echo esc_attr($shortcode); ?>]" 
                                   id="<?php echo esc_attr($shortcode); ?>" 
                                   <?php checked(isset($settings[$shortcode]) && $settings[$shortcode] === 'on'); ?> 
                                   value="on" />
                            <p class="description">
                                <?php echo esc_html($data['description']); ?><br>
                                <code>[<?php echo esc_html($shortcode); ?>]</code>
                            </p>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                
                <?php submit_button(__('Save Settings', 'tfm-sitemap')); ?>
            </form>
            
            <div class="shortcode-documentation">
                <h2><?php _e('Shortcode Documentation', 'tfm-sitemap'); ?></h2>
                
                <h3><?php _e('Page Sitemap', 'tfm-sitemap'); ?></h3>
                <p><code>[custom_sitemap exclude="1,2,3" depth="2"]</code></p>
                <ul>
                    <li><strong>exclude</strong>: <?php _e('Comma-separated page IDs to exclude', 'tfm-sitemap'); ?></li>
                    <li><strong>depth</strong>: <?php _e('How many levels deep to display (0 for all)', 'tfm-sitemap'); ?></li>
                </ul>
                
                <h3><?php _e('Posts by Category', 'tfm-sitemap'); ?></h3>
                <p><code>[posts_by_category show_count="true" post_order="title" number="5"]</code></p>
                <ul>
                    <li><strong>show_count</strong>: <?php _e('"true" to show post count', 'tfm-sitemap'); ?></li>
                    <li><strong>post_order</strong>: <?php _e('"title", "date", etc.', 'tfm-sitemap'); ?></li>
                    <li><strong>number</strong>: <?php _e('Posts per category to show', 'tfm-sitemap'); ?></li>
                </ul>
            </div>
        </div>
        
        <style>
        .shortcode-documentation {
            margin-top: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
            border-left: 4px solid #007cba;
        }
        .shortcode-documentation h2 {
            color: #2c3338;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }
        .shortcode-documentation h3 {
            margin-top: 25px;
            color: #007cba;
        }
        .shortcode-documentation code {
            background: #e7e7e7;
            padding: 3px 6px;
            border-radius: 3px;
            font-family: Consolas, Monaco, monospace;
        }
        .shortcode-documentation ul {
            margin-left: 20px;
        }
        .shortcode-documentation li {
            margin-bottom: 5px;
        }
        </style>
        <?php
    }
}

// Initialize the plugin
new TFM_Sitemap();

// Activation hook
register_activation_hook(__FILE__, 'tfm_sitemap_activate');
function tfm_sitemap_activate() {
    // Set default settings on activation
    $default_settings = array(
        'custom_sitemap' => 'on',
        'posts_by_category' => 'on'
    );
    
    if (!get_option('tfm_sitemap_settings')) {
        add_option('tfm_sitemap_settings', $default_settings);
    }
}