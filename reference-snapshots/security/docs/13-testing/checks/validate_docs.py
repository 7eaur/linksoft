#!/usr/bin/env python3
"""Offline documentation registry integrity. No app, DB, secrets or network."""
import argparse
import json
import re
import sys
from collections import Counter
from pathlib import Path

ROOT = Path(__file__).resolve().parents[3]
DOC = ROOT / "docs"
STATUS = {"PENDING", "PARTIAL", "BLOCKED", "VERIFIED_SOURCE", "VERIFIED_TEST", "EXCLUDED"}
FRESH = {"UNRECONCILED", "CHANGED", "CURRENT", "STALE"}
DEP = {"UNKNOWN", "PARTIAL", "COMPLETE", "NONE_CONFIRMED"}
REQ = {"id", "type", "source_sha", "source_path", "symbol_or_range", "status",
       "source_freshness", "doc_path", "evidence_ref", "aliases", "dependencies",
       "unresolved_dependencies", "dependency_state", "last_verified_utc", "exclusion_reason"}
errors, warnings, records, aliases, identities = [], [], {}, {}, {}
def check(ok, msg):
    if not ok:
        errors.append(msg)
def sha(s):
    return isinstance(s, str) and bool(re.fullmatch(r"[0-9a-f]{40}", s))
def doc_exists(p):
    if not isinstance(p, str) or not p.startswith("docs/"):
        return False
    q = (ROOT / p.split("#", 1)[0]).resolve()
    return DOC in q.parents and q.exists()
def strings(v):
    return isinstance(v, list) and all(isinstance(x, str) and x for x in v)
def identity(r):
    if r["type"] in {"file", "view"}:
        return (r["type"], r["source_path"])
    if r["type"] == "endpoint" and isinstance(r.get("route"), dict):
        a = r["route"]
        return ("endpoint", r["source_path"], a.get("method"), a.get("local_uri"), a.get("handler"))
    return None

def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--impact", help="List registered direct/transitive reference candidates for an ID or alias")
    args = parser.parse_args()
    for p in sorted((DOC / "17-indexes/registry").glob("*.jsonl")):
        for n, line in enumerate(p.read_text(encoding="utf-8").splitlines(), 1):
            try:
                r = json.loads(line)
                if not isinstance(r, dict) or not REQ <= r.keys():
                    raise ValueError("missing fields")
                i = r["id"]
                if not isinstance(i, str) or not i or i in records:
                    raise ValueError("missing/duplicate ID: " + str(i))
                if not all(strings(r[k]) for k in ("aliases", "dependencies", "unresolved_dependencies")):
                    raise ValueError("malformed reference lists")
                if not all(isinstance(r[k],str) for k in REQ-{"aliases","dependencies","unresolved_dependencies"}):
                    raise ValueError("non-string scalar field")
            except (ValueError, TypeError) as e:
                errors.append(f"{p.name}:{n}: {e}")
                continue
            records[i] = r
            check(r["status"] in STATUS, f"{i}: invalid status")
            check(r["source_freshness"] in FRESH, f"{i}: invalid freshness")
            check(r["dependency_state"] in DEP, f"{i}: invalid dependency state")
            check(sha(r["source_sha"]) and bool(r["source_path"]), f"{i}: invalid source evidence")
            k = identity(r)
            if k is not None:
                check(k not in identities, f"{i}: duplicate semantic identity")
                identities[k] = i
            if r["type"] == "endpoint":
                check(isinstance(r.get("route"), dict) and all(isinstance(r["route"].get(k), str) and r["route"][k] for k in ("method","local_uri","handler")),f"{i}: incomplete route identity")
            for a in r["aliases"]:
                check(a not in aliases and a != i, f"{i}: duplicate alias {a}")
                aliases[a] = i
            for k in ("dependencies", "unresolved_dependencies"):
                check(len(set(r[k])) == len(r[k]), f"{i}: duplicate {k}")
            if r["doc_path"]:
                check(doc_exists(r["doc_path"]), f"{i}: missing document {r['doc_path']}")
            if r["status"].startswith("VERIFIED"):
                check(bool(r["doc_path"] and r["evidence_ref"] and r["last_verified_utc"]), f"{i}: verified without evidence")
                check(r["dependency_state"] in {"COMPLETE","NONE_CONFIRMED"},f"{i}: verified with incomplete dependencies")
            if r["status"] == "EXCLUDED":
                check(bool(r["exclusion_reason"]), f"{i}: exclusion without reason")
            if r["dependency_state"] in {"COMPLETE","NONE_CONFIRMED"}:
                check(not r["unresolved_dependencies"], f"{i}: unresolved dependency")
            if r["dependency_state"] == "NONE_CONFIRMED":
                check(not r["dependencies"], f"{i}: contradictory dependencies")
            if r["unresolved_dependencies"]:
                warnings.append(f"{i}: unresolved references")
    check(bool(records), "empty registry")
    for a in aliases:
        check(a not in records, f"alias collides with ID: {a}")
    for i, r in records.items():
        for d in r["dependencies"]:
            check(d in records and d != i, f"{i}: invalid dependency {d}")
    try:
        state = json.loads((DOC/"00-governance/ANALYSIS-STATE.json").read_text(encoding="utf-8"))
        check(state["mode"] == "analysis_only", "wrong mode")
        for k in ("baseline_sha", "target_source_sha"):
            check(sha(state[k]), f"invalid state {k}")
        check(state["current_unit"] in state["remaining_units"], "current unit not pending")
        action = state["next_action"]
        check(bool(action["id"] and action["description"] and action["source_paths"]), "empty next action")
        for p in action["read_first"]:
            check(doc_exists(p), f"missing resume reference {p}")
        for i, r in records.items():
            if r["source_freshness"] == "CURRENT":
                check(r["source_sha"] == state["target_source_sha"], f"{i}: CURRENT on wrong SHA")
    except (ValueError, KeyError, OSError, TypeError) as e:
        errors.append(f"state: {e}")
    print(json.dumps({"records":len(records),"statuses":dict(Counter(r["status"] for r in records.values())),
                      "dependency_states":dict(Counter(r["dependency_state"] for r in records.values())),
                      "warnings":len(warnings),"errors":len(errors)}, ensure_ascii=False))
    if args.impact:
        key=aliases.get(args.impact,args.impact)
        check(key in records, f"unknown impact ID: {key}")
        seen, frontier = {key}, {key}
        while frontier:
            nxt={i for i,r in records.items() if set(r["dependencies"]) & frontier} - seen
            for i in sorted(nxt):
                print("REFERENCE_CANDIDATE", i, records[i]["dependency_state"])
            seen |= nxt
            frontier=nxt
        print("Historical references and dynamic dependencies may be incomplete; not a complete impact analysis.")
    for e in errors:
        print("ERROR:", e, file=sys.stderr)
    return 1 if errors else 0
if __name__ == "__main__":
    sys.exit(main())
