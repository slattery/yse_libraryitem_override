<?php

declare(strict_types=1);

namespace Drupal\yse_libraryitem_override\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * Hook implementations for yse_libraryitem_override.
 */
class YseLibraryitemOverrideHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name !== 'help.page.yse_libraryitem_override') {
      return NULL;
    }
    $topic = Url::fromRoute('help.help_topic', ['id' => 'yse_libraryitem_override.library_items']);
    return '<h2>' . $this->t('About') . '</h2>'
      . '<p>' . $this->t('The YSE LibraryItem Override module shows library items with the behavior settings chosen on the page, instead of the ones stored in the library. See <a href=":topic">Changing how a library item looks on a page</a> for details.', [':topic' => $topic->toString()]) . '</p>';
  }

}
