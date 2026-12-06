#!/bin/bash
# Bug sweep: request every page in kk/ru/en in three states (anonymous, with a session cookie,
# logged in) and fail if the HTML contains any PHP notice/warning/error text.
# Usage: tools/sweep_pages.sh [base_url]   (default http://localhost:8000)
# Needs the local test account password in .local/dev-login.txt ("LOCAL PASSWORD: ...").
B=${1:-http://localhost:8000}; T=$(mktemp -d); bad=0; total=0
PAGES="/ /about.php /journey.php /subjects.php /interests.php /projects.php /activities.php /plans.php /contact.php /login.php /nope.php"
check() { # state, cookie jar ("" = none), extra pages
  for l in en ru kk; do for u in $PAGES $3; do
    total=$((total+1))
    if [ -n "$2" ]; then out=$(curl -s -b "$2" "$B$u?lang=$l"); else out=$(curl -s "$B$u?lang=$l"); fi
    # PHP prints "<b>Warning</b>:  …" (html_errors) or "PHP Warning:  …"; plus our own 500 page text
    n=$(printf '%s' "$out" | grep -Ec "<b>(Warning|Notice|Deprecated|Fatal error|Parse error)</b>|PHP (Warning|Notice|Deprecated|Fatal error)|Something went wrong")
    if [ "$n" != 0 ]; then echo "FAIL $1 $l $u ($n lines)"; bad=1; fi
  done; done; }
check anon ""
curl -s -c "$T/c1" -o /dev/null "$B/contact.php"; check cookie "$T/c1"
tok=$(curl -s -c "$T/c2" "$B/login.php" | grep -o 'name="csrf" value="[^"]*"' | sed 's/.*value="//;s/"//')
pw=$(sed -n 's/^LOCAL PASSWORD: //p' "$(dirname "$0")/../.local/dev-login.txt" 2>/dev/null)
code=$(curl -s -b "$T/c2" -c "$T/c2" -o /dev/null -w '%{http_code}' --data-urlencode "csrf=$tok" \
  --data-urlencode "username=owner" --data-urlencode "password=$pw" "$B/login.php")
[ "$code" = 303 ] && check logged "$T/c2" /private.php || { echo "FAIL login ($code)"; bad=1; }
rm -rf "$T"
echo "$total responses checked: $([ $bad = 0 ] && echo PASS || echo FAIL)"; exit $bad
