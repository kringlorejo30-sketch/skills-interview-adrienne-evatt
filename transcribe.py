from faster_whisper import WhisperModel
import json, wave, numpy as np
import subprocess, os

video_path = r"C:\Users\kring\Skills Interview\client-brief\58135E68-7B30-410C-92AB-AEB1C6E201D3 (1).mp4"
audio_path = r"C:\Users\kring\Skills Interview\audio_extract.wav"
ffmpeg = r"C:\Users\kring\AppData\Local\Microsoft\WinGet\Packages\Gyan.FFmpeg_Microsoft.Winget.Source_8wekyb3d8bbwe\ffmpeg-9.1-full_build\bin\ffmpeg.exe"

if not os.path.exists(audio_path):
    print("Extracting audio with ffmpeg...")
    subprocess.run([ffmpeg, "-y", "-i", video_path, "-vn", "-ar", "16000", "-ac", "1", "-c:a", "pcm_s16le", audio_path], check=True, capture_output=True)
print("Audio file ready.")

print("Reading WAV file into numpy array...")
with wave.open(audio_path, "rb") as wf:
    frames = wf.readframes(wf.getnframes())
    audio_array = np.frombuffer(frames, dtype=np.int16).astype(np.float32) / 32768.0

print(f"Audio duration: {len(audio_array)/16000:.1f}s")

print("Loading Whisper model (small)...")
model = WhisperModel("small", device="cpu", compute_type="int8")

print("Transcribing audio...")
segments, info = model.transcribe(audio_array, beam_size=5, word_timestamps=True)

all_segments = []
print("\n=== FULL TRANSCRIPTION WITH TIMESTAMPS ===\n")
for segment in segments:
    seg_data = {
        "start": segment.start,
        "end": segment.end,
        "text": segment.text.strip(),
        "words": []
    }
    if segment.words:
        for word in segment.words:
            seg_data["words"].append({
                "start": word.start,
                "end": word.end,
                "word": word.word
            })
    all_segments.append(seg_data)
    print(f"[{segment.start:.2f}s - {segment.end:.2f}s] {segment.text.strip()}")

with open(r"C:\Users\kring\Skills Interview\transcription.json", "w", encoding="utf-8") as f:
    json.dump(all_segments, f, indent=2)

print(f"\nTotal duration: {info.duration:.2f}s")
print("Transcription saved to transcription.json")
