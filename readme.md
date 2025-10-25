#TFM Sitemap Plugin

A lightweight WordPress plugin that provides custom shortcodes for displaying organized sitemaps and content lists on your website.

## Description

TFM Sitemap adds two powerful shortcodes to help you display organized content on your WordPress site:

- **Page Sitemap**: Display a hierarchical list of all your pages
- **Posts by Category**: Show posts organized by their categories with customizable display options

## Installation

1. Upload the `tfm-sitemap` folder to your `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Configure which shortcodes to enable in Settings → TFM Sitemap

## Shortcodes

### Page Sitemap

Display a hierarchical list of your site's pages.

**Basic Usage:**
`[custom_sitemap]`


**Advanced Usage:**
[custom_sitemap exclude="1,2,3" depth="2"]


**Parameters:**
- `exclude` - Comma-separated list of page IDs to exclude from the sitemap
- `depth` - How many levels deep to display (0 = all levels, 1 = top level only, 2 = top level and children, etc.)

**Example:**
To exclude pages with IDs 5, 10, and 15, and show only 2 levels deep:

`[custom_sitemap exclude="5,10,15" depth="2"]`


### Posts by Category

Display posts organized by their categories in a clean, grouped layout.

**Basic Usage:**
`[posts_by_category]`


**Advanced Usage:**
`[posts_by_category show_count="true" post_order="title" number="5"]`


**Parameters:**
- `show_count` - Set to "true" to display the number of posts in each category
- `post_order` - Order posts by "title", "date", "modified", "rand", etc.
- `post_order_dir` - Order direction: "ASC" (ascending) or "DESC" (descending)
- `number` - Number of posts to show per category (-1 for all posts)
- `orderby` - Order categories by "name", "count", "slug", etc.
- `order` - Category order: "ASC" or "DESC"
- `exclude` - Comma-separated list of category IDs to exclude
- `include` - Comma-separated list of category IDs to include

**Examples:**

Show posts ordered by title, with post counts, maximum 3 posts per category:
`[posts_by_category show_count="true" post_order="title" number="3"]`


Exclude specific categories and order by date (newest first):
`[posts_by_category exclude="1,5" post_order="date" post_order_dir="DESC"]`


Only show posts from specific categories:
`[posts_by_category include="2,7,12" show_count="true"]`


## Plugin Settings

Navigate to **Settings → TFM Sitemap** in your WordPress admin to:

- Enable or disable individual shortcodes
- View detailed documentation for each shortcode
- Configure which shortcodes are active on your site

## Styling

The plugin includes built-in CSS styles that automatically apply to the shortcode outputs. The styles are designed to be clean and professional, but you can easily override them with your own CSS if needed.

The main CSS classes used are:

- `.custom-sitemap-list.hierarchical-sitemap` - Page sitemap container
- `.posts-by-category` - Posts by category container
- `.category-group` - Individual category sections
- `.category-title` - Category headings
- `.category-posts-list` - Posts list within each category

## Frequently Asked Questions

### Can I use both shortcodes on the same page?
Yes, you can use both shortcodes on the same page or post.

### Do these shortcodes work with page builders?
Yes, the shortcodes work with most page builders including Gutenberg, Elementor, Divi, and others.

### Can I customize the appearance?
Yes, you can override the CSS styles by adding custom CSS to your theme's stylesheet or through the WordPress Customizer.

### Are the shortcodes cached?
The shortcodes output dynamic content, so they work with caching plugins but will reflect changes to your pages and posts immediately.

## Support

If you need help with this plugin, please check the documentation above first. For additional support, contact your website developer.

## Changelog

### Version 1.0.0
- Initial release
- Added Page Sitemap shortcode
- Added Posts by Category shortcode
- Added admin settings page

## License

This plugin is licensed under the GPL v2 or later.