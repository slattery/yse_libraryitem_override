<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_libraryitem_override\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests library items with the Paragraphs View Modes behavior.
 */
#[Group('yse_libraryitem_override')]
#[RunTestsInSeparateProcesses]
class ViewModeTest extends OverrideTestBase {

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->enableBehaviors('from_library', ['paragraphs_viewmode_behavior', 'yse_libraryitem_override']);
  }

  /**
   * Tests that the view mode chosen on the page is used.
   */
  public function testLocalViewMode(): void {
    $item = $this->createLibraryItem(['paragraphs_viewmode_behavior' => ['view_mode' => 'stored']]);
    $page = $this->createPage([$this->createFromLibrary($item, ['paragraphs_viewmode_behavior' => ['view_mode' => 'local']])]);
    $this->resetEntities();
    $html = $this->renderEntity($page);
    $this->assertSame(['local'], $this->getViewModes($html, 'from-library'));
    $this->assertSame(['local'], $this->getViewModes($html, 'text'));
  }

  /**
   * Tests a page that does not choose a view mode.
   */
  public function testNoLocalViewMode(): void {
    $item = $this->createLibraryItem(['paragraphs_viewmode_behavior' => ['view_mode' => 'stored']]);
    $page = $this->createPage([$this->createFromLibrary($item, [])]);
    $this->resetEntities();
    $html = $this->renderEntity($page);
    $this->assertSame(['stored'], $this->getViewModes($html, 'from-library'));
    $this->assertSame(['default'], $this->getViewModes($html, 'text'));
  }

}
