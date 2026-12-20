#!/usr/bin/env bash
# Ticks or unticks the "CI is green" checkbox in the description of a pull request.
# Usage: ci-checkbox.sh <pull request number> <tick|untick>
# With DRY_RUN=1 it only prints what it would do.
set -euo pipefail

pr="${1:?pull request number}"
state="${2:?tick or untick}"

body="$(gh pr view "$pr" --json body --jq .body)"

case "$state" in
    tick) from='- \[ \] CI is green'; to='- [x] CI is green' ;;
    untick) from='- \[x\] CI is green'; to='- [ ] CI is green' ;;
    *) echo "unknown state: $state" >&2; exit 1 ;;
esac

# Only a whole line is the checkbox; the same words inside a sentence stay as they are.
# \r? keeps it working for descriptions saved with Windows line endings.
new_body="$(printf '%s\n' "$body" | sed "s/^${from}\(\r\{0,1\}\)\$/${to}\1/")"

if [ "$new_body" = "$body" ]; then
    echo "#$pr: nothing to change"
    exit 0
fi

if [ "${DRY_RUN:-}" = "1" ]; then
    echo "#$pr: would $state the checkbox"
    exit 0
fi

printf '%s\n' "$new_body" | gh pr edit "$pr" --body-file -
echo "#$pr: checkbox ${state}ed"
