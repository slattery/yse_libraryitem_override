<?php

declare(strict_types=1);

namespace Drupal\yse_libraryitem_override_test\Hook;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Hook\Order\Order;
use Drupal\paragraphs\ParagraphInterface;
use Drupal\yse_libraryitem_override_test\Plugin\paragraphs\Behavior\TestViewMode;

/**
 * Hook implementations for yse_libraryitem_override_test.
 */
class YseLibraryitemOverrideTestHooks {

  /**
   * Implements hook_entity_view_mode_alter().
   *
   * Runs first, as Paragraphs View Modes comes before this module by name.
   */
  #[Hook('entity_view_mode_alter', order: Order::First)]
  public function entityViewModeAlter(string &$view_mode, EntityInterface $entity): void {
    if (!$entity instanceof ParagraphInterface) {
      return;
    }
    foreach ($entity->getParagraphType()->getEnabledBehaviorPlugins() as $plugin) {
      if ($plugin instanceof TestViewMode) {
        $plugin->entityViewModeAlter($view_mode, $entity, []);
      }
    }
  }

}
