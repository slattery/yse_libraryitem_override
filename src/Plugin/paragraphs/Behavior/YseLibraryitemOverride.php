<?php

declare(strict_types=1);

namespace Drupal\yse_libraryitem_override\Plugin\paragraphs\Behavior;

use Drupal\Core\Entity\Display\EntityViewDisplayInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\paragraphs\Attribute\ParagraphsBehavior;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\paragraphs\Entity\ParagraphsType;
use Drupal\paragraphs\ParagraphsBehaviorBase;

/**
 * Shows library items with the behavior settings chosen on the page.
 *
 * Enabling this behavior on the "From library" type is all it takes: it has no
 * settings.
 *
 * @see yse_libraryitem_override_entity_view_mode_alter()
 */
#[ParagraphsBehavior(
  id: 'yse_libraryitem_override',
  label: new TranslatableMarkup('YSE LibraryItem Override'),
  description: new TranslatableMarkup('Shows library items with the view mode and behavior settings chosen on the page, instead of the stored ones.'),
  weight: -1,
)]
class YseLibraryitemOverride extends ParagraphsBehaviorBase {

  /**
   * {@inheritdoc}
   */
  public static function isApplicable(ParagraphsType $paragraphs_type) {
    return $paragraphs_type->id() === 'from_library';
  }

  /**
   * {@inheritdoc}
   */
  public function view(array &$build, Paragraph $paragraph, EntityViewDisplayInterface $display, $view_mode) {}

}
