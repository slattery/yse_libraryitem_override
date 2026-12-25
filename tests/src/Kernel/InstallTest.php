<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_libraryitem_override\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests installing and uninstalling the module.
 */
#[Group('yse_libraryitem_override')]
#[RunTestsInSeparateProcesses]
class InstallTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user'];

  /**
   * Tests that the module installs and uninstalls.
   */
  public function testInstallUninstall(): void {
    $this->installEntitySchema('user');
    $this->installSchema('user', ['users_data']);

    $this->container->get('module_installer')->install(['yse_libraryitem_override']);
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('yse_libraryitem_override'));

    \Drupal::service('module_installer')->uninstall(['yse_libraryitem_override']);
    $this->assertFalse(\Drupal::moduleHandler()->moduleExists('yse_libraryitem_override'));
  }

}
