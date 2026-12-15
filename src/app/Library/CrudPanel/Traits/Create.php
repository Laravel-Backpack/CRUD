<?php

namespace Backpack\CRUD\app\Library\CrudPanel\Traits;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphOneOrMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

trait Create
{
    /*
    |--------------------------------------------------------------------------
    |                                   CREATE
    |--------------------------------------------------------------------------
    */

    /**
     * Insert a row in the database.
     *
     * @param  array  $input  All input values to be inserted.
     * @return Model
     */
    public function create($input)
    {
        [$directInputs, $relationInputs] = $this->splitInputIntoDirectAndRelations($input);

        if ($this->get('create.useDatabaseTransactions') ?? config('backpack.base.useDatabaseTransactions', false)) {
            return DB::transaction(fn () => $this->createModelAndRelations($directInputs, $relationInputs));
        }

        return $this->createModelAndRelations($directInputs, $relationInputs);
    }

    private function createModelAndRelations(array $directInputs, array $relationInputs): Model
    {
        $item = $this->model->create($directInputs);
        $this->createRelationsForItem($item, $relationInputs);

        return $item;
    }

    /**
     * Get all fields needed for the ADD NEW ENTRY form.
     *
     * @return array The fields with attributes and fake attributes.
     */
    public function getCreateFields()
    {
        return $this->fields();
    }

    /**
     * Get all fields with relation set (model key set on field).
     *
     * @param  array  $fields
     * @return array The fields with model key set.
     */
    public function getRelationFields($fields = [])
    {
        if (empty($fields)) {
            $fields = $this->getCleanStateFields();
        }

        $relationFields = [];

        foreach ($fields as $field) {
            if (isset($field['model']) && $field['model'] !== false && $field['entity'] !== false) {
                array_push($relationFields, $field);
            }

            // if a field has an array name AND subfields
            // then take those fields into account (check if they have relationships);
            // this is done in particular for the checklist_dependency field,
            // but other fields could use it too, in the future;
            if ($this->holdsMultipleInputs($field['name']) &&
                isset($field['subfields']) &&
                is_array($field['subfields'])) {
                foreach ($field['subfields'] as $subfield) {
                    if (isset($subfield['model']) && $subfield['model'] !== false) {
                        array_push($relationFields, $subfield);
                    }
                }
            }
        }

        return $relationFields;
    }

    /**
     * ---------------
     * PRIVATE METHODS
     * ---------------.
     */

    /**
     * Create relations for the provided model.
     *
     * @param  Model  $item  The current CRUD model.
     * @param  array  $formattedRelations  The form data.
     * @return bool|null
     */
    private function createRelationsForItem($item, $formattedRelations)
    {
        // no relations to create
        if (empty($formattedRelations)) {
            return false;
        }

        foreach ($formattedRelations as $relationMethod => $relationDetails) {
            $relation = $item->{$relationMethod}();
            $relationType = $relationDetails['relation_type'];

            switch ($relationType) {
                case 'HasOne':
                case 'MorphOne':
                    $this->createUpdateOrDeleteOneToOneRelation($relation, $relationMethod, $relationDetails);
                    break;
                case 'HasMany':
                case 'MorphMany':
                    $relationValues = $relationDetails['values'][$relationMethod];
                    // fields with subfields create/update the related entries (repeatable),
                    // fields without subfields only select existing entries
                    $createsEntries = is_array($relationDetails['crudFields'][0]['subfields'] ?? null);
                    // if relation values are null we can only attach, also we check if we sent
                    // - a single dimensional array: [1,2,3]
                    // - an array of arrays: [[1][2][3]]
                    // if is as single dimensional array we can only attach.
                    if ($relationValues === null || (is_array($relationValues) && empty($relationValues))) {
                        $this->attachManyRelation($item, $relation, $relationDetails, $relationValues);
                    } elseif (is_array($relationValues) && is_multidimensional_array($relationValues)) {
                        if ($createsEntries) {
                            $this->createManyEntries($item, $relation, $relationMethod, $relationDetails);
                        }
                    } elseif (! $createsEntries) {
                        $this->attachManyRelation($item, $relation, $relationDetails, $relationValues);
                    }
                    break;
                case 'BelongsToMany':
                case 'MorphToMany':
                    $values = $relationDetails['values'][$relationMethod] ?? [];
                    $values = is_string($values) ? (json_decode($values, true) ?? []) : $values;
                    $field = $relationDetails['crudFields'][0] ?? [];

                    // keep only the keys that were actually selectable in the field
                    $values = $this->getVerifiedPivotValues($relation->getRelated(), $this->getPivotSelectorConstraintField($field), $values, $relationMethod);

                    // if the values are multidimensional, we have additional pivot data.
                    if (is_array($values) && is_multidimensional_array($values)) {
                        // if the field allow duplicated pivots, we can't use sync or attach from laravel, we need to manually handle the pivot data.
                        if ($field['allow_duplicate_pivots'] ?? false) {
                            $keyName = $field['pivot_key_name'] ?? 'id';
                            $sentIds = array_filter(array_column($values, $keyName));
                            $dbValues = $relation->newPivotQuery()->pluck($keyName)->toArray();

                            $toDelete = array_diff($dbValues, $sentIds);

                            if (! empty($toDelete)) {
                                foreach ($toDelete as $id) {
                                    $relation->newPivotQuery()->where($keyName, $id)->delete();
                                }
                            }
                            foreach ($values as $value) {
                                // if it's an existing pivot, update it
                                $attributes = $this->preparePivotAttributesForSave($value, $relation, $item->getKey(), $keyName, $relationMethod, $field);
                                if (isset($value[$keyName])) {
                                    $relation->newPivotQuery()->where($keyName, $value[$keyName])->update($attributes);
                                } else {
                                    $relation->newPivot()->create($attributes);
                                }
                            }
                            break;
                        }

                        $relationToManyValues = [];

                        foreach ($values as $value) {
                            if (isset($value[$relationMethod])) {
                                $relationToManyValues[$value[$relationMethod]] = $this->getPivotRowAttributes($value, $relation, $field, $relationMethod);
                            }
                        }

                        $item->{$relationMethod}()->sync($relationToManyValues);
                        unset($relationToManyValues);
                        break;
                    }

                    // if there is no relation data, and the values array is single dimensional we have
                    // an array of keys with no additional pivot data. sync those.
                    if (empty($relationToManyValues)) {
                        $relationToManyValues = array_values($values);
                    }
                    $item->{$relationMethod}()->sync($relationToManyValues);
                    unset($relationToManyValues);
                    break;
            }
        }
    }

    private function preparePivotAttributesForSave(array $row, BelongsToMany|MorphToMany $relation, string|int $relatedItemKey, $pivotKeyName, $relationMethod, array $field = []): array
    {
        $attributes = Arr::except($this->getPivotRowAttributes($row, $relation, $field, $relationMethod), [$pivotKeyName]);

        $attributes[$relation->getForeignPivotKeyName()] = $relatedItemKey;
        $attributes[$relation->getRelatedPivotKeyName()] = $row[$relationMethod];

        if ($relation instanceof MorphToMany) {
            $attributes[$relation->getMorphType()] = $relation->getMorphClass();
        }

        return $attributes;
    }

    /**
     * Get the extra pivot attributes that can be saved from a submitted BelongsToMany/MorphToMany row.
     * Only the attributes of the field subfields are kept. The keys that connect the pivot row to
     * both sides of the relation are always set by the relation itself.
     *
     * @param  array  $row  The submitted pivot row.
     * @param  BelongsToMany|MorphToMany  $relation
     * @param  array  $field  The crud field that defines the relation.
     * @param  string  $relationMethod  The relation method name (holds the related id in pivot rows).
     * @return array
     */
    private function getPivotRowAttributes(array $row, BelongsToMany|MorphToMany $relation, array $field, $relationMethod): array
    {
        $attributes = Arr::only($row, $this->getSubfieldAttributeNames($field));

        $connectingAttributes = [$relationMethod, $relation->getForeignPivotKeyName(), $relation->getRelatedPivotKeyName()];

        if ($relation instanceof MorphToMany) {
            $connectingAttributes[] = $relation->getMorphType();
        }

        return Arr::except($attributes, $connectingAttributes);
    }

    /**
     * Get the attribute names that a field with subfields can save on a related entry or pivot row.
     *
     * @param  array  $field
     * @return array<string>
     */
    private function getSubfieldAttributeNames(array $field): array
    {
        $allowedAttributes = [];

        foreach (is_array($field['subfields'] ?? null) ? $field['subfields'] : [] as $subfield) {
            if (! isset($subfield['name']) || ! is_string($subfield['name'])) {
                continue;
            }

            foreach (explode(',', $subfield['name']) as $subfieldName) {
                $allowedAttributes[] = Str::afterLast($subfieldName, '.');
            }

            if ($subfield['fake'] ?? false) {
                $allowedAttributes[] = $subfield['store_in'] ?? 'extras';
            }

            if (($subfield['relation_type'] ?? null) === 'BelongsTo') {
                try {
                    $allowedAttributes[] = $this->getOverwrittenNameForBelongsTo($subfield);
                } catch (\Throwable) {
                    // not a resolvable relation, the subfield name is all we have
                }
            }
        }

        return $allowedAttributes;
    }

    /**
     * Save the attributes of a given HasOne or MorphOne relationship on the
     * related entry, create or delete it, depending on what was sent in the form.
     *
     * For HasOne and MorphOne relationships, the dev might want to a few different things:
     * (A) save an attribute on the related entry (eg. passport.number)
     * (B) set an attribute on the related entry to NULL (eg. slug.slug)
     * (C) save an entire related entry (eg. passport)
     * (D) delete the entire related entry (eg. passport)
     *
     * @param  HasOne|MorphOne  $relation
     * @param  string  $relationMethod  The name of the relationship method on the main Model.
     * @param  array  $relationDetails  Details about that relationship. For example:
     *                                  [
     *                                  'model' => 'App\Models\Passport',
     *                                  'parent' => 'App\Models\Pet',
     *                                  'entity' => 'passport',
     *                                  'attribute' => 'passport',
     *                                  'values' => **THE TRICKY BIT**,
     *                                  ]
     * @return Model|null
     */
    private function createUpdateOrDeleteOneToOneRelation($relation, $relationMethod, $relationDetails)
    {
        // Let's see which scenario we're treating, depending on the contents of $relationDetails:
        //      - (A) ['number' => 1315, 'name' => 'Something'] (if passed using a text/number/etc field)
        //      - (B) ['slug' => null] (if the 'slug' attribute on the 'slug' related entry needs to be cleared)
        //      - (C) ['passport' => [['number' => 1314, 'name' => 'Something']]] (if passed using a repeatable field)
        //      - (D) ['passport' => null] (if deleted from the repeatable field)

        // Scenario C or D
        if (array_key_exists($relationMethod, $relationDetails['values'])) {
            $relationMethodValue = $relationDetails['values'][$relationMethod];

            // Scenario D
            if (is_null($relationMethodValue) && $relationDetails['entity'] === $relationMethod) {
                $relation->first()?->delete();

                return null;
            }

            // Scenario C (when it's an array inside an array, because it's been added as one item inside a repeatable field)
            if (gettype($relationMethodValue) == 'array' && is_multidimensional_array($relationMethodValue)) {
                $relationMethodValue = $relationMethodValue[0];
            }
        }
        // saving process
        $input = $relationMethodValue ?? $relationDetails['values'];
        [$directInputs, $relationInputs] = $this->splitInputIntoDirectAndRelations($input, $relationDetails, $relationMethod);

        $item = $relation->updateOrCreate([], $this->getRelatedEntryInputs($directInputs, $relation, $relationDetails, $relationMethod));

        $this->createRelationsForItem($item, $relationInputs);

        return $item;
    }

    /**
     * Get the attributes that can be saved on a related entry (HasOne, MorphOne, HasMany, MorphMany).
     * When the field defines subfields, only the attributes of those subfields are kept. The keys
     * that connect the related entry to its parent are always set by the relation itself.
     *
     * @param  array  $directInputs
     * @param  \Illuminate\Database\Eloquent\Relations\HasOneOrMany  $relation
     * @param  array  $relationDetails
     * @param  string  $relationMethod
     * @return array
     */
    private function getRelatedEntryInputs($directInputs, $relation, $relationDetails, $relationMethod)
    {
        // the field that represents the whole related entry (eg. a repeatable with subfields)
        $field = Arr::first($relationDetails['crudFields'] ?? [], function ($field) use ($relationMethod) {
            return is_array($field['subfields'] ?? null)
                && is_string($field['name'] ?? null)
                && Str::afterLast($field['name'], '.') === $relationMethod;
        });

        if ($field) {
            $directInputs = Arr::only($directInputs, $this->getSubfieldAttributeNames($field));
        }

        $connectingAttributes = [$relation->getForeignKeyName(), $relation->getRelated()->getKeyName()];

        if ($relation instanceof MorphOneOrMany) {
            $connectingAttributes[] = $relation->getMorphType();
        }

        return Arr::except($directInputs, $connectingAttributes);
    }

    /**
     * When using the HasMany/MorphMany relations as selectable elements we use this function to "mimic-sync" in those relations.
     * Since HasMany/MorphMany does not have the `sync` method, we manually re-create it.
     * Here we add the entries that developer added and remove the ones that are not in the list.
     * This removal process happens with the following rules:
     * - by default Backpack will behave like a `sync` from M-M relations: it deletes previous entries and add only the current ones.
     * - `force_delete` is configurable in the field, it's `true` by default. When false, if connecting column is nullable instead of deleting the row we set the column to null.
     * - `fallback_id` could be provided. In this case instead of deleting we set the connecting key to whatever developer gives us.
     *
     * @return mixed
     */
    private function attachManyRelation($item, $relation, $relationDetails, $relationValues)
    {
        $modelInstance = $relation->getRelated();
        $relationForeignKey = $relation->getForeignKeyName();
        $relationLocalKey = $relation->getLocalKeyName();

        // keep only the keys that were actually selectable in the field
        $relationValues = $this->getVerifiedRelationKeys($modelInstance, $relationDetails['crudFields'][0] ?? [], $relationValues);

        if (empty($relationValues)) {
            // the developer cleared the selection (or every submitted key was rejected)
            // we gonna clear all related values by setting up the value to the fallback id, to null or delete.
            return $this->handleManyRelationItemRemoval($modelInstance, $relation, $relationDetails, $relationForeignKey);
        }
        // we add the new values into the relation, if it is HasMany we only update the foreign_key,
        // otherwise (it's a MorphMany) we need to update the morphs keys too
        $toUpdate[$relationForeignKey] = $item->{$relationLocalKey};

        if ($relationDetails['relation_type'] === 'MorphMany') {
            $toUpdate[$relation->getQualifiedMorphType()] = $relation->getMorphClass();
        }

        $modelInstance->whereIn($modelInstance->getKeyName(), $relationValues)
            ->update($toUpdate);

        // we clear up any values that were removed from model relation.
        // if developer provided a fallback id, we use it
        // if column is nullable we set it to null if developer didn't specify `force_delete => true`
        // if none of the above we delete the model from database
        $removedEntries = $modelInstance->whereNotIn($modelInstance->getKeyName(), $relationValues)
            ->where($relationForeignKey, $item->{$relationLocalKey});

        // if relation is MorphMany we also match by morph type.
        if ($relationDetails['relation_type'] === 'MorphMany') {
            $removedEntries->where($relation->getQualifiedMorphType(), $relation->getMorphClass());
        }

        return $this->handleManyRelationItemRemoval($modelInstance, $removedEntries, $relationDetails, $relationForeignKey);
    }

    /**
     * Keep only the keys that were actually selectable in a "selectable" relation field
     * (HasMany, MorphMany, BelongsToMany, MorphToMany), by replaying the field's option
     * query on top of a fresh related-model query.
     *
     * Fields without an option constraint are returned unchanged.
     *
     * @param  Model  $modelInstance  The related model.
     * @param  array  $field  The crud field that defines the relation's selectable options.
     * @param  mixed  $relationValues  The keys submitted for this relation.
     * @return mixed The submitted keys, filtered down to the allowed ones.
     */
    private function getVerifiedRelationKeys($modelInstance, array $field, $relationValues)
    {
        if (empty($relationValues)) {
            return $relationValues;
        }

        $allowedKeys = $this->getAllowedRelationKeys($modelInstance, $field);

        // no option constraint on the field: keep the submitted values untouched
        if ($allowedKeys === null) {
            return $relationValues;
        }

        $submittedKeys = array_values(array_filter(
            (array) $relationValues,
            fn ($value) => $value !== null && $value !== ''
        ));

        if (empty($submittedKeys)) {
            return [];
        }

        // keep the submitted order, but only the keys that were actually selectable
        return array_values(array_filter(
            $submittedKeys,
            fn ($key) => in_array((string) $key, $allowedKeys, true)
        ));
    }

    /**
     * Verify the single key submitted for a BelongsTo "selectable" field against the keys
     * that were selectable in the field. An out-of-scope key is rejected with a validation
     * error so the admin gets a clear 422 on the field instead of a database error.
     *
     * @param  Model  $modelInstance  The related (parent) model.
     * @param  array  $field  The crud field that defines the relation's selectable options.
     * @param  mixed  $value  The key submitted for this relation.
     * @return mixed The submitted key, when it is allowed (or the field is unconstrained).
     *
     * @throws \Illuminate\Validation\ValidationException When the submitted key is out of scope.
     */
    private function getVerifiedBelongsToValue($modelInstance, array $field, $value)
    {
        if ($value === null || $value === '') {
            return $value;
        }

        $allowedKeys = $this->getAllowedRelationKeys($modelInstance, $field);

        if ($allowedKeys === null) {
            return $value;
        }

        if (in_array((string) $value, $allowedKeys, true)) {
            return $value;
        }

        $attribute = $field['label'] ?? $field['name'];

        throw ValidationException::withMessages([
            $field['name'] => "The selected {$attribute} is invalid.",
        ]);
    }

    /**
     * Verify the foreign keys submitted for the BelongsTo "selectable" fields of a save.
     *
     * BelongsTo fields store their foreign key directly on the entry, so they never reach
     * createRelationsForItem(); we verify them here, on the direct input, after the relation
     * names have been resolved to foreign keys. Only fields with an option constraint are
     * checked. An out-of-scope value aborts the save (see getVerifiedBelongsToValue).
     *
     * @param  array  $input  The direct input, with BelongsTo names already resolved to foreign keys.
     * @param  array  $fields  The fields in scope (empty means the main entity).
     * @return array
     *
     * @throws \Illuminate\Validation\ValidationException When a submitted foreign key is out of scope.
     */
    private function getVerifiedBelongsToInputs($input, $fields = [])
    {
        if (! empty($fields)) {
            // the related entry inputs can also come from the subfields (eg. a repeatable relation field)
            foreach ($fields as $field) {
                if (isset($field['subfields']) && is_array($field['subfields'])) {
                    $fields = array_merge($field['subfields'], $fields);
                }
            }
        }

        $belongsToFields = empty($fields)
            ? $this->getFieldsWithRelationType('BelongsTo')
            : array_filter($fields, fn ($field) => ($field['relation_type'] ?? null) === 'BelongsTo');

        foreach ($belongsToFields as $field) {
            // only fields that constrain their selectable options need verifying
            if ($this->getRelationOptionsConstraint($field) === null) {
                continue;
            }

            $foreignKey = $this->getOverwrittenNameForBelongsTo($field);

            if (! Arr::has($input, $foreignKey)) {
                continue;
            }

            $relatedModel = $this->getRelationInstance($field)->getRelated();
            $verifiedValue = $this->getVerifiedBelongsToValue($relatedModel, $field, Arr::get($input, $foreignKey));

            Arr::set($input, $foreignKey, $verifiedValue);
        }

        return $input;
    }

    /**
     * Keep only the selectable values for a BelongsToMany/MorphToMany field, preserving any
     * pivot data. Handles both shapes Backpack produces: a plain list of related keys, or a
     * list of rows carrying pivot data (each keyed by the relation method). Unconstrained
     * fields are returned untouched.
     *
     * @param  Model  $modelInstance  The related model.
     * @param  array  $field  The crud field that defines the relation's selectable options.
     * @param  mixed  $values  The submitted relation values.
     * @param  string  $relationMethod  The relation method name (holds the related id in pivot rows).
     * @return mixed
     */
    private function getVerifiedPivotValues($modelInstance, array $field, $values, $relationMethod)
    {
        if (! is_array($values) || empty($values)) {
            return $values;
        }

        $allowedKeys = $this->getAllowedRelationKeys($modelInstance, $field);

        if ($allowedKeys === null) {
            return $values;
        }

        // list of rows carrying pivot data: filter by each row's related key
        if (is_multidimensional_array($values)) {
            return array_values(array_filter($values, function ($row) use ($allowedKeys, $relationMethod) {
                return isset($row[$relationMethod])
                    && in_array((string) $row[$relationMethod], $allowedKeys, true);
            }));
        }

        // plain list of related keys
        return array_values(array_filter($values, function ($key) use ($allowedKeys) {
            return $key !== null && $key !== '' && in_array((string) $key, $allowedKeys, true);
        }));
    }

    /**
     * For BelongsToMany/MorphToMany fields with pivot subfields, the selectable entries are listed by
     * the pivot selector, configured through `pivotSelect`. Return the field definition that holds
     * the options constraint: the pivot selector when it defines one, otherwise the field itself.
     *
     * @param  array  $field
     * @return array
     */
    private function getPivotSelectorConstraintField(array $field)
    {
        if (! is_array($field['subfields'] ?? null) || ! is_array($field['pivotSelect'] ?? null)) {
            return $field;
        }

        $pivotSelectorField = array_merge(
            Arr::only($field, ['name', 'entity', 'model', 'relation_type', 'baseModel', 'baseEntity']),
            $field['pivotSelect']
        );

        // inline create on the pivot selector makes it an ajax field
        if (isset($pivotSelectorField['inline_create']) && $pivotSelectorField['inline_create'] !== false) {
            $pivotSelectorField['ajax'] = true;
        }
        unset($pivotSelectorField['inline_create']);

        return $this->getRelationOptionsConstraint($pivotSelectorField) !== null ? $pivotSelectorField : $field;
    }

    /**
     * Resolve the list of related-model keys selectable for a field, or null when the field
     * defines no option constraint (every key is allowed, no extra query needed).
     *
     * @param  Model  $modelInstance  The related model.
     * @param  array  $field  The crud field that defines the relation's selectable options.
     * @return array<string>|null
     */
    private function getAllowedRelationKeys($modelInstance, array $field)
    {
        $optionsConstraint = $this->getRelationOptionsConstraint($field);

        if ($optionsConstraint === null) {
            return null;
        }

        return array_map(
            'strval',
            $this->getAllowedKeysFromOptionsResult($optionsConstraint($modelInstance->newQuery()), $modelInstance)
        );
    }

    /**
     * Get the closure that constrains the selectable options of a relation field, if any.
     *
     * @return callable|null
     */
    private function getRelationOptionsConstraint(array $field)
    {
        foreach (['relation_options_query', 'options'] as $attribute) {
            if (isset($field[$attribute]) && is_callable($field[$attribute])) {
                return $field[$attribute];
            }
        }

        if (isset($field['relation_options_query_source'])) {
            return $this->getRelationOptionsConstraintFromFetchSource($field['relation_options_query_source']);
        }

        // ajax fields (and fields with inline create) get their options from the fetch method
        // named after the field entity, the same one the field's fetch route points to
        if (($field['ajax'] ?? false) || isset($field['data_source']) || isset($field['inline_create'])) {
            $entity = isset($field['entity']) && is_string($field['entity']) ? $field['entity'] : ($field['name'] ?? null);

            try {
                $entity = $this->getOnlyRelationEntity($field);
            } catch (\Throwable) {
                // keep the entity as defined
            }

            return $this->getRelationOptionsConstraintFromFetchSource($entity);
        }

        return null;
    }

    /**
     * Resolve the options-constraining closure from a FetchOperation method name.
     *
     * @param  string  $source  The fetch method name, eg. "fetchCategory" (or the entity "category").
     * @return callable|null
     */
    private function getRelationOptionsConstraintFromFetchSource($source)
    {
        if (! is_string($source)) {
            return null;
        }

        $controller = $this->getControllerInstanceForFetchSource();

        if (! $controller || ! method_exists($controller, 'getRelationFetchQuery')) {
            return null;
        }

        $fetchMethod = Str::startsWith($source, 'fetch')
            ? $source
            : 'fetch'.Str::studly(Str::afterLast($source, '.'));

        $closure = $controller->getRelationFetchQuery($fetchMethod);

        return is_callable($closure) ? $closure : null;
    }

    /**
     * Get the controller handling the current request, if it exposes a fetch query.
     *
     * The save process runs inside the CrudController action, so the route's controller
     * is the instance whose `fetchXxx()` methods (added by the PRO FetchOperation) define
     * the allowed options. Returns null when there is no route/controller in context.
     *
     * @return object|null
     */
    private function getControllerInstanceForFetchSource()
    {
        $route = $this->getRequest()?->route();

        return $route && method_exists($route, 'getController') ? $route->getController() : null;
    }

    /**
     * Normalize the result of an option constraint closure to a plain list of allowed keys.
     *
     * The closure may return a query builder, a relation, an Eloquent/Support collection or
     * a plain array (a list of keys/models or an associative `[key => label]` options array).
     *
     * @param  mixed  $result
     * @param  Model  $modelInstance
     */
    private function getAllowedKeysFromOptionsResult($result, $modelInstance): array
    {
        $keyName = $modelInstance->getKeyName();

        if ($result instanceof EloquentBuilder
            || $result instanceof QueryBuilder
            || $result instanceof Relation) {
            return $result->pluck($keyName)->all();
        }

        if ($result instanceof EloquentCollection) {
            return $result->modelKeys();
        }

        if ($result instanceof SupportCollection) {
            $result = $result->all();
        }

        if (! is_array($result)) {
            return [];
        }

        // associative options array: [key => label]
        if (! array_is_list($result)) {
            return array_keys($result);
        }

        // list of keys or models
        return array_map(function ($option) use ($keyName) {
            if ($option instanceof Model) {
                return $option->getKey();
            }

            if (is_array($option) && array_key_exists($keyName, $option)) {
                return $option[$keyName];
            }

            return $option;
        }, $result);
    }

    private function handleManyRelationItemRemoval($modelInstance, $removedEntries, $relationDetails, $relationForeignKey)
    {
        $relationColumnIsNullable = $modelInstance->isColumnNullable($relationForeignKey);
        $forceDelete = $relationDetails['force_delete'] ?? false;
        $fallbackId = $relationDetails['fallback_id'] ?? false;

        // developer provided a fallback_id he knows what he's doing, just use it.
        if ($fallbackId) {
            return $removedEntries->update([$relationForeignKey => $fallbackId]);
        }

        // developer set force_delete => true, so we don't care if it's nullable or not,
        // we just follow developer's will
        if ($forceDelete) {
            return $removedEntries->lazy()->each->delete();
        }

        // get the default that could be set at database level.
        $dbColumnDefault = $modelInstance->getDbColumnDefault($relationForeignKey);

        // check if the relation foreign key is in casts, and cast it to the correct type
        if ($modelInstance->hasCast($relationForeignKey)) {
            $dbColumnDefault = match ($modelInstance->getCasts()[$relationForeignKey]) {
                'int', 'integer' => $dbColumnDefault = (int) $dbColumnDefault,
                default => $dbColumnDefault = $dbColumnDefault
            };
        }
        // if column is not nullable in database, and there is no column default (null),
        // we will delete the entry from the database, otherwise it will throw and ugly DB error.
        if (! $relationColumnIsNullable && $dbColumnDefault === null) {
            return $removedEntries->lazy()->each->delete();
        }

        // if column is nullable we just set it to the column default (null when it does exist, or the default value when it does).
        return $removedEntries->update([$relationForeignKey => $dbColumnDefault]);
    }

    /**
     * Handle HasMany/MorphMany relations when used as creatable entries in the crud.
     * By using repeatable field, developer can allow the creation of such entries
     * in the crud forms.
     *
     * @param  $entry  - eg: story
     * @param  $relation  - eg  story HasMany monsters
     * @param  $relationMethod  - eg: monsters
     * @param  $relationDetails  - eg: info about relation including submitted values
     * @return void
     */
    private function createManyEntries($entry, $relation, $relationMethod, $relationDetails)
    {
        $items = $relationDetails['values'][$relationMethod];

        $relatedModelLocalKey = $relation->getRelated()->getKeyName();

        $relatedItemsSent = [];

        foreach ($items as $item) {
            [$directInputs, $relationInputs] = $this->splitInputIntoDirectAndRelations($item, $relationDetails, $relationMethod);
            $directInputs = $this->getRelatedEntryInputs($directInputs, $relation, $relationDetails, $relationMethod);
            // for each item we get the inputs to create and the relations of it.
            $relatedModelLocalKeyValue = $item[$relatedModelLocalKey] ?? null;

            // we either find the matched entry by local_key (usually `id`), among the entries of this relation,
            // and update the values from the input or create a new item from input
            $relatedEntry = is_scalar($relatedModelLocalKeyValue) && $relatedModelLocalKeyValue !== ''
                ? $entry->{$relationMethod}()->where($relatedModelLocalKey, $relatedModelLocalKeyValue)->first()
                : null;

            if ($relatedEntry) {
                $relatedEntry->fill($directInputs)->save();
                $item = $relatedEntry;
            } else {
                $item = $entry->{$relationMethod}()->create($directInputs);
            }

            // we store the item local key so we can match them with database and check if any item was deleted
            $relatedItemsSent[] = $item->{$relatedModelLocalKey};

            // create the item relations if any.
            $this->createRelationsForItem($item, $relationInputs);
        }

        // use the collection of sent ids to match against database ids, delete the ones not found in the submitted ids.
        if (! empty($relatedItemsSent)) {
            // we perform the cleanup of removed database items
            $entry->{$relationMethod}()->whereNotIn($relatedModelLocalKey, $relatedItemsSent)->lazy()->each->delete();
        }
    }
}
