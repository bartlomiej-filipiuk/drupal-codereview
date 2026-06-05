<?php

declare(strict_types=1);

namespace Drupal\acme_bookmarks\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configures Acme Bookmarks settings.
 */
final class BookmarkSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['acme_bookmarks.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'acme_bookmarks_settings';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config('acme_bookmarks.settings');
    $form['max_bookmarks'] = [
      '#type' => 'number',
      '#title' => $this->t('Maximum bookmarks per user'),
      '#default_value' => $config->get('max_bookmarks') ?? 50,
      '#min' => 1,
    ];
    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('acme_bookmarks.settings')
      ->set('max_bookmarks', (int) $form_state->getValue('max_bookmarks'))
      ->save();
    parent::submitForm($form, $form_state);
  }

}
