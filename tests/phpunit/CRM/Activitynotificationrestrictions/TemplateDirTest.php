<?php

use CRM_Activitynotificationrestrictions_ExtensionUtil as E;

/**
 * Checks the extension's templates are registered with Smarty and rendered.
 *
 * @group headless
 */
class CRM_Activitynotificationrestrictions_TemplateDirTest extends BaseHeadlessTest {

  /**
   * Whether a test pushed a Smarty variable scope that tearDown must pop.
   *
   * @var bool
   */
  private $smartyScopePushed = FALSE;

  /**
   * Removes the Smarty variables and region snippets the tests added.
   */
  public function tearDown(): void {
    if ($this->smartyScopePushed) {
      CRM_Core_Smarty::singleton()->popScope();
      $this->smartyScopePushed = FALSE;
    }
    unset(Civi::$statics['CRM_Core_Region']['page-body']);

    parent::tearDown();
  }

  /**
   * The templates folder comes before core's, so it can override them.
   */
  public function testTemplatesFolderIsAheadOfCoreTemplates(): void {
    $templateDirs = array_map([$this, 'normalisePath'], $this->getSmartyTemplateDirs());
    $coreTemplateDir = $this->normalisePath(((array) CRM_Core_Config::singleton()->templateDir)[0]);

    $extensionIndex = array_search($this->normalisePath(E::path('templates')), $templateDirs, TRUE);
    $coreIndex = array_search($coreTemplateDir, $templateDirs, TRUE);

    $this->assertIsInt($extensionIndex);
    $this->assertIsInt($coreIndex);
    $this->assertLessThan($coreIndex, $extensionIndex);
  }

  /**
   * The settings template resolves by name through the templates folder.
   */
  public function testSettingsTemplateRendersByName(): void {
    $output = CRM_Core_Smarty::singleton()->fetchWith('Settings.tpl', ['form' => $this->getFormFields()]);

    $this->assertStringContainsString('<select id="groups-field"></select>', $output);
    $this->assertStringContainsString('<input id="website-users-field" />', $output);
  }

  /**
   * The display preferences form gets the restriction fields.
   */
  public function testDisplayPreferencesFormRendersRestrictionFields(): void {
    $output = $this->renderPageBodyAfterBuildForm('CRM_Admin_Form_Preferences_Display');

    $this->assertStringContainsString('<select id="groups-field"></select>', $output);
    $this->assertStringContainsString('<input id="website-users-field" />', $output);
  }

  /**
   * Other forms do not get the restriction fields.
   */
  public function testOtherFormsDoNotRenderRestrictionFields(): void {
    $output = $this->renderPageBodyAfterBuildForm('CRM_Admin_Form_Preferences_Contact');

    $this->assertStringNotContainsString('groups-field', $output);
    $this->assertStringNotContainsString('website-users-field', $output);
  }

  /**
   * Runs the extension's buildForm hook and renders the page-body region.
   *
   * @param string $formName
   *   The form class name passed to the hook.
   *
   * @return string
   *   The rendered region.
   */
  private function renderPageBodyAfterBuildForm(string $formName): string {
    $form = NULL;
    activitynotificationrestrictions_civicrm_buildForm($formName, $form);

    CRM_Core_Smarty::singleton()->pushScope(['form' => $this->getFormFields()]);
    $this->smartyScopePushed = TRUE;

    return CRM_Core_Region::instance('page-body')->render('');
  }

  /**
   * Returns stand-in markup for the two settings fields.
   *
   * @return array
   *   The form variable as the template reads it.
   */
  private function getFormFields(): array {
    return [
      'restrict_email_recipient_groups' => ['html' => '<select id="groups-field"></select>'],
      'restrict_email_recipient_website_users' => ['html' => '<input id="website-users-field" />'],
    ];
  }

  /**
   * Returns Smarty's template folders, on Smarty 2 and on Smarty 3 or later.
   *
   * @return string[]
   *   The template folders, in lookup order.
   */
  private function getSmartyTemplateDirs(): array {
    $smarty = CRM_Core_Smarty::singleton();
    $isSmartyV2 = isset($smarty->_version) && version_compare($smarty->_version, 3, '<');

    return array_values((array) ($isSmartyV2 ? $smarty->template_dir : $smarty->getTemplateDir()));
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
