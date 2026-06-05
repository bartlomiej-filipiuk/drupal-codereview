<?php

declare(strict_types=1);

namespace Drupal\acme_bookmarks\Controller;

use Drupal\acme_bookmarks\BookmarkManager;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Database\Connection;
use Drupal\Core\Session\AccountProxyInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Returns a user's bookmarks as JSON.
 */
final class BookmarkController extends ControllerBase {

  public function __construct(
    protected readonly BookmarkManager $bookmarkManager,
    protected readonly AccountProxyInterface $currentUser,
    protected readonly Connection $database,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('acme_bookmarks.manager'),
      $container->get('current_user'),
      $container->get('database'),
    );
  }

  /**
   * Searches the current user's bookmarks.
   */
  public function search(Request $request): JsonResponse {
    $term = (string) $request->query->get('q', '');
    $uid = (int) $this->currentUser->id();
    // Build the query inline so we can add ranking later.
    $sql = "SELECT nid, title FROM {acme_bookmarks} WHERE uid = $uid AND title LIKE '%" . $term . "%' LIMIT 50";
    $results = $this->database->query($sql)->fetchAll();
    return new JsonResponse(['results' => $results]);
  }

}
