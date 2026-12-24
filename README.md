![Icon List](.github/assets/banner-1544x500.png)

# Icon List

Add icons to the WordPress List block: check lists, contact details and features, with six ready-made designs.

**[Download the plugin](https://wordpress.org/plugins/icon-list/)** from WordPress.org, or search for "Icon List" under **Plugins → Add New Plugin**. Please do not use "Code → Download ZIP": its folder has the wrong name.

[Live Preview](https://plugins.designorbital.com/icon-list-plugin/) | [Documentation](https://designorbital.com/wordpress-doc/how-to-use-icon-list-block/) | [Free Themes](https://designorbital.com/theme-price/free/) | [More Free Blocks](https://wordpress.org/plugins/designorbital-starter-blocks/) | [GitHub](https://github.com/designorbital/icon-list)

Icon List puts icons in front of your list items. It works with WordPress's own **List** block, so you type, press Enter, add links and use bold text as you always do.

* **Six ready-made designs**: check list, contact details, icons in circles, lines between items, in a row, and cards in columns. Or start blank.
* **One icon for the whole list**, or a different one for each item.
* **WordPress's icon library**, plus phone, WhatsApp, Facebook, Instagram, LinkedIn, YouTube and more.
* **Works with the lists you already have**: select a List block and choose an icon.
* **Your theme's look**: it follows your theme's fonts and colors. You can change the icon's color, size and background.
* **Icon and link together**: when an item is one link, such as a phone number, the icon is part of it.
* **Light**: no icon font and no JavaScript on your site for the block. Its styles load only on pages with an icon list.
* **Nothing is locked in**: without the plugin, your lists stay normal WordPress lists.

This plugin does not collect any data, set cookies, or connect to external services.

### How to use it

1. Add the **Icon List** block to a page and choose a design.
2. Type your text. Enter adds the next item.
3. Click the icon button in an item's toolbar to change its icon.
4. Select the whole list to change its layout, colors and sizes, or use **Change design** in its toolbar.

### Do you use the old Icon List widget?

Widgets made with version 0.6 or earlier keep working and look the same. For new lists, use the block.

### More from DesignOrbital

[DesignOrbital Starter Blocks](https://wordpress.org/plugins/designorbital-starter-blocks/) adds more free blocks, such as a slider, counters and a countdown.

## Installation

1. In your dashboard, go to **Plugins → Add New Plugin** and search for "Icon List".
2. Install and activate the plugin.
3. The Icon List page opens, with the first steps. You find it later under **Settings → Icon List**.
4. Edit a page and add the **Icon List** block.

## Frequently Asked Questions

### Can I add icons to a list I already have?

Yes. Select the whole List block, open **Icon List (DesignOrbital)** in the block settings and choose an icon.

### Does it work with numbered lists?

A numbered list keeps its numbers. Lists inside an icon list get its icons too.

### What happens to my lists if I remove the plugin?

They stay normal WordPress lists with bullets. The text and links are not affected.

### Can I add my own icons?

The block shows every icon in WordPress's icon library. Icons that a developer adds there with `wp_register_icon()` can be chosen too.

## Credits

* Social icons: from WordPress's Social Icons block, GPLv2 or later.
* Phone icon: "Call" from Material Icons by Google, Apache License 2.0.
* Font Awesome 4.7.0 by Dave Gandy, used only by the old widget: font SIL OFL 1.1, CSS MIT License.

## Screenshots

**A contact list, a check list with lines and feature cards on a page.**

![A contact list, a check list with lines and feature cards on a page.](.github/assets/screenshot-1.png)

**The six ready-made designs.**

![The six ready-made designs.](.github/assets/screenshot-2.png)

**Pick a different icon for each item, right from its toolbar.**

![Pick a different icon for each item, right from its toolbar.](.github/assets/screenshot-3.png)

**The layout, icon and color settings of a list.**

![The layout, icon and color settings of a list.](.github/assets/screenshot-4.png)

## Source code

The full source code of this plugin is public: see [Icon List on GitHub](https://github.com/designorbital/icon-list). The scripts and styles in the plugin's `build` folder are the minified version of it.

To build the plugin yourself:

1. Install [Node.js](https://nodejs.org/) 24.15 or later.
2. Download the source code from [GitHub](https://github.com/designorbital/icon-list).
3. In its folder, run `npm install`, then `npm run build`.

The built files are written to the `build` folder.

### Help us improve it

Are you a developer? We would love your help to make this plugin better for everyone.

* Found a bug or have an idea? [Open an issue on GitHub](https://github.com/designorbital/icon-list/issues).
* Want to fix or improve something? [Send a pull request](https://github.com/designorbital/icon-list/pulls). For a bigger change, please open an issue first, so we can talk about it.

We read every issue and pull request, and the changes we accept go into the next version.

## Changelog

### 1.0.1 - 2026-12-24

* New: Get started and Blocks screens under Settings → Icon List, and a clearer Dashboard. The page opens after you activate the plugin.
* New: After two weeks, a small notice asks administrators for a review. One click closes it for good.
* Improved: Icon List shows “(DesignOrbital)” after its name in the editor, so you can tell it from similar blocks of other plugins.
* Fixed: The preview of Icon List in the inserter shows its icons, not plain bullets.
* Improved: The readable source code is now [on GitHub](https://github.com/designorbital/icon-list), so the plugin is smaller.

### 1.0.0

* New: Icon List in the block editor, built on the WordPress List block.
* New: Six ready-made designs.
* New: Icons from WordPress's icon library, plus phone and social icons.
* New: Admin page under Settings → Icon List.
* Changed: The old widget loads its styles and Font Awesome only while the widget is in use.
* Fixed: Activating several plugins at once no longer stops at Icon List.
* Security: The old widget escapes its icon and text.
* Requires WordPress 7.1 and PHP 7.4.

### 0.6 - September 10, 2017

* Enhancement: Settings page improvements.
* Update: POT file updated.
* Update: Readme file updated.

## Upgrade Notice

### 1.0.1
A page to get started and a clearer Dashboard. Your lists and widgets stay as they are.

### 1.0.0
Icon List comes to the block editor. Your existing widgets keep working.

## License

GPL-3.0-or-later
