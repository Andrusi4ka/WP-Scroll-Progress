=== WP Scroll Progress ===
Contributors: relevantas
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A vertical scroll progress line at the edge of the screen, with points for the page's sections.

== Description ==

A thin line at the edge of the screen shows how far the page has been read:
a marker goes down it as the page scrolls, and points on it stand for the
page's sections. A point that has been passed lights up; a click on a point
goes to its section. On phones a bar at the bottom shows the current
section, such as "3/7 Our work", and opens the list of all of them.

Scroll Progress → Line: what the line shows (the sections as points, or a plain
line, which can also go across the top), where the points come from (headings, sections, or
your own list of anchors and links), on which pages the line goes (all, or
the pages ticked), how it looks (side, colors, sizes, marker, swing, names)
and the bar on narrow screens, with a live preview on a desktop, tablet or
phone.

Scroll Progress → Settings: choose which roles may change the line.
Administrators always may.

Reports to Relevant: once a day, and when one of Relevant's plugins is
installed, updated, switched on or off or deleted, the site tells Relevant AS
its address, its WordPress and PHP versions, the plugin's version, how many
users of each role have access, and the role (never the name) of the user
behind the change. This is how Relevant knows where a fix is needed. Relevant
can ask the site to report or to update the plugin.

== Installation ==

1. Download `wp-scroll-progress.zip` from the latest release on https://github.com/Andrusi4ka/WP-Scroll-Progress/releases.
2. Plugins → Add New → Upload Plugin → choose the zip, then activate it.

Newer releases then show up as regular plugin updates.

== Changelog ==

= 1.1.0 =
* Scroll Progress → Line in a new look: a menu of groups (General, Line, Points, Marker, Phones), switches, help behind an "i", and a live preview on a desktop, tablet or phone.
* General → Pages: every page, or only the pages you tick. This replaces "Show on" and "Never on": if you limited the line's pages in 1.0.0, choose them again.
* Line → Type: with points, or a plain line that only shows how much of the page has been read. The plain line can also go across the top of the window.
* Line → Fade the ends: the line fades out towards both of its ends.
* Marker: its size, the names' text size, and the look of the name on hover: background, text, border and corners. A transparent background with no border leaves only the text.
* Phones: the bar's text size, border, corners and shadow.
* Settings → Language: English or Ukrainian, whatever the language of WordPress.

= 1.0.0 =
* First release.
