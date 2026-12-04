# Demo 4: Abilities API, `required_capabilities` and input validation

WordPress 7.2 lets an ability list `required_capabilities` instead of writing a `permission_callback`, and prepares input (normalize, validate, sanitize) before the ability runs. A `number` input now always reaches your callback as a float.

- Site: http://wp72-abilities.wp.local (log in with `admin` / `password`; subscriber `reader` / `password`)
- Info page: http://wp72-abilities.wp.local/abilities-demo/
- Code: `wp72-abilities-demo/wp72-abilities-demo.php` (the ability), `demo.sh` (the stage script)

## Before you go on stage

1. Run `./setup.sh 4` from the repo root (starts the site if it's stopped).
2. Open a terminal in `demos/4-abilities/` with a large font.
3. Open `wp72-abilities-demo/wp72-abilities-demo.php` in your editor.

## On stage

1. **Code:** show the `wp72-demo/order-total` ability. It has `'required_capabilities' => array( 'edit_posts' )` and no `permission_callback`. Its input schema takes a `price` (`number`, minimum 0) and a `quantity` (`integer`, minimum 1), with `additionalProperties: false`.
2. Run `./demo.sh`. It pauses before each step: press Enter to run it.
   1. **Discovery:** `required_capabilities` shows up in the ability's REST response.
   2. **Good input as admin:** HTTP 200, total `30`. `price_type` is `double`, even though we sent `10`.
   3. **Same call as the subscriber `reader`:** HTTP 403, `rest_ability_cannot_execute`. Blocked by `required_capabilities` alone.
   4. **Bad input** (negative price, quantity `"three"`): HTTP 400, `ability_invalid_input`.
   5. **Unknown property** (`discount`): HTTP 400, rejected by `additionalProperties: false`.
   6. **Direct PHP call:** `wp_get_ability( 'wp72-demo/order-total' )->execute( array( 'price' => 10, … ) )` also gives `float(10)`.
3. **Back to the code:** the comment in `execute_callback` explains the gotcha. Don't check a `number` with `is_int()` or `=== 10`.

## Things to mention

- Registration fails unless the ability has a `permission_callback` or a non-empty `required_capabilities`. Every listed capability must pass.
- The run endpoint is `/wp-json/wp-abilities/v1/abilities/{name}/run`. Its method depends on the annotations: readonly uses GET with `?input[...]`, destructive and idempotent uses DELETE, anything else uses POST with `{"input": …}`.
- Filter the list to what the current user can run with `?has_required_capabilities=true`.
- Categories register on `wp_abilities_api_categories_init`, abilities on `wp_abilities_api_init`.

## Options

- Run it without pauses: `./demo.sh < /dev/null`.
- Different site: `SITE=http://your-domain.wp.local SITE_PATH=~/Studio/your-site ./demo.sh`.

## Reset

Nothing to reset. Each run creates new application passwords named `demo-<timestamp>`. Remove old ones under **Users > Profile > Application Passwords** if you like.
