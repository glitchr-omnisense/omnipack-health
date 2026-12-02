# Changelog

## Unreleased

- omnisense/omnibase 8.0 too (`^7.2|^8.0`), which moved the demonstration out of the core into omnibridge/demo: the
  pack does not require it, it suggests it. Its demonstration accounts (`src/Demo`) are declared where the package is
  installed and left out otherwise - `config/services.php` loads them only when `Base\Demo\DemoAccountProviderInterface`
  exists, and Symfony never loads an excluded class -, so `composer remove omnibridge/demo` leaves the pack working.

## 2.2.0

- The practitioners' « Registry » is a page of its own (omnipack/admin 2.2's `#[CrudAction]`):
  `Controller\Admin\Practitioner\Registry`, with the registry and the translator. Route, address, token and permission
  unchanged.
Doctrine is the site's choice: the bundle requires no Doctrine package and runs on omnibridge/eloquent as on
omnibridge/doctrine (omnisense/omnibase 7.2, omnibridge/symfony 3.2). Nothing changes in its code.

- `doctrine/orm` and `doctrine/doctrine-bundle` leave `require` (they stay in `require-dev` for the Doctrine half of
  the suite). A site on Doctrine requires them itself, with `omnibridge/doctrine`; one on Eloquent requires
  `omnibridge/eloquent` and makes its tables with `omnibridge:schema:create` (`omnibridge:schema:update --force` after
  an upgrade). `omnisense/omnibase` `^7.2`, `omnibridge/symfony` `^3.2`; both bridges suggested. `omnipack/office` `^3.1`, its Doctrine-free release (it was `^2.0`, which no omnipack/office 3.x met).
- Tested without Doctrine: `tests/WithoutDoctrineTest` boots the bundle on `Base\Testing\PackageKernel`, Doctrine's namespaces
  absent, makes the schema with `omnibridge:schema:create` and writes and reads a fee.

## 2.0.0

omnibase/health: the health regime on omnibase/office - a practice, its practitioners read from the RPPS, patients and their dependants, home care requests, fees, results through the encrypted vault, medical secrecy in who may read what, the emergency banner, GDPR export - on omnisense/omnibase 7.0's agnostic repositories (the finder language), any persistence behind them.
