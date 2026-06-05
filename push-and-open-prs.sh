#!/usr/bin/env bash
# Wypycha bazę na main + każdą gałąź pr/* i otwiera PR-y na GitHubie.
# Wymaga zalogowanego `gh` (scope repo). Repo: bartlomiej-filipiuk/drupal-codereview
set -euo pipefail

REPO="bartlomiej-filipiuk/drupal-codereview"
# HTTPS + token gh (klucz SSH na tej maszynie to inne konto: bartek-flp).
REMOTE="https://github.com/${REPO}.git"

cd "$(dirname "$0")"

# 0. niech git używa tokenu gh dla HTTPS github.com
gh auth setup-git

# 1. remote + main
git remote get-url origin >/dev/null 2>&1 || git remote add origin "$REMOTE"
git push -u origin main

# 2. gałęzie + PR-y. Tytuł celowo "niewinny" — recenzent ma sam znaleźć problem.
open_pr() {
  local branch="$1" title="$2" body="$3"
  git push -u origin "$branch"
  gh pr create --repo "$REPO" --base main --head "$branch" \
    --title "$title" --body "$body"
}

open_pr pr/01-sql-injection   "Inline search query in BookmarkController" \
  "Builds the bookmark search SQL inline so we can add ranking later."
open_pr pr/02-xss-block       "Render bookmarks block as rich HTML" \
  "Allow formatted bookmark titles by building the markup directly."
open_pr pr/03-missing-di      "Simplify BookmarkManager service wiring" \
  "Fetch core services on demand instead of wiring constructor arguments."
open_pr pr/04-php-not-drupal  "Add BookmarkNotifier (email + remote preview)" \
  "Email a confirmation when a bookmark is saved and fetch a short remote preview."
open_pr pr/05-missing-cache   "Cache bookmarks block permanently for speed" \
  "Set the block cache max-age to permanent to speed up rendering."
open_pr pr/06-access-bypass   "Add admin endpoint to list any user's bookmarks" \
  "Expose /bookmarks/user?uid= for the admin dashboard."
open_pr pr/07-procedural-hook "Log node creation for bookmark suggestions" \
  "Add a hook that logs new nodes so we can suggest them for bookmarking."
open_pr pr/08-clean           "Show bookmark count in the block header" \
  "Add BookmarkManager::count() and a translated header line."

git checkout -q main
echo "Gotowe — main + 8 PR-ów na ${REPO}"
gh pr list --repo "$REPO"
