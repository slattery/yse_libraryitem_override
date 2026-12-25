<?php

declare(strict_types=1);

namespace Drupal\yse_libraryitem_override_test\Plugin\paragraphs\Behavior;

use Drupal\Core\Entity\Display\EntityViewDisplayInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\paragraphs\Attribute\ParagraphsBehavior;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\paragraphs\ParagraphInterface;
use Drupal\paragraphs\ParagraphsBehaviorBase;

/**
 * Prints the "style" setting of a paragraph in its HTML.
 */
#[ParagraphsBehavior(
  id: 'test_style',
  label: new TranslatableMarkup('Test style'),
)]
class TestStyle extends ParagraphsBehaviorBase {

  /**
   * {@inheritdoc}
   */
  public function buildBehaviorForm(ParagraphInterface $paragraph, array &$form, FormStateInterface $form_state) {
    $form['style'] = [
      '#type' => 'textfield',
      '#title' => 'Style',
      '#default_value' => $paragraph->getBehaviorSetting('test_style', 'style'),
    ];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function view(array &$build, Paragraph $paragraph, EntityViewDisplayInterface $display, $view_mode) {
    $style = $paragraph->getBehaviorSetting('test_style', 'style', 'none');
    $build['#attributes']['data-style'] = $paragraph->bundle() . '-' . $style;
  }

}
