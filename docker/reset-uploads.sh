#!/bin/sh
# Restore writable upload folders (tmpfs under /tmp) to the pristine demo files.
set -e
for d in news_images photo_member; do
    rm -rf "/tmp/uploads/$d"
    mkdir -p "/tmp/uploads/$d"
    cp -a "/opt/app/uploads/$d/." "/tmp/uploads/$d/"
done
