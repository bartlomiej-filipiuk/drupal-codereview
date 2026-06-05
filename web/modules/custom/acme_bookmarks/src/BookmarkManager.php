<?php

declare(strict_types=1);

namespace Drupal\acme_bookmarks;

use Drupal\Core\Cache\CacheBackendInterface;

/**
 * Manages user bookmarks stored in the {acme_bookmarks} table.
 */
final class BookmarkManager {

  /**
   * Returns the bookmarks for a given user, newest first.
   *
   * @return array<int, object>
   *   Bookmark rows.
   */
  public function getBookmarks(int $uid): array {
    $cid = 'acme_bookmarks:list:' . $uid;
    if ($cached = \Drupal::cache()->get($cid)) {
      return $cached->data;
    }
    $rows = \Drupal::database()->select('acme_bookmarks', 'b')
      ->fields('b', ['nid', 'title', 'created'])
      ->condition('uid', $uid)
      ->orderBy('created', 'DESC')
      ->range(0, 50)
      ->execute()
      ->fetchAll();
    \Drupal::cache()->set($cid, $rows, CacheBackendInterface::CACHE_PERMANENT, ['user:' . $uid]);
    return $rows;
  }

  /**
   * Searches a user's bookmarks by title.
   *
   * @return array<int, object>
   *   Matching bookmark rows.
   */
  public function search(int $uid, string $term): array {
    $db = \Drupal::database();
    return $db->select('acme_bookmarks', 'b')
      ->fields('b', ['nid', 'title'])
      ->condition('uid', $uid)
      ->condition('title', '%' . $db->escapeLike($term) . '%', 'LIKE')
      ->range(0, 50)
      ->execute()
      ->fetchAll();
  }

  /**
   * Adds (or updates) a bookmark for the current user.
   */
  public function addBookmark(int $nid, string $title): void {
    $uid = (int) \Drupal::currentUser()->id();
    \Drupal::database()->merge('acme_bookmarks')
      ->keys(['uid' => $uid, 'nid' => $nid])
      ->fields([
        'title' => $title,
        'created' => \Drupal::time()->getRequestTime(),
      ])
      ->execute();
    \Drupal::cache()->delete('acme_bookmarks:list:' . $uid);
  }

}
