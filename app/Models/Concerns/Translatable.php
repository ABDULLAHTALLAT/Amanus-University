<?php

namespace App\Models\Concerns;

/**
 * Reads "name" as "name_en" while the page is shown in English, falling back to the Arabic
 * text when no translation was entered. Writes are never redirected, so the dashboard
 * (always Arabic) edits the original columns.
 *
 * Models list their translatable attributes in a $translatable property.
 *
 * @author abdullah
 */
trait Translatable
{
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if (app()->getLocale() === 'en' && in_array($key, $this->translatable ?? [], true)) {
            $english = parent::getAttribute($key.'_en');
            if (is_string($english) && trim(strip_tags($english)) !== '') {
                return $english;
            }
        }

        return $value;
    }

    /** @return list<string> */
    public function translatableAttributes(): array
    {
        return $this->translatable ?? [];
    }
}
