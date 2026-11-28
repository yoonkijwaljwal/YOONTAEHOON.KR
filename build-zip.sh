#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
THEME_SLUG="yoontaehoon"
DIST_DIR="${ROOT_DIR}/dist"
OUT_ZIP="${DIST_DIR}/${THEME_SLUG}.zip"

if [[ ! -f "${ROOT_DIR}/${THEME_SLUG}/style.css" ]]; then
	echo "Error: ${ROOT_DIR}/${THEME_SLUG}/style.css not found." >&2
	exit 1
fi

mkdir -p "${DIST_DIR}"
rm -f "${OUT_ZIP}"

(
	cd "${ROOT_DIR}"
	zip -r "${OUT_ZIP}" "${THEME_SLUG}" \
		-x "${THEME_SLUG}/.DS_Store" \
		-x "${THEME_SLUG}/**/.DS_Store" \
		-x "${THEME_SLUG}/**/__MACOSX/*"
)

echo "Built: ${OUT_ZIP}"
