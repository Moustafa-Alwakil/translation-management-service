<?php

declare(strict_types=1);

namespace App\Models;

use App\Http\Resources\V1\TranslationKeyResource;
use Database\Factories\TranslationKeyFactory;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[UseResource(TranslationKeyResource::class)]
final class TranslationKey extends Model
{
    /** @use HasFactory<TranslationKeyFactory> */
    use HasFactory;

    protected $fillable = [
        'key',
    ];

    /**
     * @return BelongsToMany<Locale, $this>
     */
    public function locales(): BelongsToMany
    {
        return $this->belongsToMany(Locale::class, 'translation_key_locale')
            ->withPivot([
                'value',
            ]);
    }

    /**
     * @return BelongsToMany<Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'translation_key_tag');
    }
}
