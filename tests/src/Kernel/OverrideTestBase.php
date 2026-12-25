<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_libraryitem_override\Kernel;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\node\NodeInterface;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\paragraphs\Entity\ParagraphsType;
use Drupal\paragraphs\ParagraphInterface;
use Drupal\paragraphs_library\Entity\LibraryItem;
use Drupal\paragraphs_library\LibraryItemInterface;
use Drupal\Tests\user\Traits\UserCreationTrait;

/**
 * Sets up pages that show library items.
 */
abstract class OverrideTestBase extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'file',
    'filter',
    'text',
    'node',
    'views',
    'entity_reference_revisions',
    'paragraphs',
    'paragraphs_library',
    'yse_libraryitem_override',
    'yse_libraryitem_override_test',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    foreach (['user', 'node', 'paragraph', 'paragraphs_library_item'] as $type) {
      $this->installEntitySchema($type);
    }
    $this->installSchema('node', ['node_access']);
    $this->installConfig(['system', 'node', 'filter', 'paragraphs_library']);

    NodeType::create(['type' => 'page', 'name' => 'Page'])->save();
    ParagraphsType::create(['id' => 'text', 'label' => 'Text'])->save();
    $this->enableBehaviors('text', ['test_style', 'paragraphs_viewmode_behavior']);
    $this->enableBehaviors('from_library', ['test_style', 'yse_libraryitem_override']);

    FieldStorageConfig::create([
      'entity_type' => 'node',
      'field_name' => 'field_paragraphs',
      'type' => 'entity_reference_revisions',
      'cardinality' => -1,
      'settings' => ['target_type' => 'paragraph'],
    ])->save();
    FieldConfig::create([
      'entity_type' => 'node',
      'bundle' => 'page',
      'field_name' => 'field_paragraphs',
    ])->save();
    EntityViewDisplay::create([
      'targetEntityType' => 'node',
      'bundle' => 'page',
      'mode' => 'default',
      'status' => TRUE,
    ])->setComponent('field_paragraphs', [
      'type' => 'entity_reference_revisions_entity_view',
      'settings' => ['view_mode' => 'default'],
    ])->save();

    $this->setUpCurrentUser([], [], TRUE);
  }

  /**
   * Enables behaviors on a paragraph type, and disables all others.
   */
  protected function enableBehaviors(string $type, array $plugin_ids): void {
    $paragraph_type = ParagraphsType::load($type);
    $paragraph_type->set('behavior_plugins', array_fill_keys($plugin_ids, ['enabled' => TRUE]));
    $paragraph_type->save();
  }

  /**
   * Creates a library item that holds a text paragraph.
   */
  protected function createLibraryItem(array $settings): LibraryItemInterface {
    $paragraph = Paragraph::create(['type' => 'text']);
    $paragraph->setAllBehaviorSettings($settings);
    $item = LibraryItem::create([
      'label' => 'Library item',
      'status' => 1,
      'paragraphs' => $paragraph,
    ]);
    $item->save();
    return $item;
  }

  /**
   * Creates a paragraph that shows a library item, without saving it.
   */
  protected function createFromLibrary(?LibraryItemInterface $item, array $settings, bool $override = TRUE): ParagraphInterface {
    $paragraph = Paragraph::create([
      'type' => 'from_library',
      'field_reusable_paragraph' => $item,
    ]);
    if ($override) {
      $settings['yse_libraryitem_override'] = ['override_behavior' => '1'];
    }
    $paragraph->setAllBehaviorSettings($settings);
    return $paragraph;
  }

  /**
   * Creates a page with paragraphs.
   */
  protected function createPage(array $paragraphs): NodeInterface {
    $node = Node::create([
      'type' => 'page',
      'title' => 'Page',
      'status' => 1,
      'field_paragraphs' => $paragraphs,
    ]);
    $node->save();
    return $node;
  }

  /**
   * Forgets loaded entities, as at the start of a new request.
   */
  protected function resetEntities(): void {
    foreach (['node', 'paragraph', 'paragraphs_library_item'] as $type) {
      \Drupal::entityTypeManager()->getStorage($type)->resetCache();
    }
  }

  /**
   * Renders an entity and returns the HTML.
   */
  protected function renderEntity(ContentEntityInterface $entity): string {
    $manager = \Drupal::entityTypeManager();
    $entity = $manager->getStorage($entity->getEntityTypeId())->load($entity->id());
    $build = $manager->getViewBuilder($entity->getEntityTypeId())->view($entity, 'default');
    return (string) \Drupal::service('renderer')->renderRoot($build);
  }

  /**
   * Returns the styles in the HTML, in order.
   */
  protected function getStyles(string $html): array {
    preg_match_all('/data-style="([^"]*)"/', $html, $matches);
    return $matches[1];
  }

  /**
   * Returns the view modes of the text paragraphs in the HTML, in order.
   */
  protected function getViewModes(string $html, string $type): array {
    preg_match_all('/paragraph--type--' . $type . ' paragraph--view-mode--([\w-]+)/', $html, $matches);
    return $matches[1];
  }

}
