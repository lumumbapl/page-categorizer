=== Page Categorizer: Categories and Tags for Pages ===
Contributors: lumiblog, sebu4, mosescursor
Donate link: https://lumumbas-blog.co.ke/support-wp-plugins
Tags: page categories, page tags, categories, tags, taxonomy
Requires PHP: 7.4
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.5.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Easily add Categories and Tags to WordPress Pages.

== Description ==

The **"Page Categorizer"** plugin is a simple yet powerful solution that enables WordPress users to categorize their Pages using the existing Category and Tag taxonomies. By default, WordPress only allows categorizing Posts, but this plugin extends the functionality to include Pages as well.

With this plugin activated, users can easily assign Categories and Tags to their Pages, just like they would for Posts. This feature enhances the organization and structure of website content, making it easier for visitors to navigate and find relevant information.

= Features =

* **Assign Categories to Pages**: Users can associate one or more Categories with their Pages, including parent and child Categories.
* **Add Tags to Pages**: Similar to Posts, users can add relevant Tags to their Pages, allowing for improved searchability and content discovery.
* **Integrated into the WordPress Admin**: Users can assign Categories and Tags to Pages directly from the Page editing screen, just like they do for Posts. Works in both the block editor and the classic editor.
* **Category and Tag Archives**: The plugin automatically includes Pages in Category and Tag archive pages (for example category.php, tag.php or archive.php in your theme), making it easy for visitors to browse and discover relevant Pages.
* **Plays well with other plugins**: Pages are added alongside any other post types that your theme or other plugins already show on Category and Tag archives, instead of replacing them.

= What are the benefits? =

There are various benefits of adding categories to Pages. You can:

* Embed a Category based list of Pages
* Create a Tag based archive for Pages
* Create a Category based archive for Pages
* Hide Pages belonging to certain Categories
* and so much more.

In case of any issues with the plugin, get support via the [Forums](https://wordpress.org/support/plugin/page-categorizer/).

== Installation ==

This section describes how to install the plugin and get it working.

1. Unzip the archive and upload the entire folder to the /wp-content/plugins/ directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Visit the Page editing screen
4. Add Categories and Tags to Pages just like you do for Posts

== Screenshots ==

1. Page Edit Screen
2. 'Categories' link added under Pages link

== Frequently Asked Questions ==

= Why would I need to categorize Pages? =

Categorizing Pages can be beneficial in several ways:

* It helps organize your website content better, making it easier for visitors to find relevant information.
* It lets you group related Pages under the same Category or Tag, even when they sit in different places in your Page hierarchy.
* It improves discoverability by enabling visitors to browse and discover Pages through Category and Tag archives.

= Can I assign multiple Categories and Tags to a single Page? =

Yes, absolutely. Just like Posts, you can assign multiple Categories and Tags to a single Page. This allows for more granular organization and tagging of your content.

= Will adding Categories and Tags to Pages affect my existing Post categories and tags? =

Your existing Categories, Tags and Post assignments are not changed. Pages use the same Categories and Tags as your Posts, so a Category such as "News" can hold both Posts and Pages, and its archive will list both. Category post counts will include Pages assigned to that Category.

= Will this plugin work with my existing theme? =

Yes, the plugin works with any WordPress theme. It uses the Category and Tag features already built into WordPress, so your theme's existing Category and Tag templates will display Pages too.

= I use another plugin that adds its own post types to Category archives. Will they still show? =

Yes. Since version 1.5.2, Page Categorizer adds Pages to the post types already being shown, so post types added by your theme or other plugins stay on the archive.

== Changelog ==

= Version 1.5.2 =
* Fixed: Post types added to Category and Tag archives by themes or other plugins no longer get removed
* Fixed: Pages now show on Tag archives opened by Tag ID (for example ?tag_id=5)
* Fixed: Support forum link now points to the Page Categorizer forum
* Fixed: FAQ now correctly explains that Pages share the same Categories and Tags as Posts
* Tidied code formatting and added inline documentation
* Updated plugin name, tags, icon and banners
* WordPress 7.2 compatibility test passed
* PHP 8.6 compatibility test passed

= Version 1.5.1 =
* Updated links on the plugin header

= Version 1.5.0 =
* PHP 8.5 compatibility test passed

= Version 1.4.0 =
* WordPress 6.9 compatibility test passed

= Version 1.3.0 =
* UPDATE: Plugin screenshots
* UPDATE: Plugin information

= Version 1.2.0 =
* WordPress 6.8 compatibility test passed
* PHP 8.4 compatibility test passed

= Version 1.1.1 =
* WordPress 6.7 compatibility test passed

== Upgrade Notice ==

= Version 1.5.2 =
Fixes custom post types disappearing from Category and Tag archives. Tested with WordPress 7.2 and PHP 8.6.
