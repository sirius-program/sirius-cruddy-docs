# AI agent skill

The `sirius-laravel-builder-development` skill guides Codex and Claude Code through new Laravel CRUD requests. It instructs the agent to run `php artisan make:crud` for every new resource, then implement the rest of your request. Existing resources can be edited directly. The skill provides instructions to agents that load it. It does not intercept edits or enforce rules across unrelated tools.

## Install in your Laravel application

Install [Builder as a development dependency](SETUP.md#production-installation). Keep Sirius UI available in production. Choose one installation owner per agent.

### Standalone installer

```shell
php artisan sirius-builder:skills:install --agent=codex --dry-run
php artisan sirius-builder:skills:install --agent=codex
php artisan sirius-builder:skills:install --agent=claude-code
```

Repeat `--agent` to install both at once. Codex reads `.agents/skills/sirius-laravel-builder-development` and Claude Code reads `.claude/skills/sirius-laravel-builder-development`. Start a new session after installation. For UI work also install the [Sirius UI skill](SETUP.md#sirius-ui-and-skills).

Keep `.sirius-builder-skill.json` with the installed files. After upgrading Builder, preview the changes and repeat the install command. A noninteractive install stops on local changes. An interactive replacement requires confirmation and stores originals under `.sirius-builder-backups` inside the skill directory. Review those backups before committing anything.

### Laravel Boost

In an application with Boost and a direct Builder dependency, run the following command and select the skill supplied by `sirius/laravel-builder`.

```shell
php artisan boost:install --skills
```

Boost discovers `resources/boost/skills/sirius-laravel-builder-development` in the package. Use `php artisan boost:update` for Boost-owned installations. Keep the standalone installer and Boost from managing the same copy.

## Ask for a resource

Try this prompt in a development application.

> Use $sirius-laravel-builder-development to create a Product CRUD with dialogs. Include a name, price and category. Add it to the Catalog menu, follow our existing manager permissions and test the workflow.

The agent checks the application first. It creates missing models or migrations, reuses pending migrations and applies only the required migrations on an authorized local database. Shared or production changes require explicit permission. Configure database credentials yourself. Neither inspection nor generation migrates a database.

## Inspect a model

```shell
php artisan make:crud --check
php artisan sirius-builder:inspect --model=Product --json
```

Use a relative model name such as `'Admin\Product'` or the fully qualified class. Omit `--json` for a human-readable table. On success the JSON includes the model, table, schema fingerprint, keys, soft-delete support, field choices, default decisions, foreign keys and available breadcrumb targets. An inspection error returns a nonzero exit status. The command does not export record values or database defaults.

## Generate and customize

The agent writes its own [version 1 configuration](WIZARD.md#version-1-format). Copy `model`, `table` and `schema` unchanged and expand `defaults` into the root object. Set `version` to 1. Select a breadcrumb target or null if none exists. Build `fields` from selected columns. For each field combine `column`, `label`, `type`, `endpoint` and `enum` with the chosen `choices[type]` values. Never pass the inspection response directly to `--import`.

The installed wizard defaults to Pages, all supported write operations, authentication and policy enforcement. Browser test generation is off by default. Request Dialogs or browser tests explicitly to change these choices. Implement real permissions before relying on a newly scaffolded policy.

For example, after creating a unique file, the agent previews the planned files and routes and checks warnings and conflicts before running the second command.

```shell
php artisan make:crud --import=crud/.temporary/product-a71f492b.json --dry-run --no-interaction
php artisan make:crud --import=crud/.temporary/product-a71f492b.json --no-interaction
```

The agent deletes its own unchanged temporary file after success unless you request retention. Artisan preserves the input. A failed run keeps the configuration for recovery. After schema drift, inspect again and review each decision before retrying. Never approve overwrites of customized files without reviewing and authorizing the exact paths.

After generation the agent reviews the diff, completes related navigation, relationships, business rules, policies, translations and tests, and reports which checks ran. See [customizing Livewire behavior](ACTIONS.md#override-one-method) and [generated tests](GENERATED_TESTS.md).
