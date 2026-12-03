#!/usr/bin/env bash
# WP 7.2 Demo 4: Abilities API over REST.
# Creates a fresh application password for each demo user on the local Studio site:
#   admin  (administrator, has edit_posts)
#   reader (subscriber, no edit_posts)
set -u
SITE="${SITE:-http://wp72-abilities.wp.local}" # domain set by ../../setup.sh
SITE_PATH="${SITE_PATH:-$HOME/Studio/wp72-demo-4-abilities}"
app_password() {
	(cd "$SITE_PATH" && studio wp user application-password create "$1" "demo-$(date +%s)" --porcelain 2>/dev/null | tail -1)
}
ADMIN="admin:$(app_password admin)"
READER="reader:$(app_password reader)"
RUN="$SITE/wp-json/wp-abilities/v1/abilities/wp72-demo/order-total/run"

call() { # user, json body
	curl -s -u "$1" -H 'Content-Type: application/json' -d "$2" -w '\nHTTP %{http_code}\n' "$RUN"
	echo
}

step() { echo; echo "=== $1"; [ -t 0 ] && read -rp "(enter to run) " _; }

step "1. Discovery: required_capabilities shows up in the ability's REST response"
curl -s -u "$ADMIN" "$SITE/wp-json/wp-abilities/v1/abilities/wp72-demo/order-total" | python3 -m json.tool | grep -A3 required_capabilities

step "2. Good input as admin"
call "$ADMIN" '{"input":{"price":10,"quantity":3}}'

step "3. Same call as a subscriber: blocked by required_capabilities (no permission_callback)"
call "$READER" '{"input":{"price":10,"quantity":3}}'

step "4. Bad input: negative price, quantity as a word"
call "$ADMIN" '{"input":{"price":-5,"quantity":"three"}}'

step "5. Unknown property (additionalProperties: false)"
call "$ADMIN" '{"input":{"price":10,"quantity":3,"discount":50}}'

step "6. number arrives as a float in PHP too (7.2 change)"
echo 'wp_get_ability( "wp72-demo/order-total" )->execute( array( "price" => 10, "quantity" => 3 ) )'
(cd "$SITE_PATH" && studio wp eval 'var_dump( wp_get_ability( "wp72-demo/order-total" )->execute( array( "price" => 10, "quantity" => 3 ) ) );' --user=admin 2>&1 | grep -v -i "studio\|daemon\|loading")
