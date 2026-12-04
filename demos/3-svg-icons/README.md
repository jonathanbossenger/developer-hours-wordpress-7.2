# Demo 3: SVG icons replacing Dashicons in the admin

WordPress 7.2 adds an icon library of SVG icons. Admin menus and admin bar nodes can now use a namespaced icon name such as `core-admin/pin` instead of a Dashicon.

- Site: http://wp72-svg-icons.wp.local (log in with `admin` / `password`)
- Demo screen: http://wp72-svg-icons.wp.local/wp-admin/admin.php?page=wp72-pinned-notes
- Code: `wp72-svg-icons/wp72-svg-icons.php`

## Before you go on stage

1. Run `./setup.sh 3` from the repo root (starts the site if it's stopped).
2. Log in and open the **Pinned notes** screen.
3. Open `wp72-svg-icons/wp72-svg-icons.php` in your editor.

## On stage

1. **Admin menu:** point at **Pinned notes** in the left menu, just under Dashboard. Its pin icon is an inline SVG, the same pin the Posts menu uses (`core-admin/pin` replaces `dashicons-admin-post`).
2. **Admin bar:** point at the **Pinned notes** node in the top bar, with the same SVG pin.
3. **The screen itself** shows five icons rendered with `wp_get_icon()`: `pin`, `cart`, `receipt`, `home` and `search` from the `core-admin` collection. Hover one to see its name.
4. Optional: right-click an icon > **Inspect** to show it's an `<svg>`, not a font glyph.
5. **Code:**
   - `add_menu_page()` gets `'core-admin/pin'` as its icon, with a `function_exists( 'wp_is_valid_icon_name' )` check that falls back to `dashicons-admin-post` on older versions.
   - `$wp_admin_bar->add_node()` gets the new `icon` argument. The title still has an empty Dashicon span for older versions, and 7.2 hides it when an SVG icon is present.
   - `wp_get_icon( $name )` returns the SVG markup.

## Things to mention

- Icon names are `collection/name`. Admin icons come from the `core-admin` collection (117 icons). The manifest in `wp-includes/assets/icon-library-manifest.php` maps each old Dashicon to its replacement.
- An unregistered name renders nothing, and raises `_doing_it_wrong()` when `WP_DEBUG` is on.
- Register your own icons with `wp_register_icon_collection()` and `wp_register_icon()` (`label`, plus `content` or `file_path`).

## Reset

Nothing to reset: the demo doesn't change anything on the site.
