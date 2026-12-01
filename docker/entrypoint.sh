#!/bin/sh
set -e
mkdir -p /tmp/sessions /tmp/apache2/run /tmp/apache2/lock /tmp/uploads
chmod 1733 /tmp/sessions 2>/dev/null || true
# Seed the upload folders once per container start (tmpfs is empty on start).
if [ ! -d /tmp/uploads/news_images ] || [ ! -d /tmp/uploads/photo_member ]; then
    /opt/app/reset-uploads.sh
fi
php /opt/app/db.php init || echo "entrypoint: database seeding failed, continuing" >&2
exec "$@"
