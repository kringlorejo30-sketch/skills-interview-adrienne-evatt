"""
Video editor for Adrienne Evatt Coaching reel.
Modern 2026 Instagram Reels best practices:
  - Hook text: TOP 5-15% of frame (above the face)
  - Captions: BOTTOM 8-12% of frame, thick black outline style (CapCut look)
  - 2-3 words per flash, all caps, heavy weight font
"""

import json
import os
import subprocess

BASE = r"C:\Users\kring\Skills Interview"
VIDEO_IN = r"C:\Users\kring\Skills Interview\client-brief\58135E68-7B30-410C-92AB-AEB1C6E201D3 (1).mp4"
VIDEO_OUT = r"C:\Users\kring\Skills Interview\adrienne_evatt_reel.mp4"
TRANS_JSON = os.path.join(BASE, "transcription.json")
SUBS_FILE = os.path.join(BASE, "captions.ass")
FFMPEG = r"C:\Users\kring\AppData\Local\Microsoft\WinGet\Packages\Gyan.FFmpeg_Microsoft.Winget.Source_8wekyb3d8bbwe\ffmpeg-9.1-full_build\bin\ffmpeg.exe"

CLIP_START = 0.5
CLIP_END = 35.5

# Key coaching words to highlight in accent color inside captions
ACCENT_WORDS = {"HOW", "WHAT", "FLIP", "GOAL", "RED"}

def ts(seconds: float) -> str:
    h = int(seconds // 3600)
    m = int((seconds % 3600) // 60)
    s = int(seconds % 60)
    cs = int((seconds % 1) * 100)
    return f"{h}:{m:02d}:{s:02d}.{cs:02d}"

def colorize(text: str) -> str:
    """Wrap accent words in yellow ASS inline color tags."""
    words = text.split()
    out = []
    for w in words:
        clean = w.strip(".,!?'\"")
        if clean in ACCENT_WORDS:
            # Yellow highlight for key coaching words
            out.append(r"{\c&H00FFFF&}" + w + r"{\r}")
        else:
            out.append(w)
    return " ".join(out)

def build_ass_captions(segments, clip_start: float) -> str:
    """
    Modern CapCut-style captions:
    - Bottom of frame (MarginV=160 → ~160px from bottom in 1920px)
    - White text, thick black outline (BorderStyle=1)
    - ALL CAPS, bold, 2-3 words per flash
    - Key words highlighted in accent color
    """
    header = """\
[Script Info]
ScriptType: v4.00+
PlayResX: 1080
PlayResY: 1920
WrapStyle: 0
ScaledBorderAndShadow: yes

[V4+ Styles]
Format: Name, Fontname, Fontsize, PrimaryColour, SecondaryColour, OutlineColour, BackColour, Bold, Italic, Underline, StrikeOut, ScaleX, ScaleY, Spacing, Angle, BorderStyle, Outline, Shadow, Alignment, MarginL, MarginR, MarginV, Encoding
Style: Cap,Arial,88,&H00FFFFFF,&H00FFFFFF,&H00000000,&H00000000,-1,0,0,0,100,100,3,0,1,8,0,2,60,60,160,0

[Events]
Format: Layer, Start, End, Style, Name, MarginL, MarginR, MarginV, Effect, Text
"""
    lines = []
    WORDS_PER_LINE = 3

    clip_duration = CLIP_END - clip_start

    for seg in segments:
        words = seg.get("words", [])
        if not words:
            start = seg["start"] - clip_start
            end = seg["end"] - clip_start
            if end <= 0 or start >= clip_duration:
                continue
            start = max(0.0, start)
            end = min(end, clip_duration)
            text = colorize(seg["text"].upper())
            lines.append(f"Dialogue: 0,{ts(start)},{ts(end)},Cap,,0,0,0,,{text}")
            continue

        for i in range(0, len(words), WORDS_PER_LINE):
            group = words[i : i + WORDS_PER_LINE]
            w_start = group[0]["start"] - clip_start
            w_end = group[-1]["end"] - clip_start
            if w_end <= 0 or w_start >= clip_duration:
                continue
            w_start = max(0.0, w_start)
            w_end = min(w_end, clip_duration)
            raw = " ".join(w["word"].strip() for w in group).upper()
            text = colorize(raw)
            lines.append(f"Dialogue: 0,{ts(w_start)},{ts(w_end)},Cap,,0,0,0,,{text}")

    return header + "\n".join(lines) + "\n"

def run_ffmpeg(subs_path: str):
    duration = CLIP_END - CLIP_START
    font_path = r"C\:/Windows/Fonts/arialbd.ttf"

    subs_escaped = subs_path.replace("\\", "/").replace(":", "\\:")

    # Hook: top of frame (h*0.04 and h*0.13) — above the speaker's head
    # CTA: upper-center at end (h*0.08 and h*0.19) — still above face area
    # Captions: handled by ASS at bottom (MarginV=160)

    cta1 = "Find YOUR What Today"
    cta2 = "Message Adrienne to get started"
    cta_in = duration - 4.0

    filter_complex = (
        f"[0:v]"
        f"trim=start={CLIP_START}:end={CLIP_END},"
        f"setpts=PTS-STARTPTS,"
        # Color grade: warm up shadows, pop midtones, slight saturation boost
        f"eq=contrast=1.1:saturation=1.4:brightness=0.02:gamma=0.95,"
        # Burn ASS captions (bottom of frame, outline style)
        f"ass='{subs_escaped}',"

        # ── HOOK OVERLAY (0 → 3.5s) ─────────────────────────────────────────
        # Line 1 — very top (h*0.04 ≈ 77px from top)
        f"drawtext=fontfile='{font_path}':text='Stop Letting HOW':"
        f"fontsize=76:fontcolor=white:shadowcolor=black@0.9:shadowx=4:shadowy=4:"
        f"box=1:boxcolor=black@0.55:boxborderw=22:"
        f"x=(w-text_w)/2:y=h*0.04:"
        f"alpha='if(lt(t,0.4),t/0.4,if(gt(t,3.0),max(0,1-(t-3.0)/0.5),1))':"
        f"enable='between(t,0,3.5)',"
        # Line 2 (h*0.13 ≈ 250px from top)
        f"drawtext=fontfile='{font_path}':text='Hold You Back':"
        f"fontsize=76:fontcolor=#FFE033:shadowcolor=black@0.9:shadowx=4:shadowy=4:"
        f"box=1:boxcolor=black@0.55:boxborderw=22:"
        f"x=(w-text_w)/2:y=h*0.13:"
        f"alpha='if(lt(t,0.4),t/0.4,if(gt(t,3.0),max(0,1-(t-3.0)/0.5),1))':"
        f"enable='between(t,0,3.5)',"

        # ── CTA OVERLAY (last 4s) ────────────────────────────────────────────
        # Line 1 (h*0.07)
        f"drawtext=fontfile='{font_path}':text='{cta1}':"
        f"fontsize=74:fontcolor=white:shadowcolor=black@0.9:shadowx=4:shadowy=4:"
        f"box=1:boxcolor=black@0.6:boxborderw=22:"
        f"x=(w-text_w)/2:y=h*0.07:"
        f"alpha='if(lt(t,{cta_in}),0,if(lt(t,{cta_in+0.5}),(t-{cta_in})/0.5,1))':"
        f"enable='between(t,{cta_in},{duration})',"
        # Line 2 (h*0.17)
        f"drawtext=fontfile='{font_path}':text='{cta2}':"
        f"fontsize=58:fontcolor=#FFE033:shadowcolor=black@0.9:shadowx=3:shadowy=3:"
        f"box=1:boxcolor=black@0.6:boxborderw=16:"
        f"x=(w-text_w)/2:y=h*0.17:"
        f"alpha='if(lt(t,{cta_in+0.3}),0,if(lt(t,{cta_in+0.8}),(t-{cta_in+0.3})/0.5,1))':"
        f"enable='between(t,{cta_in},{duration})',"

        # Fade in/out
        f"fade=t=in:st=0:d=0.4,"
        f"fade=t=out:st={duration-0.4}:d=0.4"
        f"[outv];"

        # Audio
        f"[0:a]atrim=start={CLIP_START}:end={CLIP_END},asetpts=PTS-STARTPTS,"
        f"afade=t=in:st=0:d=0.4,afade=t=out:st={duration-0.5}:d=0.5"
        f"[outa]"
    )

    cmd = [
        FFMPEG, "-y",
        "-i", VIDEO_IN,
        "-filter_complex", filter_complex,
        "-map", "[outv]",
        "-map", "[outa]",
        "-c:v", "libx264",
        "-preset", "slow",
        "-crf", "18",
        "-c:a", "aac",
        "-b:a", "192k",
        "-movflags", "+faststart",
        VIDEO_OUT,
    ]

    print("Running ffmpeg...")
    result = subprocess.run(cmd, capture_output=True, text=True)
    if result.returncode != 0:
        print("FFMPEG STDERR:")
        print(result.stderr[-3000:])
        raise RuntimeError("ffmpeg failed")
    print("Done!")

def main():
    with open(TRANS_JSON, encoding="utf-8") as f:
        segments = json.load(f)

    clipped_segs = [
        s for s in segments
        if s["end"] > CLIP_START and s["start"] < CLIP_END
    ]

    print(f"Building captions for {len(clipped_segs)} segments...")
    ass_content = build_ass_captions(clipped_segs, CLIP_START)
    with open(SUBS_FILE, "w", encoding="utf-8") as f:
        f.write(ass_content)
    print(f"Captions written to {SUBS_FILE}")

    run_ffmpeg(SUBS_FILE)
    print(f"\nFinal reel saved: {VIDEO_OUT}")

if __name__ == "__main__":
    main()
