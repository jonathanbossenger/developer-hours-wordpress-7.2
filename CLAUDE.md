# WordPress 7.2 Developer Hours demos

Building the demos from the shortlist gist (https://gist.github.com/jonathanbossenger/5937bbf49907bd09e2508fbd4f009084, readable with `gh gist view 5937bbf49907bd09e2508fbd4f009084`) for the WordPress 7.2 Developer Hours session.

Progress is tracked in `CHECKLIST.md`. Random content redirects was dropped on 2026-12-02 and the gist renumbered, so there are six demos. Build one demo at a time and only start the next once the user confirms the current one works and it is marked **Confirmed working**.

## Resuming in a new session

1. Read `CHECKLIST.md` to see where things stand. The first demo without **Confirmed working** ticked is the current one.
2. If its build steps are ticked but testing isn't, it is waiting on the user to test it. Repeat the test steps (below the checklist item, or from the demo's code) and wait for their answer. Don't start the next demo.
3. Studio sites may be stopped after a reboot. Start one with `studio site start --path ~/Studio/wp72-demo-N-<slug>` and check its URL with `studio site list`.
4. Before creating a new site, check the current 7.2 build: `curl -s "https://api.wordpress.org/core/version-check/1.7/?channel=beta"`. Always use the latest 7.2 build for new sites (no need to ask). Demos 1–2 are on RC3; later demos use whatever is newest when they are created.

## How each demo has been built

- Read the demo's dev note (linked in the gist), then confirm the real API in the installed 7.2 source (`wp-includes/js/dist/*.js`, `wp-includes/**/*.php`). The dev notes leave out signatures and details. For example, pseudo states only exist on Button and Navigation Link.
- Keep the demo small and easy to show on stage. Plugins use `@wordpress/scripts` (`npm run build`) when JSX is involved; otherwise plain PHP.
- Create a demo page with sample content on the site, so the user has something to open straight away.
- Check the front-end output with `curl` before handing over. Then give the user short numbered test steps and update `CHECKLIST.md` (tick build steps, add the site URL, page ID and any notes).

## Studio demo sites

- Each demo gets its own Studio site at `~/Studio/wp72-demo-N-<slug>`, pinned to the latest 7.2 build at creation time (e.g. `--wp 7.2-RC4`).
- For every demo, set the admin login to `admin` / `password`. Pass it when creating the site:

  ```
  studio site create --path ~/Studio/wp72-demo-N-<slug> --name "WP 7.2 Demo N: <title>" --wp <latest 7.2 build> --admin-password password --skip-browser
  ```

  These are local-only demo sites, so the weak password is intentional.
- Demo code lives in `demos/N-<slug>/` and is symlinked into the site's `wp-content/plugins` (or `themes`).
