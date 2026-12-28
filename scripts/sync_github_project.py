#!/usr/bin/env python3
"""Sync KhoRepo Project #8 with a handful of GitHub GraphQL requests.

Uses GitHub CLI 2.46+, python3 standard library, and authenticated gh.
Existing items and fields are reused. No repository settings are changed.
"""
import json
import os
import subprocess
import sys
import time

OWNER = "fusumivietnam"
REPO = "fusumivietnam/khorepo"
NUMBER = "8"
BASE = f"https://github.com/{REPO}"
DRY_RUN = os.environ.get("DRY_RUN") == "1"

def gh(*args, json_output=False):
    command = ["gh", *args]
    result = subprocess.run(command, text=True, capture_output=True)
    if result.returncode:
        detail = (result.stderr or result.stdout).strip()
        if "rate limit" in detail.lower():
            raise RuntimeError(
                "GitHub API rate limit reached. Do not loop/retry now. "
                "Check: gh api rate_limit --jq '.resources.graphql | {remaining,reset}'\n" + detail
            )
        raise RuntimeError("Command failed: " + " ".join(command) + "\n" + detail)
    return json.loads(result.stdout) if json_output else result.stdout.strip()

def planned(*args):
    print("+ gh", " ".join(args), flush=True)
    if not DRY_RUN:
        gh(*args)

def project_fields():
    return gh("project", "field-list", NUMBER, "--owner", OWNER, "--format", "json", json_output=True)["fields"]

def project_items():
    return gh("project", "item-list", NUMBER, "--owner", OWNER, "--limit", "200", "--format", "json", json_output=True)["items"]

def main():
    project = gh("project", "view", NUMBER, "--owner", OWNER, "--format", "json", json_output=True)
    pid = project["id"]
    fields = project_fields()
    items = project_items()
    existing_fields = {x["name"] for x in fields}
    missing_fields = [
        ("Priority", "SINGLE_SELECT", "P0,P1,P2"),
        ("Component", "SINGLE_SELECT", "Core,Forum,Integrations,Content-SEO,Operations"),
        ("Phase", "SINGLE_SELECT", "R0,R1,R2,R3,R4,R5"),
        ("Decision blocker", "TEXT", None),
    ]
    created_fields = False
    for name, typ, choices in missing_fields:
        if name in existing_fields:
            print("EXISTS field:", name)
            continue
        cmd = ["project", "field-create", NUMBER, "--owner", OWNER, "--name", name, "--data-type", typ]
        if choices:
            cmd += ["--single-select-options", choices]
        planned(*cmd)
        created_fields = True

    existing_urls = {x.get("content", {}).get("url") for x in items}
    expected_urls = [f"{BASE}/issues/{n}" for n in range(1, 10)]
    prs = gh("pr", "list", "--repo", REPO, "--state", "open", "--json", "url", json_output=True)
    expected_urls += [x["url"] for x in prs]
    created_items = False
    for url in expected_urls:
        if url in existing_urls:
            print("EXISTS item:", url)
            continue
        planned("project", "item-add", NUMBER, "--owner", OWNER, "--url", url)
        created_items = True

    if DRY_RUN:
        print("DRY RUN complete. No changes made.")
        return
    if created_fields:
        fields = project_fields()
    if created_items:
        items = project_items()

    field_map = {x["name"]: x for x in fields}
    item_map = {x.get("content", {}).get("url"): x["id"] for x in items}
    ops = []
    for n in range(1, 10):
        item_id = item_map.get(f"{BASE}/issues/{n}")
        if not item_id:
            raise RuntimeError(f"Issue #{n} missing from Project after sync")
        phase, component, priority = "R1", "Core", "P1"
        if n == 1:
            priority = "P0"
        if n in (6, 7):
            phase, component = "R2", "Integrations"
        if n == 8:
            phase, component, priority = "R0", "Operations", "P0"
        if n == 9:
            phase, component, priority = "R4", "Forum", "P2"
        for field_name, selected in (
            ("Phase", phase), ("Component", component), ("Priority", priority)
        ):
            field = field_map[field_name]
            option = next((v["id"] for v in field.get("options", []) if v["name"] == selected), None)
            if not option:
                raise RuntimeError(f"Missing Project option {field_name}={selected}")
            ops.append((item_id, field["id"], "singleSelectOptionId", option))
        blocker = {1: "DEC-007", 2: "DEC-008", 4: "DEC-009"}.get(n)
        if blocker:
            ops.append((item_id, field_map["Decision blocker"]["id"], "text", blocker))

    # Aliased GraphQL mutations: ~30 individual CLI calls become 3 requests.
    # GitHub does not guarantee transactional behavior across aliases; rerun is safe.
    for start in range(0, len(ops), 10):
        chunk = ops[start:start+10]
        mutations = []
        for i, (item, field, kind, val) in enumerate(chunk, start=start):
            args = (f"projectId:{json.dumps(pid)},itemId:{json.dumps(item)},"
                    f"fieldId:{json.dumps(field)},"
                    f"value:{{{kind}:{json.dumps(val)}}}")
            mutations.append(
                f"update{i}: updateProjectV2ItemFieldValue(input:{{{args}}})"
                "{projectV2Item{id}}"
            )
        query = "mutation { " + " ".join(mutations) + " }"
        result = gh("api", "graphql", "-f", f"query={query}", json_output=True)
        if result.get("errors"):
            raise RuntimeError("GraphQL errors: " + json.dumps(result["errors"]))
        print(f"Applied fields {start+1}-{start+len(chunk)} of {len(ops)}.")
        if start + len(chunk) < len(ops):
            time.sleep(2)

    print(f"COMPLETE: https://github.com/users/{OWNER}/projects/{NUMBER}")
    print("Verify: gh project item-list 8 --owner fusumivietnam --limit 30")
    print("Status / Board / Table layout must still be reviewed in the UI.")

if __name__ == "__main__":
    try:
        main()
    except (RuntimeError, KeyError, ValueError) as exc:
        print(f"ERROR: {exc}", file=sys.stderr)
        sys.exit(1)
