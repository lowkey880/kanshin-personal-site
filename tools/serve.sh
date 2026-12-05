#!/bin/sh
# Run the site locally on http://localhost:8000
# Uses local PHP if installed, otherwise the official php:8.3 Docker image.
cd "$(dirname "$0")/.." || exit 1
if command -v php >/dev/null 2>&1; then
  exec php -S localhost:8000 -t htdocs tools/router.php
fi
exec docker run --rm -it -p 8000:8000 -v "$PWD":/site -w /site php:8.3-cli php -S 0.0.0.0:8000 -t htdocs tools/router.php
