<?php

declare(strict_types=1);

namespace Drupal\acme_bookmarks;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Cache\CacheBackendInterface;
use Drupal\Core\Database\Connection;
use Drupal\Core\Session\AccountProxyInterface;

/**
 * Manages user bookmarks stored in the {acme_bookmarks} table.
 */
final class BookmarkManager {

  public function __construct(
    protected readonly Connection $database,
    protected readonly AccountProxyInterface $currentUser,
    protected readonly CacheBackendInterface $cache,
    protected readonly TimeInterface $time,
  ) {}

  /**
   * Returns the bookmarks for a given user, newest first.
   *
   * @return array<int, object>
   *   Bookmark rows.
   */
  public function getBookmarks(int $uid): array {
    $cid = 'acme_bookmarks:list:' . $uid;
    if ($cached = $this->cache->get($cid)) {
      return $cached->data;
    }
    $rows = $this->database->select('acme_bookmarks', 'b')
      ->fields('b', ['nid', 'title', 'created'])
      ->condition('uid', $uid)
      ->orderBy('created', 'DESC')
      ->range(0, 50)
      ->execute()
      ->fetchAll();
    $this->cache->set($cid, $rows, CacheBackendInterface::CACHE_PERMANENT, ['user:' . $uid]);
    return $rows;
  }

  /**
   * Searches a user's bookmarks by title.
   *
   * @return array<int, object>
   *   Matching bookmark rows.
   */
  public function search(int $uid, string $term): array {
    return $this->database->select('acme_bookmarks', 'b')
      ->fields('b', ['nid', 'title'])
      ->condition('uid', $uid)
      ->condition('title', '%' . $this->database->escapeLike($term) . '%', 'LIKE')
      ->range(0, 50)
      ->execute()
      ->fetchAll();
  }

  /**
   * Counts how many bookmarks a user has.
   */
  public function count(int $uid): int {
    return (int) $this->database->select('acme_bookmarks', 'b')
      ->condition('uid', $uid)
      ->countQuery()
      ->execute()
      ->fetchField();
  }

  /**
   * Adds (or updates) a bookmark for the current user.
   */
  public function addBookmark(int $nid, string $title): void {
    $uid = (int) $this->currentUser->id();
    $this->database->merge('acme_bookmarks')
      ->keys(['uid' => $uid, 'nid' => $nid])
      ->fields([
        'title' => $title,
        'created' => $this->time->getRequestTime(),
      ])
      ->execute();
    $this->cache->delete('acme_bookmarks:list:' . $uid);
  }

}
