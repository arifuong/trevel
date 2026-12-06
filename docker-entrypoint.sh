#!/bin/sh
set -e

# Cache framework metadata once the runtime environment (DB credentials, APP_KEY,
# etc.) is available. This is what makes config/route/view/event loading cheap.
#
# Non-fatal: if caching fails (e.g. read-only filesystem), the app still starts
# without caches instead of the container crash-looping.
php artisan optimize || echo "WARN: artisan optimize gagal; lanjut tanpa cache" >&2

exec "$@"
