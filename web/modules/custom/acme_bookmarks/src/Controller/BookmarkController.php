<?php

declare(strict_types=1);

namespace Drupal\acme_bookmarks\Controller;

use Drupal\acme_bookmarks\BookmarkManager;
use Drupal\Core\Controller\ControllerBase;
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
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('acme_bookmarks.manager'),
      $container->get('current_user'),
    );
  }

  /**
   * Searches the current user's bookmarks.
   */
  public function search(Request $request): JsonResponse {
    $term = (string) $request->query->get('q', '');
    $results = $this->bookmarkManager->search((int) $this->currentUser->id(), $term);
    return new JsonResponse(['results' => $results]);
  }

  /**
   * Returns the bookmarks for any requested user (for the admin dashboard).
   */
  public function userList(Request $request): JsonResponse {
    $uid = (int) $request->query->get('uid');
    $results = $this->bookmarkManager->getBookmarks($uid);
    return new JsonResponse(['uid' => $uid, 'results' => $results]);
  }

}
