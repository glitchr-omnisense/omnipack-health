# omnipack/health

The health regime on [omnipack/office](https://github.com/glitchr-omnisense/omnipack-office): the site of a
practice of care - a multi-professional health centre, a nursing practice, a physiotherapist, a midwife.

- `Practice` (its kind, FINESS, what to do out of hours) and `Practitioner` (profession, agreement
  with the health insurance, Carte Vitale, MSSanté address), read from the Annuaire Santé by RPPS
  number (`omnisense/omnistate` + `omnistate/annuaire-sante`);
- patients: `PatientProfile`, their `Dependent`s, the patient's space (`/espace`), their data to take
  away or to have erased;
- care at home: a request checked against the service areas, accepted as a series of visits;
- fees displayed (`/tarifs`), the emergency banner, `/urgences`, `/teleconsultation`;
- **medical secrecy** in who may read a document: the patient, its author, the care team unless the
  patient objected; the secretariat files and sends, it does not read;
- a second factor mandatory for the staff; compliance checks (keys, HDS host, fees, video not
  ANS-listed);
- `IdentityLink`: whose account a FranceConnect or Pro Santé Connect identity is - by `sub`.

No e-mail ever holds health data, not even a document's title or an appointment's reason.

It is not a medical record, a billing tool (no SESAM-Vitale), nor a teleconsultation solution listed
by the ANS.

## Installation

```sh
composer require omnipack/health          # brings omnipack/office, omnisense/omnibase 7.2 and omnibridge/symfony
```

Under Symfony, enable the bundles and import the pages:

```php
// config/bundles.php
Base\Office\OfficeBundle::class => ['all' => true],
Base\Health\HealthBundle::class => ['all' => true],
```

```yaml
# config/routes.yaml - after omnipack/office's
health_controller:
    resource: "@HealthBundle/src/Controller/Client"
    type: attribute
health_admin_controller:
    resource: "@HealthBundle/src/Controller/Admin"
    type: attribute
```

Then a migration (`bin/console make:migration`, 7 tables prefixed `health_`) and the roles of
[docs/index.md](docs/index.md#installation) in `security.yaml`.

With omnibridge/eloquent instead of Doctrine, `bin/console omnibridge:schema:create` makes the tables on an empty
database and `bin/console omnibridge:schema:update --force` brings them up to date after an upgrade. The bundle
requires no Doctrine package: the persistence is the site's choice (with omnibridge/doctrine, the site requires
doctrine/orm and doctrine/doctrine-bundle itself).

## First use

Open `/urgences`: the emergency numbers (15, 112, 114, 3237, 116 117, from `health.emergency`) that
the banner also shows on every page. Add a practitioner in the back office (omnipack/admin) and
`/tarifs` lists the fees displayed; [docs/configuration.md](docs/configuration.md) gives every key.

Documentation: [docs/](docs/index.md). License: MIT since 2026-10-09; earlier versions remain published under LGPL-3.0-or-later.
