#!/usr/bin/env python3
"""Inventory a Git commit without checking out, interpreting, or executing its blobs."""
import argparse
import csv
import json
import os
import subprocess
from collections import Counter
from pathlib import PurePosixPath


def classify(data, name):
    prefix = data[:32]
    if prefix.startswith((b"PK\x03\x04", b"PK\x05\x06", b"PK\x07\x08")):
        return "zip", None, None
    if prefix.startswith((b"\x1f\x8b", b"BZh", b"\xfd7zXZ\0", b"7z\xbc\xaf\x27\x1c", b"Rar!")):
        return "compressed", None, None
    if data[257:262] == b"ustar":
        return "tar", None, None
    if prefix.startswith((b"\x89PNG\r\n\x1a\n", b"\xff\xd8\xff", b"GIF87a", b"GIF89a", b"\x00\x00\x01\x00")):
        return "image", None, None
    if prefix.startswith(b"RIFF") and prefix[8:12] == b"WEBP":
        return "image", None, None
    if prefix.startswith((b"OTTO", b"wOFF", b"wOF2", b"\x00\x01\x00\x00")):
        return "font", None, None
    if prefix.startswith(b"%PDF-"):
        return "pdf", None, None
    if prefix.startswith((b"\x7fELF", b"\x00asm", b"MZ")):
        return "executable-format", None, None
    if name.suffix.lower() == ".tmp" and str(name).startswith("project/project/vendor/xsoap/init/src/tmp/"):
        kind = "encoded-text"
    else:
        kind = "text"
    for encoding in (("utf-16",) if prefix.startswith((b"\xff\xfe", b"\xfe\xff")) else ("utf-8-sig",)):
        try:
            decoded = data.decode(encoding)
        except UnicodeError:
            continue
        if "\0" not in decoded:
            return kind, decoded.count("\n") + bool(decoded and not decoded.endswith("\n")), encoding
    return "unclassified-bytes", None, None


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("repo")
    parser.add_argument("revision")
    parser.add_argument("output")
    args = parser.parse_args()
    command = ["git", "-C", args.repo]
    revision = subprocess.check_output(command + ["rev-parse", "--verify", args.revision + "^{commit}"], text=True).strip()
    entries = subprocess.check_output(command + ["ls-tree", "-r", "-z", revision]).split(b"\0")[:-1]
    counts, roots = Counter(), Counter()
    bytes_read = text_lines = 0
    with subprocess.Popen(command + ["cat-file", "--batch"], stdin=subprocess.PIPE, stdout=subprocess.PIPE) as objects:
        with open(args.output, "w", encoding="utf-8", newline="") as handle:
            writer = csv.writer(handle, delimiter="\t", lineterminator="\n")
            writer.writerow(["path", "mode", "git_object", "bytes", "class", "lines", "encoding", "scope"])
            for entry in entries:
                meta, raw_path = entry.split(b"\t", 1)
                mode, object_type, oid = meta.decode("ascii").split()
                path = PurePosixPath(os.fsdecode(raw_path))
                parts = path.parts
                if parts[:3] == ("project", "project", "vendor"):
                    scope = "vendor"
                elif parts[:2] == ("project", "project"):
                    scope = "app"
                else:
                    scope = parts[0]
                if object_type != "blob":
                    kind, length, lines, encoding = object_type, None, None, None
                else:
                    objects.stdin.write(oid.encode("ascii") + b"\n")
                    objects.stdin.flush()
                    returned_oid, returned_type, size = objects.stdout.readline().decode("ascii").split()
                    length = int(size)
                    data = objects.stdout.read(length)
                    if (returned_oid, returned_type, len(data), objects.stdout.read(1)) != (oid, "blob", length, b"\n"):
                        raise RuntimeError(f"Git blob mismatch for {path}")
                    bytes_read += length
                    if mode == "120000":
                        kind, lines, encoding = "symlink", None, None
                    else:
                        kind, lines, encoding = classify(data, path)
                    text_lines += lines or 0
                writer.writerow([path, mode, oid, length, kind, lines, encoding, scope])
                counts[kind] += 1
                roots[scope] += 1
        objects.stdin.close()
        if objects.wait():
            raise RuntimeError("git cat-file failed")
    print(json.dumps({"sha": revision, "files": len(entries), "bytes": bytes_read,
                      "text_lines": text_lines, "types": counts, "scopes": roots}, sort_keys=True))


if __name__ == "__main__":
    main()
