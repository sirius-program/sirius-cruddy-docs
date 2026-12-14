# Compatibility and release checklist

## Tested combinations

These Windows CLI runs used real PHP interpreters, Sirius UI 0.1.2 and the SQLite package suite on December 11, 2026. Each Laravel version in a row was installed and tested separately.

| PHP | Laravel | Livewire | Dependency selection |
| --- | --- | --- | --- |
| 8.3.35 | 12.77.0 and 13.46.0 | 4.4.8 | Lowest runtime versions Composer could install with its security policy enabled |
| 8.3.35 | 12.77.0 and 13.46.0 | 4.4.12 | Current compatible versions |
| 8.4.28 | 12.77.0 and 13.46.0 | 4.4.12 | Current compatible versions |
| 8.5.13 | 12.77.0 and 13.46.0 | 4.4.12 | Current compatible versions |

The package declares PHP `^8.3` and tracks the Laravel bounds in Sirius UI. Composer rejected exact Laravel 12.61.1, Laravel 13.12.0 and Livewire 4.0.0 under its security policy. They are historical constraint bounds, not verified installation targets. Re-resolve before each release as advisories and available patch versions change.

For the lowest-runtime jobs, first resolve with `--prefer-lowest --prefer-stable`. Pin the resolved framework, Livewire and Sirius UI versions, then resolve the development tools normally and run the full gate. The all-lowest graphs also passed the behavioral Pest suite. An all-lowest Pint produced different alignment output. PHPStan ran with a single worker for the local PHP 8.4 checks after concurrent Windows workers contended for Testbench's service cache. Each native Windows run skips the rich keyboard prompt test; the fallback prompt tests run on Windows. The original PHP 8.5 runs reported a reflection deprecation in three Pest architecture assertions. The checks now inspect strict declarations, public action methods and Livewire inheritance directly. The layer-boundary check continues to reject Livewire dependencies in actions.

## Test a candidate

1. Run `composer validate --strict` and `composer audit --locked` on the candidate dependency graph. Run `composer test` for each framework/runtime combination. Review warnings and the exact versions installed.
2. Run `composer test` once per `BUILDER_TEST_DRIVER` value: `sqlite`, `mysql`, `mariadb`, and `pgsql`. External engines require dedicated disposable databases. The selector runs both the ordinary features against that connection and its schema acceptance suite. See [database setup](DATABASE_INSPECTION.md).
3. Run `composer test:generated`, `composer test:deployment` and `composer test:release` with PHP 8.3. The release check requires Composer, ext-zip, SQLite and access to Composer distribution downloads. It packages the working tree, installs the ZIP as a development dependency, publishes and customizes config and stubs, installs the Sirius UI agent skill, and checks preservation of a customized skill. It runs the wizard, lints generated PHP, removes development dependencies, builds route/config/view caches and boots a fresh process to exercise production CRUD.
4. With a compatible docs browser runner installed alongside Builder, run `composer test:generated-browser`. In the docs application run `npm run build`, `composer test` and `composer test:browser`.
5. Review the [changelog](https://github.com/sirius-program/sirius-laravel-builder/blob/HEAD/CHANGELOG.md), update the tested matrix and record the release evidence. Verify hosted CI for the commit selected for tagging. Publishing the package and deploying docs are separate maintainer steps.

## Upgrades and recovery

Commit generated code and published stubs before regenerating. Compare customized stubs with the new defaults in the package, merge the changes you need, and use `--dry-run` before approving individual overwrites. A customized shared trait is preserved across generations. Update its application copy explicitly when adopting a changed trait stub. Review the Sirius UI skill installer with `--dry-run` before replacing a customized skill.

If generation stops, inspect the reported conflict or recovery path and compare the working tree to your last commit. Keep hand-edited routes, policy decisions, fixtures and shared traits when reconciling the diff. If an imported configuration no longer matches the schema, run the wizard again and review a new export. See [generation and recovery](GENERATION.md), [custom stubs](STUBS.md) and [saved configurations](WIZARD.md).
