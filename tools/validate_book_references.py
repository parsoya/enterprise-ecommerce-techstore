#!/usr/bin/env python3
"""Fail when a published example points to a missing or untested file."""
import json
from pathlib import Path
import re
import sys

ROOT = Path(__file__).resolve().parents[1]
MANIFEST = ROOT / "docs/examples.json"
ID_PATTERN = re.compile(r"^TS-[A-Z]+-[0-9]{2}$")


def validate() -> list[str]:
    errors: list[str] = []
    examples = json.loads(MANIFEST.read_text())
    ids: set[str] = set()

    for example in examples:
        example_id = example.get("id", "")
        if not ID_PATTERN.match(example_id):
            errors.append(f"Invalid example ID: {example_id!r}")
        if example_id in ids:
            errors.append(f"Duplicate example ID: {example_id}")
        ids.add(example_id)

        for field in ("source", "test"):
            relative = example.get(field, "")
            path = ROOT / relative
            if not relative or not path.is_file():
                errors.append(f"{example_id}: missing {field} file {relative!r}")

        source = ROOT / example.get("source", "")
        if source.is_file() and f"Book example: {example_id}" not in source.read_text():
            errors.append(f"{example_id}: source file is missing its example marker")

    chapter_map = (ROOT / "docs/chapter-map.md").read_text()
    for example_id in ids:
        if f"`{example_id}`" not in chapter_map:
            errors.append(f"{example_id}: missing from docs/chapter-map.md")
    return errors


if __name__ == "__main__":
    problems = validate()
    if problems:
        print("\n".join(problems))
        sys.exit(1)
    print("Book example IDs, source files, tests, and chapter map references passed.")
