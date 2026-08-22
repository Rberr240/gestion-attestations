#!/usr/bin/env bash
# Génère un certificat TLS auto-signé pour Nginx en développement local.
# Ce script remplace les fichiers nginx.key/nginx.crt qui étaient
# précédemment commités dans le dépôt — ils sont désormais générés
# localement et ignorés par Git (voir .gitignore).
#
# Usage : bash docker/ssl/generate-dev-cert.sh

set -euo pipefail
cd "$(dirname "$0")"

openssl req -x509 -nodes -newkey rsa:2048 \
  -keyout nginx.key \
  -out nginx.crt \
  -days 365 \
  -subj "/C=MA/ST=Local/L=Local/O=Dev/OU=Dev/CN=localhost" \
  -addext "basicConstraints=critical,CA:FALSE"

echo "Certificat de développement généré : docker/ssl/nginx.crt / nginx.key"
echo "Ce certificat n'est pas destiné à la production — il n'est ni signé par une autorité reconnue, ni versionné."
