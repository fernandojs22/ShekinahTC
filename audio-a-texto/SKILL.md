---
name: audio-a-texto
description: Transcribe audios locales en español en macOS con whisper.cpp, generando un archivo TXT por audio sin subir el contenido a servicios externos.
---

Ejecuta `scripts/transcribe.sh` con una o varias rutas de audio como argumentos, cada una entre comillas si contiene espacios. El TXT se crea junto al audio; el script no sobrescribe uno existente. Usa AVFoundation para convertir a WAV PCM mono de 16 bits y 16 kHz en una carpeta temporal eliminada al terminar. El motor persistente predeterminado es `~/.local/share/audio-a-texto/whisper.cpp`, versión 1.5.4, y el modelo multilingüe es `models/ggml-tiny.bin`. Para fragmentos difíciles puede elegirse un modelo small multilingüe instalado mediante `WHISPER_MODEL`. Si AVFoundation falla con -11800 por el sandbox, solicita autorización para ejecutar el conversor sobre el archivo local. Verifica contenido y advierte que nombres y términos técnicos requieren revisión auditiva.
