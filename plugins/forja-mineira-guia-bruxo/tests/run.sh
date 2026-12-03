#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
find . -name '*.php' -type f -print0 | xargs -0 -n1 php -l
for scenario in editor public absent collision replace wrongtype zeroid nopost nonsingular; do
  php tests/smoke.php "$scenario"
done
php tests/migration.php
node --check assets/js/guide.js
node tests/assets.cjs
