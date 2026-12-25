<?php

declare(strict_types=1);

namespace Drupal\yse_libraryitem_override_test\Plugin\paragraphs\Behavior;

use Drupal\Core\Entity\Display\EntityViewDisplayInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\paragraphs\Attribute\ParagraphsBehavior;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\paragraphs\ParagraphInterface;
use Drupal\paragraphs\ParagraphsBehaviorBase;

/**
 * Stands in for the behavior of the Paragraphs View Modes module.
 *
 * It has the same ID, method and arguments as version 8.x-1.2.
 */
#[ParagraphsBehavior(
  id: 'paragraphs_viewmode_behavior',
  label: new TranslatableMarkup('Test view mode'),
)]
class TestViewMode extends ParagraphsBehaviorBase {

  /**
   * {@inheritdoc}
   */
  public function view(array &$build, Paragraph $paragraph, EntityViewDisplayInterface $display, $view_mode) {}

  /**
   * Replaces the default view mode with the one chosen for the paragraph.
   */
  public function entityViewModeAlter(string &$view_mode, ParagraphInterface $paragraph, array $context): void {
    if ($view_mode === 'default') {
      $view_mode = $paragraph->getBehaviorSetting($this->pluginId, 'view_mode', 'default');
    }
  }

}
