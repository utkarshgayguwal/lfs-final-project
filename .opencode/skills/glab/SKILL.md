---
name: glab
description: Use glab CLI to interact with GitLab - manage issues, merge requests, pipelines, and repo info
license: MIT
compatibility: opencode
metadata:
  audience: developers
  workflow: gitlab
---

# GitLab CLI Skill (glab)

## Purpose

This skill allows the AI agent to interact with GitLab repositories using the `glab` CLI tool.

The AI can:

* List open issues
* Show issue details
* List merge requests
* Show merge request details
* Monitor pipelines
* View job logs

This skill is intended for developer productivity workflows.

---

## Requirements

* `glab` must be installed
* User must be authenticated (`glab auth status`)
* Must be inside a git repository OR specify repo using `-R`

---

## Command Usage Rules

### Always prefer structured output parsing.

If structured output is unavailable, parse text output carefully.

---

## Capabilities

### 1. List Open Issues

Command:

```
glab issue list
```

AI should extract:

* issue_id
* title
* status

Example formatted output:

```
ISSUE LIST
----------
#45 Fix login bug (opened)
#46 Improve dashboard (opened)
```

---

### 2. Show Issue Details

Command:

```
glab issue view <issue_id>
```

AI should extract:

* title
* description
* author
* labels
* status

---

### 3. List Open Merge Requests

Command:

```
glab mr list
```

Extract:

* mr_id
* title
* status
* branch

Formatted output:

```
MERGE REQUESTS
--------------
!12 Add authentication
!13 Fix payment bug
```

---

### 4. Show Merge Request Details

Command:

```
glab mr view <mr_id>
```

Extract:

* title
* author
* source branch
* target branch
* pipeline status

---

### 5. View Pipelines

Command:

```
glab pipeline list
```

Extract:

* pipeline_id
* status
* branch

---

### 6. View Pipeline Logs

Command:

```
glab job trace <job_id>
```

---

## AI Behaviour Rules

* Never assume issue IDs
* Always ask user if ambiguity exists
* Prefer most recent issues first
* Summarize long descriptions
* Highlight failed pipelines
* Do not modify repository without confirmation

---

## Example Tasks AI Should Handle

* "Show open issues"
* "What merge requests are pending?"
* "Why did pipeline fail?"
* "Show details of issue 45"
* "List all MRs related to auth"

---

## Error Handling

If command fails:

* Check authentication: `glab auth status`
* Check repo context
* Ask user for repo name

---

## Security

* Never print tokens
* Do not run destructive commands automatically

---

## Future Extensions

* Create issue
* Create MR
* Auto-assign reviewers
* CI auto-debug
* Release automation
