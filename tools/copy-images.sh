#!/usr/bin/env bash
# Puts the site's existing images in place for the static site.
#
# Option A (recommended): copy from the current WordPress server, keeping the same URLs.
#   ./tools/copy-images.sh /path/to/wordpress
# Option B: download them from the live site (run before the old site is switched off).
#   ./tools/copy-images.sh --download
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
LIST="$ROOT/tools/image-list.txt"

if [[ "${1:-}" == "--download" ]]; then
  while read -r path; do
    [[ -z "$path" ]] && continue
    dest="$ROOT/$path"
    case "$path" in
      assets/images/brands/*) src="https://acserviceexperts.com/wp-content/themes/acserviceexperts/images/quoate-logo/$(basename "$path")" ;;
      *) src="https://acserviceexperts.com/$path" ;;
    esac
    mkdir -p "$(dirname "$dest")"
    curl -fsSL "$src" -o "$dest" && echo "ok   $path" || echo "FAIL $path"
  done < "$LIST"
elif [[ -n "${1:-}" && -d "$1/wp-content" ]]; then
  WP="$1"
  while read -r path; do
    [[ -z "$path" ]] && continue
    case "$path" in
      assets/images/brands/*) src="$WP/wp-content/themes/acserviceexperts/images/quoate-logo/$(basename "$path")" ;;
      *) src="$WP/$path" ;;
    esac
    mkdir -p "$(dirname "$ROOT/$path")"
    cp "$src" "$ROOT/$path" && echo "ok   $path" || echo "FAIL $path"
  done < "$LIST"
else
  echo "Usage: $0 /path/to/wordpress   or   $0 --download"; exit 1
fi
