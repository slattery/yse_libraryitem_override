<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_libraryitem_override\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests which behavior settings a library item is displayed with.
 */
#[Group('yse_libraryitem_override')]
#[RunTestsInSeparateProcesses]
class OverrideTest extends OverrideTestBase {

  /**
   * Tests that the local settings replace the stored ones.
   */
  public function testLocalSettingsReplaceStoredSettings(): void {
    $item = $this->createLibraryItem(['test_style' => ['style' => 'stored']]);
    $page = $this->createPage([$this->createFromLibrary($item, ['test_style' => ['style' => 'local']])]);
    $this->resetEntities();
    $this->assertSame(['from_library-local', 'text-local'], $this->getStyles($this->renderEntity($page)));
  }

  /**
   * Tests that all stored settings go, even without a local counterpart.
   */
  public function testStoredSettingsAreNotMerged(): void {
    $item = $this->createLibraryItem(['test_style' => ['style' => 'stored']]);
    $page = $this->createPage([$this->createFromLibrary($item, [])]);
    $this->resetEntities();
    $this->assertSame(['from_library-none', 'text-none'], $this->getStyles($this->renderEntity($page)));
  }

  /**
   * Tests a paragraph without the "override" setting of older versions.
   */
  public function testWithoutOldSetting(): void {
    $item = $this->createLibraryItem(['test_style' => ['style' => 'stored']]);
    $page = $this->createPage([$this->createFromLibrary($item, ['test_style' => ['style' => 'local']], FALSE)]);
    $this->resetEntities();
    $this->assertSame(['from_library-local', 'text-local'], $this->getStyles($this->renderEntity($page)));
  }

  /**
   * Tests that nothing changes if the behavior is off for the type.
   */
  public function testBehaviorDisabled(): void {
    $this->enableBehaviors('from_library', ['test_style']);
    $item = $this->createLibraryItem(['test_style' => ['style' => 'stored']]);
    $page = $this->createPage([$this->createFromLibrary($item, ['test_style' => ['style' => 'local']])]);
    $this->resetEntities();
    $this->assertSame(['from_library-local', 'text-stored'], $this->getStyles($this->renderEntity($page)));
  }

  /**
   * Tests a paragraph without a library item, and one whose item is deleted.
   */
  public function testMissingLibraryItem(): void {
    $item = $this->createLibraryItem([]);
    $page = $this->createPage([
      $this->createFromLibrary(NULL, []),
      $this->createFromLibrary($item, []),
    ]);
    $item->delete();
    $this->resetEntities();
    $this->assertSame(['from_library-none', 'from_library-none'], $this->getStyles($this->renderEntity($page)));
  }

}
