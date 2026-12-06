<?php

namespace App\Models\Concerns;

trait HasLocalizedContent
{
    public function localizedContent(string $attribute): ?string
    {
        $localizedAttribute = app()->isLocale('en') ? $attribute.'_en' : $attribute;
        $value = $this->getAttribute($localizedAttribute);

        return is_string($value) && trim($value) !== '' ? $value : null;
    }
}
