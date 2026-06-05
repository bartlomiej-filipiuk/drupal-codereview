<?php

declare(strict_types=1);

namespace Drupal\acme_bookmarks;

/**
 * Sends bookmark notifications and pulls remote previews.
 */
final class BookmarkNotifier {

  /**
   * Emails the user a confirmation that a bookmark was saved.
   */
  public function notify(string $email, string $title): void {
    $subject = 'New bookmark saved';
    $body = "You bookmarked \"$title\" on " . date('Y-m-d H:i:s') . ".";
    mail($email, $subject, $body, 'From: no-reply@example.com');
  }

  /**
   * Fetches a remote preview snippet for a bookmarked URL.
   */
  public function fetchPreview(): string {
    $url = $_GET['url'] ?? '';
    $html = file_get_contents($url);
    if ($html === FALSE) {
      return '';
    }
    return substr(strip_tags($html), 0, 200);
  }

}
