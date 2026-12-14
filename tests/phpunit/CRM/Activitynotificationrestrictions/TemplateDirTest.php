<?php

use CRM_Activitynotificationrestrictions_ExtensionUtil as E;

/**
 * Checks the extension's templates folder is registered with Smarty.
 *
 * @group headless
 */
class CRM_Activitynotificationrestrictions_TemplateDirTest extends BaseHeadlessTest {

  /**
   * The templates folder is on Smarty's template path.
   */
  public function testTemplatesFolderIsOnSmartyTemplatePath(): void {
    $this->assertContains(
      $this->normalisePath(E::path('templates')),
      array_map([$this, 'normalisePath'], $this->getSmartyTemplateDirs())
    );
  }

  /**
   * The settings template resolves by name through the templates folder.
   */
  public function testSettingsTemplateRendersByName(): void {
    $smarty = CRM_Core_Smarty::singleton();
    $smarty->assign('form', [
      'restrict_email_recipient_groups' => ['html' => '<select id="groups-field"></select>'],
      'restrict_email_recipient_website_users' => ['html' => '<input id="website-users-field" />'],
    ]);

    $output = $smarty->fetch('Settings.tpl');

    $this->assertStringContainsString('<select id="groups-field"></select>', $output);
    $this->assertStringContainsString('<input id="website-users-field" />', $output);
  }

  /**
   * Returns Smarty's template folders, on Smarty 2 and on Smarty 3 or later.
   *
   * @return string[]
   *   The template folders.
   */
  private function getSmartyTemplateDirs(): array {
    $smarty = CRM_Core_Smarty::singleton();
    $isSmartyV2 = isset($smarty->_version) && version_compare($smarty->_version, 3, '<');

    return (array) ($isSmartyV2 ? $smarty->template_dir : $smarty->getTemplateDir());
  }

  /**
   * Normalises a folder path for comparison.
   *
   * @param string $path
   *   The folder path.
   *
   * @return string
   *   The path with forward slashes and no trailing slash.
   */
  private function normalisePath(string $path): string {
    return rtrim(str_replace(DIRECTORY_SEPARATOR, '/', $path), '/');
  }

}
