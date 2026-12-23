=== Frontend & Backend CSS ===
Contributors: carlosmr96
Donate link: https://www.paypal.me/carlosmr96/5
Tags: css, custom css, dashboard
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.0.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manage public and dashboard CSS separately with preview and rollback.

== Description ==

Settings > Custom CSS. Preview uses the home page or dashboard in an iframe. Restore swaps the previous saved CSS for the selected area. Open /wp-admin/?cmr_safe=1 to bypass admin CSS. The editor always bypasses it. Trusted administrators only. Remote URLs in your CSS may request third-party resources.

== Installation ==

1. Upload the individual ZIP under Plugins > Add New on a staging site.
2. Activate the plugin. See Description for usage.

== Frequently Asked Questions ==

= What happens when I deactivate the plugin? =

Your content and settings are retained. Remove any shortcodes from published pages before deactivation.

= Can I use this on a multisite network? =

This version is intended for individual sites. Network-wide activation is not supported.

== Changelog ==

= 1.0.1 =
* Use native translation discovery on WordPress 6.8 and later.
* Show a one-time notice only after a confirmed settings save.
* Use the current admin screen to protect the editor and require the exact recovery flag.

= 1.0.0 =
* First release. Includes English and Spanish interface strings.
