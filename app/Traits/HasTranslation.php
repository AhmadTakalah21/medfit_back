<?php

namespace App\Traits;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

trait HasTranslation
{
    public function currentTranslation()
    {
        return $this->hasOne($this->resolveTranslationModel())
            ->where('locale', app()->getLocale());
    }

    public function translations()
    {
        return $this->hasMany($this->resolveTranslationModel());
    }
    public function translate($locale)
    {
        return $this->translations->where('locale', $locale)->first();
    }

    /**
     * Dynamically create or update translations for the model.
     *
     * @param array $data The data sent from the form, typically containing fields like name[en], description[ar], etc.
     * @param array $translatableFields The fields that are translatable (optional; if not provided, they will be inferred)
     * @param bool $update If true, existing translations will be updated (deleted and re-inserted); if false, new translations will be created
     * @return void
     */
    public function syncTranslations(array $data, array $translatableFields = [], bool $update = false)
    {
        // Resolve the translation model class name
        $translationModel = $this->resolveTranslationModel();

        // Determine translatable fields if none are provided
        if (empty($translatableFields)) {
            $translatableFields = $this->getTranslatableFields($translationModel);
        }

        // Prepare the translations data
        $translations = [];

        // Extract locales from one of the translatable fields (e.g., name[en], name[ar])
        $locales = Arr::has($data, $translatableFields[0])
            ? array_keys(Arr::get($data, $translatableFields[0], []))
            : [];

        foreach ($locales as $locale) {
            $translationData = [
                $this->getForeignKey() => $this->id,
                'locale' => $locale,
            ];

            // Add translatable fields to the translation data
            foreach ($translatableFields as $field) {
                $translationData[$field] = Arr::get($data, "$field.$locale", '');
            }

            $translations[] = $translationData;
        }

        // If updating, remove existing translations
        if ($update) {
            // Delete old translations to avoid duplicates
            $this->translations()->delete();
        }

        // Insert new translations
        if (!empty($translations)) {
            $this->translations()->insert($translations);
        }
    }

    /**
     * Retrieve the translatable fields from the translation model.
     *
     * @param string $translationModel The class name of the translation model
     * @return array An array of translatable field names
     */
    protected function getTranslatableFields($translationModel)
    {
        // Create a temporary instance of the translation model
        $instance = new $translationModel();

        // Retrieve all columns from the translation table, excluding base fields
        $columns = DB::getSchemaBuilder()->getColumnListing($instance->getTable());

        return array_diff($columns, [
            'id',
            $this->getForeignKey(),
            'locale'
        ]);
    }
    protected function resolveTranslationModel()
    {
        return get_class($this) . 'Translation';
    }
}
