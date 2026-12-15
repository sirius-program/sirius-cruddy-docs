# Generated actions and policies

Select the operations in `php artisan make:crud` and review their targets under `app/Actions/{Resource}`. Generation reads schema metadata. Database mutations happen when the application invokes an action.

For a resource named Product with a writable name, an authorized caller can use the following code. Include all fields required by the reviewed rules.

```php
use App\Actions\Product\CreateAction;
use App\Actions\Product\UpdateAction;

$product = app(CreateAction::class)->handle(['name' => 'Desk']);
$product = app(UpdateAction::class)->handle($product->getKey(), ['name' => 'Standing desk']);
```

| Action | Input | Effect |
| --- | --- | --- |
| CreateAction | Field array | Returns the saved model |
| UpdateAction | Primary key and field array | Returns the updated model |
| DeleteAction | Primary key | Trashes a SoftDeletes record or deletes an ordinary record |
| RestoreAction | Primary key of a trashed record | Restores the record |
| ForceDeleteAction | Primary key of a trashed record | Permanently deletes the record |

Keys can be integers or strings. Pass the model primary key even when the URL binds a different route key. Each action uses the model connection and an Eloquent transaction. Existing-record actions query within global scopes, request a write lock, and check the applicable policy against the resolved row. Restore and permanent delete retain other global scopes. Model events and casts run normally. A cancelled mutation or an exception rolls back the transaction. Side effects outside the database belong in after-commit listeners.

## Validation and mass assignment

For resources with Create or Update, edit `app/Validation/{Resource}Validation.php` to customize the rules, field labels and messages. Generated Livewire components use the standard `rules()`, `messages()` and `validationAttributes()` hooks. Page fields validate on blur with `validateOnly()`. Call `validateForm()` for a whole-form check. Livewire uses error keys such as `form.email`. A direct action call validates the same input with keys such as `email` after authorization. Update uniqueness uses the scoped record resolved from its primary key. The generated `messages()` method returns an empty array by default. Laravel resolves built-in messages for the active locale, including application overrides in `lang/{locale}/validation.php`. Sirius phone rules use Sirius UI translations. Add entries to `messages()` only for resource-specific overrides.

Generated actions pass explicit attribute arrays to Eloquent `create()` and `update()`. Missing optional attributes keep their database or model defaults on Create and their current values on Update. The wizard offers all supported columns and flags those for which the model’s `isFillable()` returns false. Maintain `$fillable` or `$guarded` on the model and rerun the wizard after changing these settings. At runtime the generated actions use Eloquent’s configured mass-assignment behavior. Delete calls `delete()` on the authorized, locked instance. Restore and permanent deletion call `restore()` and `forceDelete()` on a trashed instance.

Each generated action catches database exceptions outside its transaction. The caller receives an operation-specific exception with the database exception as its cause. Validation, authorization and missing-record exceptions retain their normal Laravel behavior. A cancelled model event causes rollback.

## Configure access

The default protected resource checks `create`, `update`, `delete`, `restore`, or `forceDelete` inside its action. A new policy initially returns false for each generated ability, including `viewAny` and `view`. Customize the appropriate methods, including tenant or ownership checks, before expecting successful writes. Existing policies are preserved. Register unconventional policy locations in the consuming application. Explicitly disabling policy enforcement leaves access control to the caller.

## Fields and fixtures

Actions apply the reviewed rules, then assign only selected writable columns. Unknown input keys cannot change other attributes. Confirmation values are used only for validation. An empty or omitted Update password keeps the existing hash. A new password must match its confirmation. The action honors Laravel's hashed cast or verifies a password mutator's output against the submitted value. Use a compatible application hasher. Password fields are excluded from read values.

JSON text is validated and decoded for supported model casts. Uncast JSON uses its validated string. Supply decimal values as strings, such as `'1299.90'`. Database storage precision depends on the database type. Richtext uses HTML Purifier with a formatting and link allowlist. Images, scripts, style attributes and event attributes are excluded. The read-value helper sanitizes legacy richtext too. Custom model casts, database defaults, foreign records and tenant scopes should be represented in the consuming application's fixtures. The wizard reports omitted required columns for review. Supply those through the model or select them before generating a Create action.

Rich text uses HTML Purifier from the application's production dependencies. The generator adds validation and conversion methods for the fields selected in that resource. Generated actions call the resource validation class and use Eloquent for persistence. See [production installation](SETUP.md#production-installation).

## Create and Edit forms

Choose **Pages** in the wizard to open Create and Edit at their own URLs. Select **Dialogs** to work from the Index and keep the current table search, page and filters. Only operations selected in the wizard get form controls. A protected resource also checks the policy when the form opens and on submission.

Edit loads the selected row through its model scope. Passwords and hidden attributes are excluded from the initial form. Leaving an update password empty preserves the current password. For a remote Select, implement the configured same-origin endpoint and respond to `values[]` queries with the requested labels, for example `{"options":[{"value":"7","label":"Office supplies"}],"hasMore":false}`. Configure the allowed phone countries in Sirius UI for the numbers your application accepts.

Submit runs Livewire validation and calls the generated action. Correct any errors next to the fields and submit again. Closing a form dialog discards the draft. A successful page submission returns to Index with a toast. A successful dialog submission closes the dialog, refreshes the table and displays a toast. If persistence fails, dismiss the alert to return to the draft.

Existing application translation files are preserved on regeneration. When upgrading an existing resource, add the keys `completed.create`, `completed.update`, `confirm.restore` and `warning.restore` to your application's `sirius-crud.php` translations.

## Resolve models for destructive actions

Selecting Delete, Restore or Permanent Delete generates `App\Traits\ResolvesActionModels` once. The generated actions call `resolveModels()` within their own transaction, passing an active or trashed query. The trait locks the matching rows in primary-key order for a batch and rejects empty, duplicate, invalid or incomplete selections. A single missing key still uses Eloquent's `findOrFail()` behavior. Each action keeps its own authorization, model events, mutation and exception handling.

Regeneration preserves an existing trait and reports it during review. Publish the `sirius-builder-stubs` tag to customize `resolves-action-models.stub` for future applications.

## Shared Livewire actions

Builder creates each required trait once in `app/Traits`. A read-only resource uses only the show trait from the list below. Livewire methods delegate writes to resource-specific `App\Actions` classes, which retain authorization, validation, transactions and Eloquent events.

| Trait | Responsibility |
| --- | --- |
| `DefaultShowAction` | Locked `$detailKey`, `showDetail()`, `closeDetail()` and computed `details()` |
| `DefaultCreateAction` | `openCreate()` and `saveCreate()` |
| `DefaultUpdateAction` | Locked `$resourceKey`, `openUpdate()` and `saveUpdate()` |
| `DefaultForm` | `$form`, `updatedForm()`, `validateForm()`, `closeForm()` and protected `submitForm()` |
| `DefaultDeleteAction` | `delete()` |
| `DefaultRestoreAction` | `restore()` |
| `DefaultForceDeleteAction` | `forceDelete()` |
| `HandlesRowActions` | Protected `executeRowAction()` runs one row operation and reports its outcome |
| `DefaultBulkActions` | `bulkOperations()`, locked `$bulkMessage` and `submitBulk()` |

Dialogs expose the selected open and close methods on Index. Only dialog forms track `$formMode` and `$formCycle`. The edit key stays separate from the detail key even for a resource named `Detail`. Pages initialize from `mount()` and make dialog-only methods private. Each component keeps its own model and action settings, rules, messages, validation attributes and edit prefill.

## Required and optional settings

Shared traits declare required settings as abstract methods. The consuming component supplies each implementation once, even when several traits require it. PHP checks the signatures when it loads the concrete class. An editor can inspect the contract without guessing which resource supplies a constant.

For example, the show trait requires `modelClass()`, `fields()` and `enforcesPolicy()`. A component with both form operations also implements `resourceName()`, `createActionClass()`, `updateActionClass()`, `rules()` and `fillForm()`. Policy enforcement is always explicit. Keep these configuration methods protected so they stay outside the public Livewire action API.

Optional settings have concrete defaults. Builder only adds overrides when needed.

| Method | Default | Override when |
| --- | --- | --- |
| `confirmations()` | `[]` | A confirmation input must validate its original field |
| `createDefaults()` | `[]` | Required boolean controls need an initial value |
| `usesDialogs()` | `false` | Forms open in dialogs |
| `indexRoute()` | `resourceName() . '.index'` | A page redirects to a different route name |
| `usesSoftDeletes()` | `false` | The resource supports soft deletes |
| `actionsWidth()` | `'160px'` | You want a different width for row controls |

For example, to validate the password again after the confirmation changes, the component supplies this mapping. A form without confirmation inputs inherits the empty array.

```php
protected function confirmations(): array
{
    return ['password_confirmation' => 'password'];
}
```

## Override one method

A method declared on the component takes precedence over the same method in a trait. Keep the trait to retain its other methods and properties. For example, to reverse the displayed fields for one resource, replace the `DefaultShowAction` import in `ShowPage` (Pages) with this adaptation. For `IndexPage` (Dialogs), omit the two `as private` lines so the dialog controls remain callable.

```php
use \App\Traits\DefaultShowAction {
    showDetail as private;
    closeDetail as private;
    details as protected defaultDetails;
}

#[\Livewire\Attributes\Computed]
public function details(): array
{
    return array_reverse($this->defaultDetails());
}
```

The protected alias reuses the scoped lookup, policy check and field visibility rules. For a complete replacement, keep the original trait import and declare only the new `details()` method. Keep the computed attribute, authorize access before returning data and return a list of label/value pairs. This example limits a protected resource to its first visible field.

```php
#[\Livewire\Attributes\Computed]
public function details(): array
{
    $query = $this->modelClass()::query();
    if ($this->usesSoftDeletes()) {
        $query->withTrashed();
    }

    $row = $query->findOrFail($this->detailKey);
    \Illuminate\Support\Facades\Gate::authorize('view', $row);

    return array_slice(self::displayDetails($row, $this->fields()), 0, 1);
}
```

Review reports existing shared files and leaves them unchanged. To change all resources, edit the application trait. To customize future generation, publish the `sirius-builder-stubs` tag. Back up component overrides before regenerating resource-specific files.
