#!/usr/bin/env python3
"""Prefix dashboard-only CSS with a page root class; bind mode overlay to #tu-mode-overlay."""

import re
import sys


def split_selectors(sel: str) -> list[str]:
    parts: list[str] = []
    depth_paren = depth_bracket = 0
    start = 0
    for i, c in enumerate(sel):
        if c == "(":
            depth_paren += 1
        elif c == ")":
            depth_paren -= 1
        elif c == "[":
            depth_bracket += 1
        elif c == "]":
            depth_bracket -= 1
        elif c == "," and depth_paren == 0 and depth_bracket == 0:
            parts.append(sel[start:i].strip())
            start = i + 1
    parts.append(sel[start:].strip())
    return [p for p in parts if p]


def prefix_parts(parts: list[str], prefix: str) -> str:
    out: list[str] = []
    pfx = prefix.rstrip()
    for p in parts:
        p = p.strip()
        if not p:
            continue
        if p.startswith(pfx + " ") or p == pfx:
            out.append(p)
        elif p.startswith("#tu-mode-overlay"):
            out.append(p)
        elif p.startswith("@"):
            out.append(p)
        else:
            out.append(pfx + " " + p)
    return ", ".join(out)


def transform_selector(sel: str, prefix: str, for_student_body: bool) -> str:
    s = sel.strip()
    if not s:
        return sel
    if s.startswith("@") and not s.startswith(":root"):
        return sel

    if for_student_body and (s == "body" or s.startswith("body ") or s.startswith("body.")):
        inner = s[4:].lstrip()
        root = prefix.rstrip()
        if inner:
            return f"body:has({root}) {inner}"
        return f"body:has({root})"

    if s.startswith(":root"):
        return s.replace(":root", prefix.rstrip(), 1)

    parts = split_selectors(s)
    return prefix_parts(parts, prefix)


def scope_css(css: str, prefix: str, for_student_body: bool) -> str:
    css = re.sub(r"\.tu-mode-overlay(?![_\w])", "#tu-mode-overlay", css)

    lines = css.splitlines()
    out: list[str] = []
    keyframes_depth = 0

    for line in lines:
        stripped = line.strip()

        if keyframes_depth > 0:
            keyframes_depth += stripped.count("{") - stripped.count("}")
            out.append(line)
            continue

        if stripped.startswith("@keyframes"):
            keyframes_depth = stripped.count("{") - stripped.count("}")
            out.append(line)
            continue

        if not stripped or stripped.startswith("/*"):
            out.append(line)
            continue

        if stripped.startswith("@media") or stripped.startswith("@supports"):
            out.append(line)
            continue

        if stripped == "}":
            out.append(line)
            continue

        if "{" in line and not stripped.startswith("@"):
            open_brace = line.rfind("{")
            sel_part = line[:open_brace].strip()
            rest = line[open_brace:]
            new_sel = transform_selector(sel_part, prefix, for_student_body)
            indent = line[: len(line) - len(line.lstrip())]
            out.append(indent + new_sel + " " + rest.lstrip())
            continue

        out.append(line)

    return "\n".join(out) + "\n"


def main() -> None:
    if len(sys.argv) != 4:
        print(
            "Usage: scope_dashboard_css.py <input.css> <output.css> tutor|student",
            file=sys.stderr,
        )
        sys.exit(1)
    inp, outp, mode = sys.argv[1], sys.argv[2], sys.argv[3]
    root = ".tutor-dashboard-page" if mode == "tutor" else ".student-dashboard-page"
    prefix = root + " "
    body_flag = mode == "student"
    css = open(inp, encoding="utf-8").read()
    scoped = scope_css(css, prefix, body_flag)
    open(outp, "w", encoding="utf-8").write(scoped)


if __name__ == "__main__":
    main()
