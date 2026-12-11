#!/usr/bin/env sh
set -eu
cd "$(dirname "$0")/../public/assets/img"
[ -f profile.jpg ] || { echo 'Add profile.jpg first'; exit 1; }
if command -v magick >/dev/null 2>&1; then magick profile.jpg -auto-orient -resize '1000x1000>' -strip -quality 82 profile.webp
elif command -v convert >/dev/null 2>&1; then convert profile.jpg -auto-orient -resize '1000x1000>' -strip -quality 82 profile.webp
else echo 'Install ImageMagick (brew install imagemagick)'; exit 1; fi
