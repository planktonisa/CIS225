# Lilac City Tool Library WordPress site

This folder contains a custom WordPress theme and plugin for the assignment:

- `lilac-tool-library-theme/` provides the responsive lilac, yellow, and charcoal design, fixed-to-top navigation, logo, and accessible page templates.
- `lilac-tool-library-plugin/` creates the editable tool and event content types, sample content, signup forms, and community board.

## Install

1. Make a backup of the target WordPress site and confirm the exact subdomain with the hosting dashboard. The assignment's example suggests `tools.planktonisa.com`; it is not the same address as `www.planktonisa.com`.
2. In the WordPress dashboard for that subdomain, open **Appearance → Themes → Add New → Upload Theme**. Zip the `lilac-tool-library-theme` folder, upload it, and activate it.
3. Zip the `lilac-tool-library-plugin` folder. Open **Plugins → Add New Plugin → Upload Plugin**, upload the zip, and activate **Lilac City Tool Library**.
4. Visit the site's front page and verify the navigation and all six pages. The plugin activation creates the pages, menu, six sample tools, and three sample events. It uses existing pages with matching slugs instead of replacing their content.
5. Before sharing the URL, replace sample event dates, confirm the library's real event schedule and contact process, and test that form mail reaches the site administrator.

The sample December 2026 workshop dates and catalog entries are starter content and should be confirmed with the client. Forms send requests to the WordPress site's configured administration email; they do not take payment. Community board posts are public immediately and can be removed in **Community Board Posts** in the dashboard.

## Client editing

- Add or update tools under **Tools**. Enter the description in the editor, choose a **Tool Category**, set condition and loan length in **Tool details**, and set a **Featured image**. Check **Feature this as the Tool of the Month** to spotlight it on Home. The plugin includes local illustration fallbacks for its starter tools.
- Add or update workshops under **Events**. Use **Event details** for the date and time, and the editor for the description.
- Edit page wording under **Pages**. The shortcodes on those pages render the live catalog, events, and forms; leave those shortcode blocks in place.
- Set a logo in **Appearance → Customize → Site Identity** if the client supplies an official logo. The theme includes a simple tool-library mark until then.

The live site is not changed by working with these files. Install them only after confirming the intended WordPress subdomain and backing up its current content.
