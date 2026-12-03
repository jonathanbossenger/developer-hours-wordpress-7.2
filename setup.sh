#!/usr/bin/env bash
# Set up the WordPress 7.2 Developer Hours demo sites in WordPress Studio.
#
#   ./setup.sh          all six demos
#   ./setup.sh 4 6      only demos 4 and 6
#
# Each demo gets a Studio site at ~/Studio/wp72-demo-N-<slug> on a custom domain,
# http://wp72-<slug>.wp.local, so nothing depends on the port Studio picks.
# Safe to run again: existing sites are kept, and only missing pieces are added.
#
# Needs: Studio CLI (`studio`), curl, python3, and port 80 free for Studio's domain
# proxy (stop any local Apache or nginx first). The script adds all missing
# /etc/hosts entries with one `sudo`, so Studio doesn't ask for a password per site.
#
# Env:
#   WP_VERSION   WordPress version for new sites (default: newest 7.2 build)
#   STUDIO_DIR   where sites live (default: ~/Studio)
set -euo pipefail

REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
STUDIO_DIR="${STUDIO_DIR:-$HOME/Studio}"

# N:slug:domain:title
DEMOS=(
	"1:style-states:wp72-style-states.wp.local:Style states"
	"2:text-shadow:wp72-text-shadow.wp.local:Text shadow"
	"3:svg-icons:wp72-svg-icons.wp.local:SVG icons"
	"4:abilities:wp72-abilities.wp.local:Abilities API"
	"5:interactivity:wp72-interactivity.wp.local:Interactivity API"
	"6:kses:wp72-kses.wp.local:wp_kses on the HTML API"
)

say() { printf '\n\033[1m== %s\033[0m\n' "$*"; }

latest_72() {
	curl -s "https://api.wordpress.org/core/version-check/1.7/?channel=beta" |
		python3 -c 'import json,sys; print(next(o["version"] for o in json.load(sys.stdin)["offers"] if o["version"].startswith("7.2")))'
}

# wp <args>: WP-CLI on the current site ($P), without Studio's status lines.
wp() { studio wp --path "$P" "$@" 2>/dev/null; }

site_status() { studio site status --path "$P" 2>/dev/null || true; }

# Step 1: create the site on its localhost port if it doesn't exist yet.
create_site() { # n slug domain title
	[ -f "$P/wp-config.php" ] && return
	: "${WP_VERSION:=$(latest_72)}"
	echo "Creating $P on WordPress $WP_VERSION"
	studio site create --path "$P" --name "WP 7.2 Demo $1: $4" --wp "$WP_VERSION" \
		--admin-password password --skip-browser
}

# Step 2: add every missing hosts entry in one go. Studio writes the same lines
# ("127.0.0.1 <domain> # Port <port>" and "::1 ...") inside its own block, and skips
# its own (GUI) password prompt when they are already there.
add_hosts_entries() { # domain=path ...
	local tmp
	tmp="$(mktemp)"
	python3 - "$tmp" "$@" <<'PY'
import json, os, re, sys
out, pairs = sys.argv[1], sys.argv[2:]
hosts = "/etc/hosts"
content = open(hosts).read()
sites = {s.get("path"): s.get("port") for s in json.load(open(os.path.expanduser("~/.studio/config.json"))).get("sites", [])}
m = re.search(r"(^|\n)# BEGIN WordPress Studio([\s\S]*?)\n# END WordPress Studio", content)
entries = [e for e in (m.group(2).split("\n") if m else []) if e]
added = []
for pair in pairs:
    domain, path = pair.split("=", 1)
    port = sites.get(path)
    if not port:
        continue
    want = [f"127.0.0.1 {domain} # Port {port}", f"::1 {domain} # Port {port}"]
    mine = [e for e in entries if re.match(rf"^\S+ {re.escape(domain)} ", e)]
    if mine != want:
        entries = [e for e in entries if e not in mine] + want
        added += want
block = "\n".join(["# BEGIN WordPress Studio", *entries, "# END WordPress Studio"])
new = content[: m.start()] + m.group(1) + block + content[m.end():] if m else content.rstrip("\n") + "\n\n" + block + "\n"
if added:
    open(out, "w").write(new)
    print("\n".join(added))
PY
	if [ -s "$tmp" ]; then
		echo "Writing these to /etc/hosts (sudo asks for your password once):"
		sudo tee /etc/hosts <"$tmp" >/dev/null
	fi
	rm -f "$tmp"
}

# Step 3: switch the site to its domain and make sure it is running.
ensure_site() { # n slug domain title
	local domain=$3 status
	status="$(site_status)"
	if [[ "$status" != *"http://$domain"* ]]; then
		echo "Setting domain $domain"
		studio site set --path "$P" --domain "$domain"
		status="$(site_status)"
	fi
	[[ "$status" == *Online* ]] || studio site start --path "$P"
	wp rewrite structure '/%postname%/' --quiet
}

# Symlink demo code into wp-content.
link() { # source (relative to repo) wp-content/<type>/<name>
	ln -sfn "$REPO/$1" "$P/wp-content/$2"
}

# Create a published page from a file, unless a page with that slug exists.
ensure_page() { # slug title file
	if [ -n "$(wp post list --post_type=page --name="$1" --field=ID)" ]; then
		echo "Page /$1/ exists"
	else
		wp post create --post_type=page --post_status=publish --post_name="$1" \
			--post_title="$2" --post_content="$(cat "$REPO/$3")" --porcelain >/dev/null
		echo "Created page /$1/"
	fi
}

setup_1() {
	ensure_site "$@"
	link demos/1-style-states plugins/wp72-demo-style-states
	wp plugin activate wp72-demo-style-states --quiet
	ensure_page style-states-demo "Style states demo" demos/1-style-states/page.html
	URL_PATH=/style-states-demo/
}

setup_2() {
	ensure_site "$@"
	link demos/2-text-shadow themes/ipsum-text-shadow
	wp theme activate ipsum-text-shadow --quiet
	ensure_page text-shadow-demo "Text shadow demo" demos/2-text-shadow/page.html
	URL_PATH=/text-shadow-demo/
}

setup_3() {
	ensure_site "$@"
	link demos/3-svg-icons/wp72-svg-icons plugins/wp72-svg-icons
	wp plugin activate wp72-svg-icons --quiet
	URL_PATH=/wp-admin/admin.php?page=wp72-pinned-notes
}

setup_4() {
	ensure_site "$@"
	link demos/4-abilities/wp72-abilities-demo plugins/wp72-abilities-demo
	wp plugin activate wp72-abilities-demo --quiet
	wp user get reader --field=ID >/dev/null ||
		wp user create reader reader@example.com --role=subscriber --user_pass=password --quiet
	ensure_page abilities-demo "Abilities API demo" demos/4-abilities/page.html
	URL_PATH=/abilities-demo/
}

setup_5() {
	ensure_site "$@"
	[ "$(wp config get SCRIPT_DEBUG)" = 1 ] || studio site set --path "$P" --script-debug
	link demos/5-interactivity/wp72-interactivity-demo plugins/wp72-interactivity-demo
	wp plugin activate wp72-interactivity-demo --quiet
	# Ten sample posts for the Query Loop (3 per page), newest first.
	local titles=("Router regions" "Derived state" "Server directive processing" "Script modules"
		"Context vs state" "Client-side navigation" "Prefetching" "Watchers and init"
		"Event directives" "Trusted HTML")
	local i=0 t
	for t in "${titles[@]}"; do
		i=$((i + 1))
		if [ -z "$(wp post list --post_type=post --title="$t" --field=ID)" ]; then
			wp post create --post_status=publish --post_title="$t" \
				--post_date="$(python3 -c "import datetime as d; print((d.datetime.now() - d.timedelta(hours=$i)).strftime('%Y-%m-%d %H:%M:%S'))")" \
				--post_content="<!-- wp:paragraph --><p>Sample post about $t.</p><!-- /wp:paragraph -->" --quiet
		fi
	done
	wp post delete 1 --force --quiet 2>/dev/null || true # Hello world!
	ensure_page interactivity-demo "Interactivity API demo" demos/5-interactivity/page.html
	URL_PATH=/interactivity-demo/
}

setup_6() {
	ensure_site "$@"
	link demos/6-kses/wp72-kses-demo plugins/wp72-kses-demo
	wp plugin activate wp72-kses-demo --quiet
	ensure_page kses-demo "wp_kses() demo" demos/6-kses/page.html
	URL_PATH=/kses-demo/
}

command -v studio >/dev/null || { echo "Studio CLI (studio) not found" >&2; exit 1; }

[ $# -eq 0 ] && set -- 1 2 3 4 5 6
WANT=" $* "

say "Sites"
HOSTS=()
for demo in "${DEMOS[@]}"; do
	IFS=: read -r n slug domain title <<<"$demo"
	[[ "$WANT" == *" $n "* ]] || continue
	P="$STUDIO_DIR/wp72-demo-$n-$slug"
	create_site "$n" "$slug" "$domain" "$title"
	HOSTS+=("$domain=$P")
done

say "Hosts file"
add_hosts_entries "${HOSTS[@]}"

SUMMARY=()
for demo in "${DEMOS[@]}"; do
	IFS=: read -r n slug domain title <<<"$demo"
	[[ "$WANT" == *" $n "* ]] || continue
	say "Demo $n: $title"
	P="$STUDIO_DIR/wp72-demo-$n-$slug"
	URL_PATH=/
	"setup_$n" "$n" "$slug" "$domain" "$title"
	SUMMARY+=("Demo $n  http://$domain$URL_PATH")
done

say "Done (log in with admin / password)"
printf '%s\n' "${SUMMARY[@]}"
