#!/bin/bash
# Bug sweep: request every page in kk/ru/en (anonymous visitor, and with a language cookie) and fail
# if the HTML contains any PHP notice/warning/error text. Also checks that the removed
# authentication URLs answer 404 and that no page links to them.
# Usage: tools/sweep_pages.sh [base_url]   (default http://localhost:8000)
# Behind a TLS proxy / in the Docker image (which redirects plain HTTP to HTTPS) run with SWEEP_HTTPS=1:
# the requests then carry "X-Forwarded-Proto: https", like Render's proxy adds.
B=${1:-http://localhost:8000}; T=$(mktemp -d); bad=0; total=0
XFP=(); [ -n "$SWEEP_HTTPS" ] && XFP=(-H "X-Forwarded-Proto: https")
PAGES="/ /about.php /journey.php /subjects.php /interests.php /projects.php /activities.php /plans.php /contact.php /nope.php"
check() { # state, cookie jar ("" = none)
  for l in en ru kk; do for u in $PAGES; do
    total=$((total+1))
    if [ -n "$2" ]; then out=$(curl -sL "${XFP[@]}" -b "$2" "$B$u?lang=$l"); else out=$(curl -sL "${XFP[@]}" "$B$u?lang=$l"); fi
    # PHP prints "<b>Warning</b>:  …" (html_errors) or "PHP Warning:  …"; plus our own 500 page text
    n=$(printf '%s' "$out" | grep -Ec "<b>(Warning|Notice|Deprecated|Fatal error|Parse error)</b>|PHP (Warning|Notice|Deprecated|Fatal error)|Something went wrong")
    if [ "$n" != 0 ]; then echo "FAIL $1 $l $u ($n lines)"; bad=1; fi
    if printf '%s' "$out" | grep -Eq 'href="(login|logout|private|gallery)\.php|auth-btn'; then echo "FAIL $1 $l $u links to removed auth"; bad=1; fi
  done; done; }
check anon ""
printf 'localhost\tFALSE\t/\tFALSE\t0\tlang\tru\n' > "$T/c1"; check cookie "$T/c1"
for u in /login.php /logout.php /private.php /gallery.php /private_store/ /private_store/photos.private.json; do
  total=$((total+1)); c=$(curl -s "${XFP[@]}" -o /dev/null -w '%{http_code}' "$B$u")
  [ "$c" = 404 ] || { echo "FAIL $u answered $c (expected 404)"; bad=1; }
done
rm -rf "$T"
echo "$total responses checked: $([ $bad = 0 ] && echo PASS || echo FAIL)"; exit $bad
