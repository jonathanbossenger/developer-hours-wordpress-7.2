# WordPress 7.2 Developer Hours demos

Progress is tracked in `CHECKLIST.md`. Build one demo at a time and only start the next once the current one is marked **Confirmed working**.

## Studio demo sites

- Each demo gets its own Studio site at `~/Studio/wp72-demo-N-<slug>`, pinned to the current 7.2 build (`--wp 7.2-RC3`).
- For every demo, set the admin login to `admin` / `password`. Pass it when creating the site:

  ```
  studio site create --path ~/Studio/wp72-demo-N-<slug> --name "WP 7.2 Demo N: <title>" --wp 7.2-RC3 --admin-password password --skip-browser
  ```

  These are local-only demo sites, so the weak password is intentional.
- Demo code lives in `demos/N-<slug>/` and is symlinked into the site's `wp-content/plugins` (or `themes`).
