=== Woven & Wild Admin Contextual Status Banner ===
Contributors: wovenwild
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
License: GPLv2 or later

== Description ==
A lightweight utility for the Woven & Wild content team to distinguish between live and draft content on the frontend. This prevents accidental sharing of draft URLs with influencers.

== Installation ==
1. Create a folder named `woven-wild-status-banner` in `/wp-content/plugins/`.
2. Place the PHP file inside.
3. Activate the plugin through the 'Plugins' menu in WordPress.

== Hooks Used ==
* wp_body_open: Injects the banner immediately after the opening body tag.
* is_singular(): Restricts the banner to individual content views.