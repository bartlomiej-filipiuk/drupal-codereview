<?php

declare(strict_types=1);

namespace Drupal\acme_bookmarks\Hook;

use Drupal\Core\Database\Connection;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\node\NodeInterface;

/**
 * Hook implementations for Acme Bookmarks (Drupal 11.1+ OOP hooks).
 */
final class BookmarkHooks {

  public function __construct(
    protected readonly Connection $database,
  ) {}

  /**
   * Implements hook_node_delete().
   *
   * Removes bookmarks that point at a node being deleted.
   */
  #[Hook('node_delete')]
  public function nodeDelete(NodeInterface $node): void {
    $this->database->delete('acme_bookmarks')
      ->condition('nid', $node->id())
      ->execute();
  }

}
