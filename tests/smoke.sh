#!/usr/bin/env bash
# Prueba de acceso y autorización. Ejecutar servidor PHP local antes de usar.
set -euo pipefail
base=${1:-http://127.0.0.1:8765/index.php}
jar=$(mktemp); page=$(mktemp); trap 'rm -f "$jar" "$page"' EXIT
curl -fsS -c "$jar" "$base?p=login" > "$page"
csrf=$(sed -n 's/.*name="csrf" value="\([a-f0-9]*\)".*/\1/p' "$page" | head -1)
[[ ${#csrf} == 64 ]]
code=$(curl -sS -b "$jar" -c "$jar" -o /dev/null -w '%{http_code}' --data-urlencode "csrf=$csrf" -d 'action=login&return=login&email=caja%40papeleria.test&password=CajaDemo2026%21' "$base")
[[ $code == 302 ]]
code=$(curl -sS -b "$jar" -o "$page" -w '%{http_code}' "$base?p=inventario")
[[ $code == 403 ]]; grep -q 'No tienes acceso' "$page"
code=$(curl -sS -b "$jar" -o "$page" -w '%{http_code}' "$base?p=caja")
[[ $code == 200 ]]; grep -q 'Confirmar venta' "$page"
csrf=$(sed -n 's/.*name="csrf" value="\([a-f0-9]*\)".*/\1/p' "$page" | head -1)
code=$(curl -sS -b "$jar" -c "$jar" -o /dev/null -w '%{http_code}' -d "csrf=$csrf&action=producto&return=caja" "$base")
[[ $code == 302 ]]; curl -fsS -b "$jar" "$base?p=caja" > "$page"; grep -q 'No tienes permisos' "$page"
echo 'OK: inicio de sesión de cajero, caja, restricción de vista y escritura.'
