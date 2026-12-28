#!/usr/bin/env python3
"""Synchronize existing KhoRepo Project #8 items using direct GraphQL.

Prerequisites: GitHub CLI authenticated with project scope; Project #8 already
contains Issues #1..#9 and fields Priority, Component, Phase, Decision blocker.
No gh project subcommands are used because they have returned misleading
rate-limit errors even when direct GraphQL queries succeed.
"""
import json
import os
import subprocess
import sys
import time

PROJECT_NUMBER = 8
PROJECT_OWNER = "fusumivietnam"
REPO = "fusumivietnam/khorepo"
BASE = f"https://github.com/{REPO}"
DRY_RUN = os.environ.get("DRY_RUN") == "1"

QUERY = """
query {
  viewer {
    login
    projectV2(number: 8) {
      id
      title
      fields(first: 60) {
        nodes {
          ... on ProjectV2Field { id name dataType }
          ... on ProjectV2SingleSelectField {
            id name options { id name }
          }
        }
      }
      items(first: 100) {
        totalCount
        nodes {
          id
          content {
            ... on Issue { url number }
            ... on PullRequest { url number }
          }
        }
      }
    }
  }
}
"""

def graphql(query):
    result = subprocess.run(
        ["gh", "api", "graphql", "-f", f"query={query}"],
        capture_output=True, text=True,
    )
    if result.returncode:
        detail = (result.stderr or result.stdout).strip()
        raise RuntimeError(
            "Direct GraphQL request failed; no subsequent changes were attempted.\n" + detail
        )
    try:
        payload = json.loads(result.stdout)
    except json.JSONDecodeError as exc:
        raise RuntimeError("Invalid JSON from gh api graphql") from exc
    if payload.get("errors"):
        raise RuntimeError("GraphQL errors: " + json.dumps(payload["errors"]))
    return payload["data"]

def main():
    project = graphql(QUERY)["viewer"]["projectV2"]
    if not project:
        raise RuntimeError("Project #8 not accessible by authenticated viewer")
    print(f"Project: {project['title']} (items: {project['items']['totalCount']})")
    if project["items"]["totalCount"] > 100:
        raise RuntimeError("Project contains >100 items: pagination required before safe edits")
    fields = {f["name"]: f for f in project["fields"]["nodes"] if f and f.get("name")}
    items = {
        i["content"]["url"]: i["id"]
        for i in project["items"]["nodes"]
        if i and i.get("content") and i["content"].get("url")
    }
    required_fields = ["Priority", "Component", "Phase", "Decision blocker"]
    missing_fields = [name for name in required_fields if name not in fields]
    if missing_fields:
        raise RuntimeError(
            f"Missing expected fields: {missing_fields}. "
            "Check Project fields in GitHub UI; this script won't create fields."
        )
    missing_issues = [n for n in range(1, 10) if f"{BASE}/issues/{n}" not in items]
    if missing_issues:
        raise RuntimeError(f"Missing Project issue items: {missing_issues}. Add these in UI.")

    changes = []
    for n in range(1, 10):
        phase, component, priority = "R1", "Core", "P1"
        if n == 1:
            priority = "P0"
        elif n in (6, 7):
            phase, component = "R2", "Integrations"
        elif n == 8:
            phase, component, priority = "R0", "Operations", "P0"
        elif n == 9:
            phase, component, priority = "R4", "Forum", "P2"
        selections = {"Phase": phase, "Component": component, "Priority": priority}
        for name, value in selections.items():
            field = fields[name]
            option = next((v["id"] for v in field.get("options", []) if v["name"] == value), None)
            if not option:
                raise RuntimeError(f"Missing option {name}={value}; check Project fields.")
            changes.append((n, items[f"{BASE}/issues/{n}"], field["id"], "singleSelectOptionId", option, name, value))
        blocker = {1: "DEC-007", 2: "DEC-008", 4: "DEC-009"}.get(n)
        if blocker:
            changes.append((n, items[f"{BASE}/issues/{n}"], fields["Decision blocker"]["id"], "text", blocker, "Decision blocker", blocker))

    print(f"Planned field assignments: {len(changes)}")
    for n, _, _, _, _, name, value in changes:
        print(f"  #{n} {name} = {value}")
    if DRY_RUN:
        print("DRY RUN complete: one read-only GraphQL query; no mutations.")
        return

    # Small batches avoid excessive request bursts. Re-running rewrites the same
    # known values and does not duplicate Project items.
    for start in range(0, len(changes), 5):
        batch = changes[start:start + 5]
        clauses = []
        for j, (_, item, field, value_type, value, _, _) in enumerate(batch):
            inp = (
                f"projectId:{json.dumps(project['id'])},"
                f"itemId:{json.dumps(item)},fieldId:{json.dumps(field)},"
                f"value:{{{value_type}:{json.dumps(value)}}}"
            )
            clauses.append(
                f"m{j}:updateProjectV2ItemFieldValue(input:{{{inp}}})"
                "{projectV2Item{id}}"
            )
        graphql("mutation { " + " ".join(clauses) + " }")
        print(f"Applied {min(start + 5, len(changes))}/{len(changes)}")
        if start + 5 < len(changes):
            time.sleep(3)
    print(f"DONE: https://github.com/users/{PROJECT_OWNER}/projects/{PROJECT_NUMBER}")
    print("Verify field values in GitHub Project UI.")
    print("Status and Board/Table views have not been altered.")

if __name__ == "__main__":
    try:
        main()
    except (RuntimeError, KeyError, TypeError) as exc:
        print(f"ERROR: {exc}", file=sys.stderr)
        sys.exit(1)
