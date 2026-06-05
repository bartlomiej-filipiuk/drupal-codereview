# drupal-codereview — testbed for DCR

A small, realistic **Drupal 11** custom module (`acme_bookmarks`) used as a test bed for
the [Drupal CodeReviewer](https://github.com/) AI agent.

- **`main`** holds a *correct, idiomatic* baseline (DI, `#[Hook]`, cache metadata,
  DB API with placeholders, `t()`, access checks).
- Each **pull request** introduces **one** realistic problem — a security vuln or a
  non-idiomatic Drupal pattern — so we can verify the reviewer flags it (and stays quiet
  on the clean PR).

## The module: `acme_bookmarks`

Lets a user bookmark nodes and view/search them.

| file | role |
|------|------|
| `BookmarkManager.php` | service (DI: db, current_user, cache, time) |
| `Controller/BookmarkController.php` | JSON search endpoint (DI via `create()`) |
| `Plugin/Block/BookmarksBlock.php` | block listing bookmarks (cache metadata) |
| `Form/BookmarkSettingsForm.php` | config form |
| `Hook/BookmarkHooks.php` | `#[Hook]` node_delete cleanup |
| `acme_bookmarks.install` | `{acme_bookmarks}` table schema |

## Test PRs

See [`PR_PLAN.md`](PR_PLAN.md) for the list of branches and the bug each one plants.

> ⚠️ This code is intentionally a **testbed**. Branches under `pr/*` contain deliberate
> security vulnerabilities and anti-patterns. **Do not deploy.**
