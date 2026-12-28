#!/usr/bin/env python3
"""Validate local Markdown paths and JSON files without third-party dependencies."""
import json
import re
import sys
from pathlib import Path
from urllib.parse import unquote, urlsplit

ROOT = Path(__file__).resolve().parents[1]
SKIP_DIRS = {".git", "vendor", "node_modules"}
LINK_RE = re.compile(r"(?<!!)\[[^\]]*\]\((<[^>]+>|[^)]+)\)")
REFERENCE_DEF_RE = re.compile(r"^\s*\[[^\]]+\]:\s*(\S+)", re.MULTILINE)


def candidates(suffix):
    return sorted(
        p for p in ROOT.rglob("*")
        if p.is_file() and p.suffix.lower() == suffix
        and not SKIP_DIRS.intersection(p.relative_to(ROOT).parts)
    )


def main():
    errors = []
    for path in candidates(".json"):
        try:
            json.loads(path.read_text(encoding="utf-8"))
        except (ValueError, UnicodeError) as exc:
            errors.append(f"{path.relative_to(ROOT)}: invalid JSON: {exc}")

    for path in candidates(".md"):
        text = path.read_text(encoding="utf-8")
        # Ignore fenced code examples to avoid treating illustrative links as navigation.
        text = re.sub(r"(?ms)^\s*`{3,}.*?^\s*`{3,}[^\n]*$", "", text)
        links = [m.group(1) for m in LINK_RE.finditer(text)]
        links += [m.group(1) for m in REFERENCE_DEF_RE.finditer(text)]
        for raw in links:
            dest = raw.strip().strip("<>").split()[0]
            if not dest or dest.startswith("#"):
                continue
            parsed = urlsplit(dest)
            if parsed.scheme or parsed.netloc or dest.startswith("//"):
                continue
            if dest.startswith(("mailto:", "tel:")):
                continue
            local = unquote(parsed.path)
            if not local:
                continue
            # Absolute paths are app URLs, not repository-relative file paths.
            if local.startswith("/"):
                continue
            target = path.parent / local
            if not target.exists():
                errors.append(f"{path.relative_to(ROOT)}: missing link target {dest}")

    if errors:
        print("\n".join(errors), file=sys.stderr)
        return 1
    print("PASS: JSON files and relative Markdown link targets validated.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
