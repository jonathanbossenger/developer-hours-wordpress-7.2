# WordPress 7.2 Developer Hours demos

Six small demos of new developer features in WordPress 7.2. Each demo runs on its own local site in [WordPress Studio](https://developer.wordpress.com/studio/).

| # | Demo | Code | Site domain | Open |
|---|------|------|-------------|------|
| 1 | Custom control that follows hover/focus states | `demos/1-style-states/` | `wp72-style-states.wp.local` | `/style-states-demo/` |
| 2 | Text shadow presets in `theme.json` | `demos/2-text-shadow/` | `wp72-text-shadow.wp.local` | `/text-shadow-demo/` |
| 3 | SVG icons replacing Dashicons in the admin | `demos/3-svg-icons/` | `wp72-svg-icons.wp.local` | `/wp-admin/admin.php?page=wp72-pinned-notes` |
| 4 | Abilities API: `required_capabilities` and input validation | `demos/4-abilities/` | `wp72-abilities.wp.local` | `/abilities-demo/` and `demo.sh` |
| 5 | Interactivity API: `state.navigating` and `data-wp-html` | `demos/5-interactivity/` | `wp72-interactivity.wp.local` | `/interactivity-demo/` |
| 6 | `wp_kses()` rebuilt on the HTML API | `demos/6-kses/` | `wp72-kses.wp.local` | `/kses-demo/` |

The domains are only a suggestion. Any domain works, but use one instead of the `localhost:<port>` address Studio gives you, so the links stay the same on every computer.

## Requirements

- WordPress Studio (the desktop app, or the `studio` CLI that comes with it).
- WordPress 7.2 (RC4 or later). Ipsum, the theme the demos use, is 7.2's default theme.
- Port 80 free on your computer, so custom domains work. Stop any local Apache or nginx first.
- Optional: Node.js, only to rebuild Demo 1 after you change its code. The built files are included.

## Quick setup (macOS and Linux)

`setup.sh` does everything in the manual steps below, for all six demos or for the ones you name:

```sh
./setup.sh        # all demos
./setup.sh 4 6    # only demos 4 and 6
```

Sites go in `~/Studio/wp72-demo-N-<slug>`, and the admin login is `admin` / `password`. `sudo` asks for your password once, to add the domains to `/etc/hosts`. You can run the script again at any time: it keeps existing sites and only adds what's missing.

## Manual setup

### 1. Create a site for each demo

In the Studio app, choose **Add site**. Give it a name, and under the advanced settings choose a WordPress 7.2 version and set a custom domain (for example `wp72-kses.wp.local`). Studio adds the domain to your hosts file and asks for your password when it does.

Or with the CLI:

```sh
studio site create --path ~/Studio/wp72-demo-6-kses --name "WP 7.2 Demo 6" \
  --wp 7.2-RC4 --domain wp72-kses.wp.local --admin-password password
```

Then in **Settings > Permalinks**, choose **Post name**.

### 2. Add the demo code

Copy (or symlink) the demo's folder into the site's `wp-content` folder, then activate it in the admin:

| # | Copy | To | Then |
|---|------|----|------|
| 1 | `demos/1-style-states/` | `wp-content/plugins/wp72-demo-style-states/` | Activate **WP 7.2 Demo 1 – Style state-aware control** |
| 2 | `demos/2-text-shadow/` | `wp-content/themes/ipsum-text-shadow/` | Activate the **Ipsum Text Shadow Demo** theme |
| 3 | `demos/3-svg-icons/wp72-svg-icons/` | `wp-content/plugins/wp72-svg-icons/` | Activate **WP 7.2 Demo 3: SVG admin icons** |
| 4 | `demos/4-abilities/wp72-abilities-demo/` | `wp-content/plugins/wp72-abilities-demo/` | Activate the plugin |
| 5 | `demos/5-interactivity/wp72-interactivity-demo/` | `wp-content/plugins/wp72-interactivity-demo/` | Activate the plugin |
| 6 | `demos/6-kses/wp72-kses-demo/` | `wp-content/plugins/wp72-kses-demo/` | Activate the plugin |

### 3. Create the demo page

For every demo except 3, create a page with the slug from the table at the top (for example `kses-demo`). Switch the editor to **Code editor** (⋮ menu > Code editor), paste in the contents of the demo's `page.html`, and publish.

### 4. Extra steps for some demos

**Demo 4 (Abilities API):**
- Add a user `reader` with the **Subscriber** role and the password `password`.
- Run `demos/4-abilities/demo.sh` to call the ability over REST, step by step. It creates fresh application passwords each time. If your site isn't at the default domain or path, set them with `SITE=http://your-domain.wp.local SITE_PATH=~/Studio/your-site ./demo.sh`.

**Demo 5 (Interactivity API):**
- Turn on `SCRIPT_DEBUG` (Studio: site settings, or `studio site set --path <site> --script-debug`).
- Add 10 published posts. The page's Query Loop shows 3 per page with enhanced pagination, so you need a few pages of posts to see the loading bar.

**Demo 1 (Style states):** to change the control, edit `src/index.js` and run `npm install && npm run build` in `demos/1-style-states/`.

## Trying the demos

1. **Style states:** edit the "Style states demo" page and select the button. Switch the block to its **Hover** state in the block inspector, and the demo's letter-spacing control follows the state. Pseudo states only exist on Button and Navigation Link in 7.2.
2. **Text shadow:** open the page to see the Soft, Glow and Retro presets. In the editor, they're under **Typography > Text shadow** for Paragraph and Heading blocks.
3. **SVG icons:** the **Pinned notes** admin menu item and its admin bar node use the new `core-admin/pin` SVG icon instead of a Dashicon.
4. **Abilities:** run `demo.sh`. An admin can run the ability, a subscriber gets a 403, bad input gets a 400, and `number` input arrives as a float.
5. **Interactivity:** page through the posts and watch the blue bar driven by `state.navigating`. Use the buttons in the tip box to try `data-wp-html` with trusted and plain strings.
6. **`wp_kses()`:** the page compares the new HTML API parser with the legacy one for four pieces of malformed markup. To switch the whole site back to the legacy parser, uncomment the `add_filter( 'wp_kses_force_legacy_parser', '__return_true', 20 )` line in the plugin.

## Troubleshooting

- **The domain doesn't load, or the site won't start with `EADDRINUSE :80`:** something else is using port 80. Stop it (for example `sudo systemctl stop apache2`) and start the site again.
- **Studio seems stuck on "Setting domain" on Linux:** Studio is waiting for a password dialog that may be hidden. Add the hosts entries yourself (Studio's format is `127.0.0.1 <domain> # Port <port>` and `::1 <domain> # Port <port>`, inside its `# BEGIN WordPress Studio` block), or use `setup.sh`, which does this for you.
- **A site is stopped after a reboot:** start it in the Studio app, or with `studio site start --path ~/Studio/<site>`.
