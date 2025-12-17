<?php

declare(strict_types=1);

namespace App\Models;

use App\Http\Resources\V1\LocaleResource;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property-read object{
 *     'value': string
 * } $pivot
 */
#[UseResource(LocaleResource::class)]
final class Locale extends Model
{
    protected $fillable = [
        'code',
    ];

    /**
     * @return BelongsToMany<TranslationKey, $this>
     */
    public function translationKeys(): BelongsToMany
    {
        return $this->belongsToMany(TranslationKey::class, 'translation_key_locale')
            ->withPivot([
                'value',
            ]);
    }
}
