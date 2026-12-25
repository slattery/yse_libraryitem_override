<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_libraryitem_override\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests library items that are displayed more than once in a request.
 */
#[Group('yse_libraryitem_override')]
#[RunTestsInSeparateProcesses]
class SharedItemTest extends OverrideTestBase {

  /**
   * Tests a library item that is used twice on a page.
   *
   * Known limitation: both copies get the settings of the last one, because
   * they share one stored paragraph.
   */
  public function testSameItemTwice(): void {
    $item = $this->createLibraryItem(['test_style' => ['style' => 'stored']]);
    $page = $this->createPage([
      $this->createFromLibrary($item, ['test_style' => ['style' => 'one']]),
      $this->createFromLibrary($item, ['test_style' => ['style' => 'two']]),
    ]);
    $this->resetEntities();
    $this->assertSame(
      ['from_library-one', 'text-two', 'from_library-two', 'text-two'],
      $this->getStyles($this->renderEntity($page)),
    );
  }

  /**
   * Tests the library item itself, after a page has shown it.
   *
   * Known limitation: it keeps the settings of the page until the end of the
   * request. The stored settings do not change.
   */
  public function testLibraryItemAfterDisplay(): void {
    $item = $this->createLibraryItem(['test_style' => ['style' => 'stored']]);
    $page = $this->createPage([$this->createFromLibrary($item, ['test_style' => ['style' => 'local']])]);
    $this->resetEntities();
    $this->renderEntity($page);
    $this->assertSame(['text-local'], $this->getStyles($this->renderEntity($item)));

    $this->resetEntities();
    $this->assertSame(['text-stored'], $this->getStyles($this->renderEntity($item)));
  }

}
