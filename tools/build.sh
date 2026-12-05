#!/bin/bash
set -euo pipefail
cd "$(dirname "$0")/.."
rm -rf release/kolaysms.ocmod.zip
mkdir -p release
# Official OC 4 rule: zip the contents, not a wrapper folder.
(cd kolaysms-src && zip -qr ../release/kolaysms.ocmod.zip install.json admin catalog system)
echo "OC ZIP $(wc -c < release/kolaysms.ocmod.zip) bytes"
unzip -l release/kolaysms.ocmod.zip | head -25
echo '...'
unzip -l release/kolaysms.ocmod.zip | tail -8
