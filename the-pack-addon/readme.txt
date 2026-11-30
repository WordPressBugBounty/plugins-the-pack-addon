=== The Pack Elementor addon ===
Contributors: webangon
Tags:addons, elementor, elementor widgets, header footer,template library
Requires at least: 5.0
Tested up to: 7.1
Stable tag: 2.1.9
Requires PHP: 7.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

== Description == 

110+ innovative elements and extensions will improve your Elementor page creation experience. Utilize our simple-to-use elements to give your page builder more capabilities. They were created to make the design of your next WordPress pages and posts easier and more attractive than before.

### Completely Customizable

There are several options available for each widget, allowing you to completely create your website. With a little ingenuity, you can create almost any design.

### Light Weight & Instant Loading

No supplemental materials or clumsy coding to slow down your website. enhanced for lightning-fast loading and immediate Live editing.

### 500+ Ready Sections

Design your website to stand out from the competition with the pre-made templates and sections included in The Pack.


<iframe width="560" height="315" src="https://www.youtube.com/embed/xI7wwBkPcUc" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>


==== KEY FEATURES ====
-
- Header Footer Builder
- Widget Builder
- Mega Menu Builder
- 110+ Free and Premium Widgets
- 130+ Ready Sections
- Fully Responsive
- Build with Elementor


== Starter sites ==

Free well crafter starter sites. 
<iframe width="560" height="315" src="https://www.youtube.com/embed/r-a3arD2ZIk" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>


### 🔥 WHAT’S NEXT
If you like The Pack Addon, then consider checking out our other WordPress Plugins:

🔔 **[Icon Element](https://wordpress.org/plugins/icon-element/)** – Best elementor icon fonts.

🔔 **[Xl Tab](https://wordpress.org/plugins/xl-tab/)** – Best elementor tab & accordion plugin.

🔔 **[News Element](https://wordpress.org/plugins/news-element/)** – Best elementor blog magazine addon.

== Screenshots ==
1. Template button
2. Import starter sites
3. Import sections & widgets


== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/plugin-name` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. All Settings will be found in Admin sidebar -> The Pack menu
4. (Make your instructions match the desired user flow for activating and installing your plugin. Include any steps that might be needed for explanatory purposes)


== Frequently Asked Questions ==

= How can I contact/report issue? =

Just drop a message, [here](https://webangon.com/contact/)

= How to use The Pack Addon? =

Login your WordPress dashboard,  From the left menu click the pack menu.

= Elementor editor fails to load or not working? =
It's due to your server PHP settings. Increase your server PHP memory limit from the wp-config.php file or php.ini file.  If you don't have an idea about it. Please contact your hosting provider and ask to increase
* PHP memory_limit = 512M
* max_execution_time = 300

= Can you build a custom feature or a whole site with The Pack? =

Yes. I wrote The Pack, and I also take on paid custom work: new features built as a small add-on, full sites and stores, and migrations. [Tell me what you need](https://webangon.com/hire/?utm_source=wporg&utm_medium=readme&utm_campaign=the-pack-addon) and I reply within one working day.


== Changelog ==

= 2.1.9 =
* Security: Fixed missing authorization in the theme-builder `lakit_theme_builder_save_conditions` editor action, which let any logged-in user (Subscriber+) change or remove the display conditions of header, footer and popup templates. The action now requires permission to edit the template.
* Security: The `lakit_theme_builder_conditions_check_conflicts` action now requires the same permission, and its template links are escaped.
* Security: The query-control autocomplete and title lookups now require the `edit_posts` capability, and user/author lookups (names and emails) require `list_users`.
* Security: Contact form select answers must match one of the configured options.
* Fix: Removed the unused `elementor_template` AJAX action, which pointed to a missing callback.

= 2.1.8 =
* Security: Fixed unauthenticated arbitrary email sending through the Contact Form widget (`tp_process_form` AJAX action). The recipient, subject and response messages are no longer sent from the browser; the server reads them from the saved widget settings.
* Security: Contact form submissions are checked against the configured fields, values are escaped in the email body, recipients are validated with `is_email()`, and submissions are rate limited per visitor.
* Security: Escaped contact form field labels, placeholders and select options on output.

= 2.1.7 =
* Security: Fixed an authenticated (Subscriber+) stored XSS in the popup display-settings save action. The `lakit_popup_save_display_settings` editor action now verifies that the target is a popup document and that the current user is allowed to edit it before saving its trigger/timing settings.
* Security: Popup display settings are now sanitized server-side before being stored in post meta.
* Security: Hardened the popup "On Scroll To Element" trigger so a stored selector value is always treated as a CSS selector and never parsed as HTML.

= 2.1.6 =
* Maintenance and compatibility updates.


== Upgrade Notice ==

= 2.1.9 =
Security release. Fixes missing authorization in the theme-builder display conditions. Update immediately.

= 2.1.8 =
Security release. Fixes unauthenticated email sending through the Contact Form widget. Update immediately.

= 2.1.7 =
Security release. Fixes an authenticated stored XSS in the popup module. Update immediately.


