#!/bin/bash
set -euo pipefail
[[ $# -ge 1 ]] || { echo 'Uso: transcribe.sh archivo [archivo ...]' >&2; exit 2; }
SKILL_DIR="$(cd "$(dirname "$0")/.." && pwd)"
WHISPER_DIR="${WHISPER_DIR:-$HOME/.local/share/audio-a-texto/whisper.cpp}"
MODEL="${WHISPER_MODEL:-$WHISPER_DIR/models/ggml-tiny.bin}"
tmp="$(mktemp -d "${TMPDIR:-/tmp}/audio-a-texto.XXXXXX")"
trap 'rm -rf "$tmp"' EXIT
swiftc -module-cache-path "$tmp/module-cache" "$SKILL_DIR/scripts/convert.swift" -o "$tmp/convert"
for input in "$@"; do
  [[ -f "$input" ]] || { echo "No existe: $input" >&2; exit 1; }
  output="${input%.*}"
  [[ ! -e "$output.txt" ]] || { echo "Ya existe: $output.txt" >&2; exit 1; }
  "$tmp/convert" "$input" "$tmp/audio.wav"
  afinfo "$tmp/audio.wav" | head -12
  "$WHISPER_DIR/main" -ng -m "$MODEL" -l es -t 8 -bs 1 -bo 1 -otxt -nt -of "$output" -f "$tmp/audio.wav"
  [[ -s "$output.txt" ]] || { echo 'La transcripción está vacía' >&2; exit 1; }
done
