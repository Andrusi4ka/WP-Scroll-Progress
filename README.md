# WP Scroll Progress

A vertical scroll progress line for WordPress. It sits at the edge of the screen and shows how far the page has been read.

![Scroll Progress → Line: the settings in cards on the left, a live preview of a sample page on the right](docs/screenshot.png)

## What it does

- A thin line at the side of the screen, with a marker that goes down it as the page scrolls.
- Points on the line for the page's sections. A passed point lights up, and a click on a point goes to its section.
- On phones, a bar at the bottom shows the current section, such as "3/7 Our work", and opens the list of all sections.

## Settings

Under **Scroll Progress → Line**, with a live preview (desktop and phone) that follows every change before it is saved:

- **Points**: from the page's headings (H2, H3 or both) or its sections, in the whole page or in an area you name; plus points of your own (a name and an anchor such as `#prices`, or a link), dragged into order. They go on the line as far down as on the page, or evenly.
- **Where**: every page, or single posts of the types you choose; never on the pages you list.
- **Look**: the side, the distance from the edge, where the line starts and ends, its colors, width and point size, the marker (plumb, drop, circle, arrow or none) and how much it swings, the names on hover and beside the marker.
- **Narrow screens**: from which window width the line shows; below it, the bar and its colors.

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
