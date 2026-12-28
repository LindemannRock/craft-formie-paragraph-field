# Requirements

## System Requirements

| Requirement | Version |
|-------------|---------|
| [Craft CMS](https://craftcms.com/) | 5.12.7+ |
| [PHP](https://php.net/) | 8.2+ |
| [Formie](https://verbb.io/craft-plugins/formie) | ^4.7.0 |

## Dependencies

Composer pulls these packages automatically. Formie must also be installed and enabled in the Control Panel — the Paragraph field type only appears inside Formie's field list.

| Package | Version | Purpose |
|---------|---------|---------|
| [verbb/formie](https://verbb.io/craft-plugins/formie) | ^4.7.0 | The forms plugin the Paragraph field plugs into — required, install in CP |
| [lindemannrock/craft-plugin-base](https://github.com/LindemannRock/craft-plugin-base) | 5.44.0+ | Shared base plugin utilities (helpers, traits, layouts) |

## Upgrading to Formie 4.7.0

If you previously disabled a field type, preview existing forms before going live. Formie now keeps saved fields of that type on the form, so inputs that were hidden may reappear. Disabling the type prevents editors from adding new fields of that type. Remove any unwanted fields from the form itself. Review any Paragraph text that visitors will see again.
