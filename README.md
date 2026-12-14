# "Activity Notification Restrictions" CiviCRM Extension

Adds two settings to **Administer > Customize Data and Screens > Display Preferences** for limiting which contacts receive an email notification when an activity is assigned to them: "Restrict email recipients to groups" and "Restrict email recipients to Website Users". This version provides the settings only; nothing applies them to the notification emails yet.

## Requirements
* CiviCRM 5.51 or later. The automated tests run on CiviCRM 6.4.1 with PHP 8.3.

## Running the tests
The PHPUnit tests are headless: they need an installed CiviCRM site with `cv` on the `PATH`, this extension in the site's extensions directory, and an empty test database set as `TEST_DB_DSN` in `civicrm.settings.php`:

```php
$GLOBALS['_CV']['TEST_DB_DSN'] = 'mysql://user:password@host:3306/civicrm_test?new_link=true';
```

Then, from the extension directory, with PHPUnit 9:

```bash
phpunit9
```

The GitHub Actions workflow in `.github/workflows/test.yml` builds such a site (CiviCRM 6.4.1 with the Compuco core patches, on the `compucorp/php-fpm.civicrm:8.3` image with MySQL 8.0) and runs the tests on every pull request.
