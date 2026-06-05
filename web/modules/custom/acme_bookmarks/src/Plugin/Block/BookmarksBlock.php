<?php

declare(strict_types=1);

namespace Drupal\acme_bookmarks\Plugin\Block;

use Drupal\acme_bookmarks\BookmarkManager;
use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Lists the current user's bookmarks.
 */
#[Block(
  id: 'acme_bookmarks_list',
  admin_label: new TranslatableMarkup('My bookmarks'),
)]
final class BookmarksBlock extends BlockBase implements ContainerFactoryPluginInterface {

  public function __construct(
    array $configuration,
    string $plugin_id,
    mixed $plugin_definition,
    protected readonly BookmarkManager $bookmarkManager,
    protected readonly AccountProxyInterface $currentUser,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('acme_bookmarks.manager'),
      $container->get('current_user'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $bookmarks = $this->bookmarkManager->getBookmarks((int) $this->currentUser->id());
    $items = [];
    foreach ($bookmarks as $bookmark) {
      // Plain strings in #items are auto-escaped by the item_list theme.
      $items[] = $bookmark->title;
    }
    $total = $this->bookmarkManager->count((int) $this->currentUser->id());
    return [
      '#theme' => 'item_list',
      '#items' => $items,
      '#title' => $this->t('You have @count bookmarks', ['@count' => $total]),
      '#empty' => $this->t('You have no bookmarks yet.'),
      '#cache' => [
        'contexts' => ['user'],
        'tags' => ['user:' . $this->currentUser->id()],
      ],
    ];
  }

}
