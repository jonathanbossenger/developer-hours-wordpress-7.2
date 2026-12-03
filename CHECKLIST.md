# WordPress 7.2 Developer Hours: demo build checklist

Source: [demo shortlist gist](https://gist.github.com/jonathanbossenger/5937bbf49907bd09e2508fbd4f009084)

Rules:
- Each demo gets its own Studio site, pinned to the latest WordPress 7.2 build when created (Demos 1–2: RC3, Demo 3 on: RC4 or newer), under `~/Studio/wp72-demo-N-*`.
- Every demo site's admin login is `admin` / `password` (see `CLAUDE.md`).
- Demo code lives in `demos/N-*/` in this folder and is symlinked into the site's `wp-content/plugins` (or `themes`).
- We only start the next demo after the current one is marked **Confirmed working**.

Legend: `[x]` done · `[ ]` to do

**Status (2026-12-03):** Demos 1, 2 and 3 confirmed. All Studio demo sites had disappeared from `~/Studio` (the URLs listed for Demos 1–3 no longer exist; recreate them before the session); Demo 4 was recreated on 7.2-RC4 at http://localhost:8882 and `demo.sh` passes all six steps, waiting for the user to test. Demo 4 testing deferred again by the user. Demo 5 site recreated at http://localhost:8883 and checked with curl, waiting for the user to test http://localhost:8883/interactivity-demo/. Demo 6 (`wp_kses()`) not started.

---

## 1. Custom control that follows hover/focus states
Site: `wp72-demo-1-style-states` (http://localhost:8883, page ID 4 "Style states demo") · Code: `demos/1-style-states/`
- [x] Studio site created
- [x] Plugin built (`getSelectedBlockStyleState()`, `getStyleForState()` / `setStyleForState()`, `InspectorControls group="style-state"`)
- [x] Tested: switch a block to hover, control follows the state
- Notes: pseudo states only exist on `core/button` and `core/navigation-link` in 7.2, so the control targets Buttons. State shape is `{ viewport, pseudo }`, e.g. `{ viewport: 'default', pseudo: ':hover' }`. Rebuild with `npm run build` in the demo folder.
- [x] **Confirmed working**

## 2. Text shadow presets in `theme.json` (Ipsum)
Site: `wp72-demo-2-text-shadow` (http://localhost:8884, page ID 5 "Text shadow demo") · Code: `demos/2-text-shadow/` (child theme `ipsum-text-shadow`)
- [x] Studio site created
- [x] Ipsum child theme with `settings.typography.textShadowPresets` (Soft, Glow, Retro)
- [x] `styles.blocks` turns on a newly enabled design tool (Heading gets the Soft text shadow; a "Callout" Paragraph style variation uses Paragraph's new shadow + background support)
- [x] Tested: presets show under **Typography > Text shadow presets**
- Notes: preset value key is `textShadow`; CSS var `--wp--preset--text-shadow--{slug}`, class `.has-{slug}-text-shadow`; reference in styles as `var:preset|text-shadow|{slug}`. Core's Light/Strong presets still show unless `defaultTextShadowPresets: false`. In 7.2, only Paragraph and Heading support text shadow.
- [x] **Confirmed working**

## 3. SVG icons replacing Dashicons in the admin
Site: `wp72-demo-3-svg-icons` (http://localhost:8885, WP 7.2-RC4, admin page `wp-admin/admin.php?page=wp72-pinned-notes` "Pinned notes") · Code: `demos/3-svg-icons/` (plugin `wp72-svg-icons`)
- [x] Studio site created
- [x] `add_menu_page()` with `'core-admin/pin'` (falls back to `dashicons-admin-post` when `wp_is_valid_icon_name()` doesn't exist)
- [x] Admin bar node with the `icon` argument (title keeps an empty Dashicon span for older versions; 7.2 hides it)
- [x] Tested by user
- Notes: icon names are `collection/name`; admin icons come from the `core-admin` collection (117 entries in `wp-includes/assets/icon-library-manifest.php`, with a `dashicons` key mapping old Dashicons to each). `core-admin/pin` is the replacement for `dashicons-admin-post`, so the Posts menu shows the same pin. Unregistered names render nothing and raise `_doing_it_wrong()` with `WP_DEBUG`. Custom icons: `wp_register_icon_collection()` + `wp_register_icon()` (`label` and `content` or `file_path`). `wp_get_icon( $name )` returns the SVG markup.
- [x] **Confirmed working**

## 4. Abilities API: `required_capabilities` and input validation
Site: `wp72-demo-4-abilities` (http://localhost:8882, WP 7.2-RC4, recreated 2026-12-03 after the Studio sites went missing, page ID 5 "Abilities API demo" at `/abilities-demo/`) · Code: `demos/4-abilities/` (plugin `wp72-abilities-demo`, stage script `demo.sh`)
- [x] Studio site created (users: `admin`, subscriber `reader` / `password`; `demo.sh` creates fresh application passwords each run)
- [x] Ability `wp72-demo/order-total` registered with `required_capabilities => [ 'edit_posts' ]`, no `permission_callback`
- [x] REST call with bad input → `ability_invalid_input` / HTTP 400 (subscriber → `rest_ability_cannot_execute` / 403)
- [x] `number` input arrives as a float (REST and direct `execute()` with integer 10 → `float(10)`)
- [ ] Tested by user (deferred by the user on 2026-12-02 and again on 2026-12-03; run `demo.sh`)
- Notes: run endpoint is `/wp-abilities/v1/abilities/{name}/run`; method depends on annotations (readonly → GET with `?input[...]`, destructive+idempotent → DELETE, otherwise POST with `{"input": …}`). Registration fails unless there is a `permission_callback` or a non-empty `required_capabilities`. Input is prepared by `WP_Ability::prepare_input()`: normalize → validate → sanitize. Categories register on `wp_abilities_api_categories_init`, abilities on `wp_abilities_api_init`. Discovery: `?has_required_capabilities=true`.
- [ ] **Confirmed working**

## 5. Interactivity API: `state.navigating` and `data-wp-html`
Site: `wp72-demo-5-interactivity` (http://localhost:8883, WP 7.2-RC4, recreated 2026-12-03, page ID 15 "Interactivity API demo" at `/interactivity-demo/`, `SCRIPT_DEBUG` on) · Code: `demos/5-interactivity/` (plugin `wp72-interactivity-demo`, plain PHP + `view.js` module, no build)
- [x] Studio site created (10 sample posts, Query Loop with `enhancedPagination`, 3 per page)
- [x] Loading bar driven by `state.navigating` (blue bar from `wp_body_open`, derived `state.isLoading` reads `store( 'core/router' ).state.navigating`; paginated requests are slowed by 0.8 s so it shows)
- [x] Trusted HTML via `data-wp-html`: server tip from `wp_interactivity_as_dangerous_html()` in `[wp72_tip]`, "Show a client tip" button uses `asDangerousHTML()`, "Try a plain string" empties the box with a console warning
- [ ] Tested by user
- Notes: server prints `{"wpServerHtml":true}` in state instead of the HTML. Shortcode output needs `wp_interactivity_process_directives()` to be processed server side. Core's router also shows its own black loading bar after 400 ms (`loadingAnimation`), which is a handy contrast: `state.navigating` has no delay.
- [ ] **Confirmed working**

## 6. `wp_kses()` rebuilt on the HTML API
Site: `wp72-demo-6-kses` · Code: `demos/6-kses/`
- [ ] Studio site created
- [ ] Malformed markup with `<script>` through `wp_kses_post()`, normalized output shown
- [ ] Legacy output via `wp_kses_force_legacy_parser`
- [ ] **Confirmed working**
