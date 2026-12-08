<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyProfile extends Model
{
    public const KEY_ORG_STRUCTURE_IMAGE = 'organization_structure_image';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $record = static::where('key', $key)->first();

        if (! $record || $record->value === null || $record->value === '') {
            return $default;
        }

        return $record->value;
    }

    public static function setValue(string $key, ?string $value): self
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
