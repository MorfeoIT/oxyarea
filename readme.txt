=== OxyArea – Private Client Area & User Portal ===
Contributors: oxysoft
Tags: client portal, private area, user dashboard, login redirect, content restriction
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 0.1.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Private client areas for WordPress: frontend login, roles, role dashboards, login redirects and content restriction.

== Description ==

Building a private area in WordPress usually means installing a role editor, a
frontend login plugin, a redirect plugin, a restriction plugin, a portal plugin,
and then writing the glue by hand. OxyArea is that stack as one product.

Private areas, not memberships. There is no subscription billing here, no course
engine, no social wall. What there is: people sign in, they land where they
should, and they see what is theirs.

= What it does =

* Frontend login, logout, password reset and profile, as blocks and shortcodes.
* Create and edit roles, and assign them, without a second plugin.
* Send each role where it belongs after login, after logout, after registration.
* Build a dashboard once and let a thousand users of that role open it.
* Restrict pages and posts to signed-in users or to particular roles, including
  keeping them out of search, feeds and the REST API.
* Publish notices to a role.
* A documented extension API, so add-ons never have to edit the plugin.

= Security =

Access is decided in one place, server-side, per resource, and denied unless
something explicitly allows it. Hiding a menu item is not access control and is
not treated as such here.

Security fixes ship to every edition. A vulnerability is never an upgrade prompt.

= OxyArea PRO =

The free plugin builds private areas by role. When a site needs each individual
customer or each company to see different documents and different data, that is
what OxyArea PRO adds: per-user areas, companies and groups, a secure file vault,
advanced redirect and visibility conditions, notifications, an audit log, and
WooCommerce and Elementor integration.

PRO is a separate plugin, distributed at https://oxywp.com/oxyarea/. Nothing in
the free plugin is disabled code waiting for a licence key.

== Installation ==

1. Install and activate the plugin.
2. Open OxyArea and pick the kind of private area you are building.
3. Choose or create the role it is for.
4. Put the login block on a page.
5. Build the dashboard that role will land on.
6. Restrict the content that belongs to it.

== Frequently Asked Questions ==

= Is this a membership plugin? =

No. There is no billing, no subscription and no paywall engine. OxyArea decides
who may see what once they have an account; how they got the account is somebody
else's job.

= Does it need WooCommerce, Elementor or a page builder? =

No. Dashboards are built with the block editor. WooCommerce and Elementor
integration exists in PRO and is optional there too.

= Does it phone home? =

No. The plugin sends nothing about your site, your users or what they do: there is no telemetry. The one request it makes is to oxywp.com, to ask whether a newer version exists — see "External services" below, which also says how to switch it off.

= What happens to my data if I delete the plugin? =

Nothing is removed unless you first turn on "delete data on uninstall". Switching
the plugin off removes nothing at all.

== Screenshots ==

1. The private area a customer sees after signing in. One template serves everybody who holds the role.
2. Sign in, and ask for a new password, on a page of your own site rather than wp-login.php.
3. Roles: create them, see who holds them, and edit what they may do without a second plugin.
4. Redirects, with the question a support ticket actually asks — where does each role land after signing in, and which rule decided it.
5. A dashboard built in the block editor, with the audience chosen beside it.
6. The preview: what a role gets, without signing in as anybody.
7. Settings. Five of them, and the only one that can lose work says so plainly.

== External services ==

This plugin is not in the WordPress.org directory, so it asks the site it is distributed from, oxywp.com, whether a newer version exists.

* What is requested: one small file, https://oxywp.com/downloads/oxyarea.json, when WordPress checks for updates (about twice a day) and when you open the Updates screen. When you choose to update, the new package is downloaded from the same site and compared with its published checksum before it is installed.
* What is sent: the plugin's name and version, in the User-Agent of the request. Nothing about your site: no address, no email, no usage data. As with any request, the server sees the IP address it comes from.
* How to switch it off: add `define( 'OXYWP_DISABLE_UPDATE_CHECKS', true );` to wp-config.php. The plugin then asks nothing at all, and new versions are installed by hand.

oxywp.com is run by Oxysoft. Privacy policy: https://oxywp.com/privacy.html

== Changelog ==

= 0.1.3 =
* Updates arrive on their own. This plugin is not in the WordPress.org directory, so until now a site was never told that a new version existed: from this one on WordPress shows it on the Plugins screen like any other update, and the package is checked against its published checksum before it is installed. "External services" below says exactly what is asked and how to switch it off.
* The Italian translation is loaded on WordPress 6.5 and 6.6 as well: there the plugin stayed in English, because those versions do not look inside a plugin for its language files.
* Tested with WordPress 7.2.

= 0.1.2 =
* Editing a restricted page no longer leaves a warning in the log, and only one of the two choices in the box is marked.

= 0.1.1 =
* Italian translation included: 272 strings, in the words the screens actually use.

= 0.1.0 =
* First public release.
* Sign-in, sign-out, forgotten password, set a new password and profile, as blocks and as shortcodes.
* A role editor that refuses to remove the last administrator or to take away your own access.
* One dashboard per audience, built in the block editor, with the most specific one winning.
* Sign-in, sign-out and registration redirects by audience, with a most-specific-wins order.
* Redirect rules that begin or stop on a date.
* Content restriction on any post or page, by role, by capability, by anybody signed in or by nobody.
* Four ways to refuse: send to sign-in, show a message, 403 or 404 — per site and per page.
* Excerpts, feeds, search results, REST responses and the sitemap covered by the same decision as the page.
* wp-admin kept for the people who have business there, and closed to the people who do not.
* Export and import the whole configuration as one file, adding rather than replacing.
* A setup wizard that builds a sign-in page, a dashboard and a restricted page.
* Nothing is deleted on deactivation, and nothing on uninstall unless you switch it on first.
* No telemetry: the plugin sends nothing about the site to any server of ours.
* Italian translation included.
