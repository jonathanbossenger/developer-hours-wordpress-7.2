# WordPress 7.2 Developer Hours: demo build checklist

Source: [demo shortlist gist](https://gist.github.com/jonathanbossenger/5937bbf49907bd09e2508fbd4f009084)

Rules:
- Each demo gets its own Studio site, pinned to WordPress `7.2-RC3`, under `~/Studio/wp72-demo-N-*`.
- From demo 2 onward, the admin login is `admin` / `password` (see `CLAUDE.md`).
- Demo code lives in `demos/N-*/` in this folder and is symlinked into the site's `wp-content/plugins` (or `themes`).
- We only start the next demo after the current one is marked **Confirmed working**.

Legend: `[x]` done · `[ ]` to do

---

## 1. Custom control that follows hover/focus states
Site: `wp72-demo-1-style-states` (http://localhost:8883, page ID 4 "Style states demo") · Code: `demos/1-style-states/`
- [x] Studio site created
- [x] Plugin built (`getSelectedBlockStyleState()`, `getStyleForState()` / `setStyleForState()`, `InspectorControls group="style-state"`)
- [ ] Tested: switch a block to hover, control follows the state
- Notes: pseudo states only exist on `core/button` and `core/navigation-link` in 7.2, so the control targets Buttons. State shape is `{ viewport, pseudo }`, e.g. `{ viewport: 'default', pseudo: ':hover' }`. Rebuild with `npm run build` in the demo folder.
- [ ] **Confirmed working**

## 2. Text shadow presets in `theme.json` (Ipsum)
Site: `wp72-demo-2-text-shadow` · Code: `demos/2-text-shadow/`
- [ ] Studio site created
- [ ] Ipsum child theme with `settings.typography.textShadowPresets`
- [ ] `styles.blocks` turns on a newly enabled design tool
- [ ] Tested: presets show under **Typography > Text shadow presets**
- [ ] **Confirmed working**

## 3. Random content redirects
Site: `wp72-demo-3-random` · Code: `demos/3-random/`
- [ ] Studio site created (pretty permalinks on, sample content in a `news` category)
- [ ] `/random/` and `/random/category/news/` work
- [ ] CPT registered with `'randomable' => true`
- [ ] `pre_get_posts` + `wp_is_random_content_query()` limits random requests
- [ ] Optional `wp_enable_random_content_redirect` toggle
- [ ] **Confirmed working**

## 4. SVG icons replacing Dashicons in the admin
Site: `wp72-demo-4-svg-icons` · Code: `demos/4-svg-icons/`
- [ ] Studio site created
- [ ] `add_menu_page()` with `'core-admin/pin'`
- [ ] Admin bar node with the `icon` argument
- [ ] **Confirmed working**

## 5. Abilities API: `required_capabilities` and input validation
Site: `wp72-demo-5-abilities` · Code: `demos/5-abilities/`
- [ ] Studio site created
- [ ] Ability registered with `required_capabilities`, no `permission_callback`
- [ ] REST call with bad input → `ability_invalid_input` / HTTP 400
- [ ] `number` input arrives as a float
- [ ] **Confirmed working**

## 6. Interactivity API: `state.navigating` and `data-wp-html`
Site: `wp72-demo-6-interactivity` · Code: `demos/6-interactivity/`
- [ ] Studio site created
- [ ] Loading bar driven by `state.navigating`
- [ ] Trusted HTML via `data-wp-html` (`asDangerousHTML()` / `wp_interactivity_as_dangerous_html()`)
- [ ] **Confirmed working**

## 7. `wp_kses()` rebuilt on the HTML API
Site: `wp72-demo-7-kses` · Code: `demos/7-kses/`
- [ ] Studio site created
- [ ] Malformed markup with `<script>` through `wp_kses_post()`, normalized output shown
- [ ] Legacy output via `wp_kses_force_legacy_parser`
- [ ] **Confirmed working**
