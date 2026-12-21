# WP Scroll Progress

A vertical scroll progress line for WordPress. It sits at the edge of the screen and shows how far the page has been read.

![Scroll Progress → Line: the settings in groups on the left, a live preview of a sample page on the right](docs/screenshot.png)

## What it does

- A thin line at the side of the screen, with a marker that goes down it as the page scrolls.
- Points on the line for the page's sections. A passed point lights up, and a click on a point goes to its section.
- On phones, a bar at the bottom shows the current section, such as "3/7 Our work", and opens the list of all sections.

## Settings

Under **Scroll Progress → Line**, the settings in groups (a menu on the left), with a live preview on a desktop, tablet or phone that follows every change before it is saved:

- **General**: the line on or off, and its pages: all of them, or only the pages you tick.
- **Line**: what it shows: the page's sections as points, or a plain line: only how much has been read, at the side or across the top of the window (the plain line only); the side, the distance from the edge, where the line starts and ends, its colors, width and point size, and whether its ends fade out.
- **Points** (for the line with points): they come from the page's headings (H2, H3 or both) or its sections, in the whole page or in an area you name; plus points of your own (a name and an anchor such as `#prices`, or a link), dragged into order. They go on the line as far down as on the page, or evenly.
- **Marker**: plumb, drop, circle, arrow or none, its size and how much it swings; the names on hover and beside the marker, their text size, and the look of the name on hover (background, text, border, corners: a transparent background with no border leaves only the text).
- **Phones**: from which window width the line shows; below it, the bar: its colors, text size, border, corners and shadow.

Under **Scroll Progress → Settings**, choose which roles may change the line. Administrators always may.

## Reports to Relevant

Once a day, and when one of Relevant's plugins is installed, updated, activated, deactivated or deleted, the site tells Relevant AS its address, its WordPress and PHP versions, the plugin's version, how many users of each role have access, and the role (never the name) of the user behind the change. This is how Relevant knows where a fix is needed. Relevant can ask the site to report or to update the plugin. Nothing runs on the site's own pages.

See [beacon/README.md](beacon/README.md).

## Requirements

- WordPress 6.0 or later
- PHP 7.4 or later

## Installation

Download `wp-scroll-progress.zip` from the [latest release](https://github.com/Andrusi4ka/WP-Scroll-Progress/releases/latest) and upload it under **Plugins → Add New → Upload Plugin**. Newer releases then show up as regular plugin updates.

Deleting the plugin removes its settings from the database.

## Credits

- Updates: [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker), MIT.
- Color picker: [Pickr](https://github.com/Simonwep/pickr) 1.9.1, MIT.

## Author

[Relevant AS](https://relevant.no/)

## License

GPLv2 or later.
