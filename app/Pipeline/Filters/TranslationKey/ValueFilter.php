<?php

declare(strict_types=1);

namespace App\Pipeline\Filters\TranslationKey;

use App\Pipeline\Filters\Contracts\PipelineFilter;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Stringable;

final readonly class ValueFilter implements PipelineFilter
{
    public function __construct(
        private Stringable $value,
    ) {}

    public function handle(Builder $builder, Closure $next): mixed
    {
        $builder->when(
            value: $this->value->isNotEmpty(),
            callback: fn (Builder $query) => $query->whereHas('locales', fn (Builder $builder) => $builder->where('translation_key_locale.value', 'LIKE', "%{$this->value->toString()}%"))
        );

        return $next($builder);
    }
}
