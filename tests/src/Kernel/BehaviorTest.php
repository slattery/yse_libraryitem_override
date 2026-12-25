<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_libraryitem_override\Kernel;

use Drupal\Core\Entity\Entity\EntityFormDisplay;
use Drupal\Core\Form\FormState;
use Drupal\paragraphs\Entity\ParagraphsType;
use Drupal\paragraphs\ParagraphInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the behavior in the configuration and in the page form.
 */
#[Group('yse_libraryitem_override')]
#[RunTestsInSeparateProcesses]
class BehaviorTest extends OverrideTestBase {

  /**
   * Tests that the behavior is only offered for the "From library" type.
   */
  public function testApplicableTypes(): void {
    $manager = \Drupal::service('plugin.manager.paragraphs.behavior');
    $this->assertArrayHasKey('yse_libraryitem_override', $manager->getApplicableDefinitions(ParagraphsType::load('from_library')));
    $this->assertArrayNotHasKey('yse_libraryitem_override', $manager->getApplicableDefinitions(ParagraphsType::load('text')));
  }

  /**
   * Tests that configuration saved by version 1 is still valid.
   */
  public function testOldConfiguration(): void {
    $type = ParagraphsType::load('from_library');
    $type->set('behavior_plugins', [
      'yse_libraryitem_override' => ['enabled' => TRUE, 'override_behavior' => FALSE],
    ]);
    // This fails if the configuration does not match the schema.
    $type->save();
    $this->assertArrayHasKey('yse_libraryitem_override', ParagraphsType::load('from_library')->getEnabledBehaviorPlugins());
  }

  /**
   * Tests that a page saved with the form keeps its other behavior settings.
   */
  public function testPageForm(): void {
    EntityFormDisplay::create([
      'targetEntityType' => 'node',
      'bundle' => 'page',
      'mode' => 'default',
      'status' => TRUE,
    ])->setComponent('field_paragraphs', ['type' => 'paragraphs'])->save();
    $item = $this->createLibraryItem([]);
    $page = $this->createPage([$this->createFromLibrary($item, ['test_style' => ['style' => 'local']])]);
    $this->resetEntities();

    $manager = \Drupal::entityTypeManager();
    $form_object = $manager->getFormObject('node', 'default');
    $form_object->setEntity($manager->getStorage('node')->load($page->id()));
    $form_state = (new FormState())->setValues([
      'title' => [['value' => 'New title']],
      'field_paragraphs' => [['behavior_plugins' => ['test_style' => ['style' => 'changed']]]],
      'op' => 'Save',
    ]);
    \Drupal::formBuilder()->submitForm($form_object, $form_state);
    $this->assertSame([], $form_state->getErrors());

    $this->resetEntities();
    $page = $manager->getStorage('node')->load($page->id());
    $this->assertSame('New title', $page->label());
    $paragraph = $page->get('field_paragraphs')->entity;
    $this->assertInstanceOf(ParagraphInterface::class, $paragraph);
    $settings = $paragraph->getAllBehaviorSettings();
    $this->assertSame(['style' => 'changed'], $settings['test_style']);
    $this->assertSame(['from_library-changed', 'text-changed'], $this->getStyles($this->renderEntity($page)));
  }

}
