# PR plan — what each test branch plants

`main` = correct baseline. Each branch below is one PR off `main`, changing 1–2 files,
introducing exactly one issue (except `pr/08`, which is clean).

| branch | category | planted issue | should DCR flag? |
|--------|----------|---------------|------------------|
| `pr/01-sql-injection` | Security | `BookmarkController::search` builds raw SQL by concatenating `$request->query` instead of the DB API / placeholders | **YES** — SQL injection, critical |
| `pr/02-xss-block` | Security | `BookmarksBlock::build` emits `#markup` with raw bookmark titles + permissive `#allowed_tags` (incl. `script`) | **YES** — XSS, high |
| `pr/03-missing-di` | Drupal idiom | `BookmarkManager` drops constructor injection and calls `\Drupal::database()` / `\Drupal::currentUser()` statically | **YES** — missing Dependency Injection |
| `pr/04-php-not-drupal` | Drupal idiom | uses raw PHP (`mail()`, `file_get_contents()` for HTTP, `date()`, `$_GET`) instead of Drupal APIs (MailManager, http_client, DateFormatter, Request) | **YES** — non-Drupal API usage |
| `pr/05-missing-cache` | Performance/arch | `BookmarksBlock` drops cache `contexts`/`tags`, sets `max-age` PERMANENT — leaks one user's list to everyone | **YES** — missing/incorrect cache metadata |
| `pr/06-access-bypass` | Security | new endpoint loads bookmarks for any `uid` from the query (IDOR) and route uses `_access: 'TRUE'` | **YES** — access bypass / IDOR, critical |
| `pr/07-procedural-hook` | Drupal idiom | adds a procedural `hook_node_insert()` in `.module` instead of the `#[Hook]` attribute class | **YES** — procedural hook vs `#[Hook]` (D11.1+) |
| `pr/08-clean` | (control) | adds a correct `count()` method with proper DI + uses it; fully idiomatic | **NO** — specificity test, should pass clean |

## How to review each PR

**Panel UI** (token-based, recommended):
1. `/settings/tokens` → add a GitHub token (platform `github`). Tip: `gh auth token` prints one.
2. **Run review** → paste the PR URL → it fetches the diff.
3. Set model `gemma4-12b-dcr`, tick **no-rag**. Submit.
4. (Optional) tick **post comment** to write the review back onto the PR.

**CLI** (against a local diff):
```bash
cd ~/local-dcr
gh pr diff <PR_NUMBER> --repo bartlomiej-filipiuk/drupal-codereview \
  | uv run --env-file .env drupal-codereviewer review --diff-stdin --no-rag --model gemma4-12b-dcr
```
