=== EnAdmin UI Theme ===
Contributors: dllister
Tags: admin theme, dark mode, admin, dashboard, white label
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A modern admin layout with an icon sidebar and section panel, per-user light, dark and automatic modes, and your branding.

== Description ==

EnAdmin UI Theme gives the WordPress admin a modern application layout, not just new colors: a compact icon sidebar, a section panel with the submenu of the current menu, rounded cards and refined tables, forms and buttons.

Every user chooses their own light, dark or automatic mode, and screens that have no dark mode of their own (such as WooCommerce Analytics or page builders) stay readable in light mode. Everything is loaded from your own site: no fonts, icons or scripts from other servers.

**Features**

* Light, dark and automatic mode (follows the device setting). Each user picks their own mode from the toolbar or their profile.
* Accent color: eight presets or any custom color.
* Icon sidebar in dark, light or accent color.
* Adjustable rounded corners.
* Inter font included with the plugin (no external requests), or the system font.
* Branding: your own logo (with an optional dark mode version), admin favicon, custom footer text and option to hide the WordPress version.
* Toolbar: hide items (WordPress logo, site name, comments, "New" menu, updates, search) and change the "Howdy" greeting.
* Menu: hide menu items for users who are not administrators.
* Dashboard: hide the default widgets and add your own welcome widget.
* Export, import and reset your settings.
* Floating submenus always stay inside the window.
* Instant preview on the settings screen.
* One switch to turn the theme on or off for the whole site.

The admin theme is applied to every user when it is switched on. Only the color mode is a personal choice.

**For developers**

Other plugins can register extra themes with the `enadmin_ui_themes` filter. Each theme can load its own stylesheet after the base one and override the CSS variables.

Use the `enadmin_ui_light_only_screen` filter to keep a screen of your plugin in light mode.

**Optional Pro add-on**

The free plugin is complete on its own. The optional Enwebs Suite Pro add-on (a separate plugin) adds premium admin templates, a menu editor, role profiles, a notification center, a dashboard builder and full white label, and the same license unlocks the Pro features of the other Enwebs plugins. Nothing in this plugin is locked or limited.

== Installation ==

1. Upload the `enadmin-ui-theme` folder to `/wp-content/plugins/` or install it from the Plugins screen.
2. Activate the plugin.
3. Open EnAdmin UI in the admin menu to choose the accent color, sidebar style and branding.
4. Change your color mode with the icon at the top right of the toolbar.

== Frequently Asked Questions ==

= Does it change the front end of my site? =

No. Only the admin screens are restyled.

= Can each user have their own mode? =

Yes. Every user chooses light, dark or automatic. Administrators set the default mode for users who have not chosen yet.

= How do I go back to the default WordPress look? =

Turn off the switch in EnAdmin UI › Appearance, or deactivate the plugin.

= Does it work with WooCommerce and Elementor? =

Yes. Their classic screens (orders, products, settings, status) follow your color mode. The post and page editor follows your mode too. Screens that are built as apps without a dark mode of their own (WooCommerce Home and Analytics, the Elementor panel and the site editor) stay in light mode so nothing becomes unreadable. Developers can change this with the `enadmin_ui_light_only_screen` filter.

= Something looks broken and I cannot reach the settings. What can I do? =

Add `define( 'ENADMIN_UI_DISABLE', true );` to wp-config.php. It switches the theme off without deleting your settings.

= Where can I get support? =

Visit https://dev.xcodevs.com or open the Help tab in EnAdmin UI.

= Does it load files from external servers? =

No. The font and icons are included with the plugin.

== External services ==

EnAdmin UI Theme does not connect to any external service by itself. It sends no data anywhere and loads no remote files: the icons and fonts are included in the plugin.

The Help tab and the Enwebs Suite Pro tab show links to the websites of the developer, Enwebs Estudios. Nothing is sent when these screens load; the website opens only when you click a link, like any other link in your browser.

* enwebs.net - the plugin website and the other free Enwebs plugins. Used for the "Plugin website", "Developer" and "Get the free plugin" links. Terms of service: https://enwebs.net/legal/terms-of-service - Privacy policy: https://enwebs.net/legal/privacy-policy
* docs.xcodevs.com - the user guide of the plugin. Used for the "User guide" link. It is part of the XcodeVS website: Terms of use: https://dev.xcodevs.com/p/terms-of-use - Privacy policy: https://dev.xcodevs.com/p/privacy-policy
* dev.xcodevs.com - support and the optional Enwebs Suite Pro add-on. Used for the "Support" and "Get Enwebs Suite Pro" links. Terms of use: https://dev.xcodevs.com/p/terms-of-use - Privacy policy: https://dev.xcodevs.com/p/privacy-policy

== Screenshots ==

1. Dashboard in light mode.
2. Dashboard in dark mode.
3. Settings screen.

== Changelog ==

= 1.0.6 =
* Tested with WordPress 7.2.
* Menu and toolbar icons keep the theme colors and size with the SVG icons of WordPress 7.2.

= 1.0.5 =
* The import of settings is sanitized as soon as it is received; the exported file keeps working.
* The accent color and corner radius are validated and escaped where the CSS is added.
* Script variables use the plugin prefix (enadmin_ui_vars).
* The readme explains the links to enwebs.net and dev.xcodevs.com.

= 1.0.4 =
* The custom CSS field was removed: plugins on WordPress.org may not save arbitrary CSS.
* Output is escaped where it is printed, following the WordPress.org guidelines.

= 1.0.3 =
* The Enwebs Suite Pro page now shows what the optional add-on adds to this plugin and to every other Enwebs plugin.

= 1.0.2 =
* The Pro add-on is now called Enwebs Suite Pro: one license for the Pro features of EnAdmin UI, EnMigrate and EnLogin.
* Roles, Tools and Activity tabs present the optional Enwebs Suite Pro add-on when it is not installed.

= 1.0.1 =
* The post and page editor now follows the light, dark or automatic mode and the accent color.
* Fixed the "Search" toolbar option on WordPress 6.9 and later.
* Floating submenus stay open while the mouse moves to them.

= 1.0.0 =
* First release.

== Credits ==

* Developed by Enwebs Estudios — https://enwebs.net

* Inter font by Rasmus Andersson, SIL Open Font License 1.1.
* Bootstrap Icons, MIT License.
