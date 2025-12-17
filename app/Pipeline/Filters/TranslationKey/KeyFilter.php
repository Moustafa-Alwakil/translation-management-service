<?php

declare(strict_types=1);

namespace App\Pipeline\Filters\TranslationKey;

use App\Pipeline\Filters\Contracts\PipelineFilter;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Stringable;

final readonly class KeyFilter implements PipelineFilter
{
    public function __construct(
        private Stringable $name,
    ) {}

    public function handle(Builder $builder, Closure $next): mixed
    {
        $builder->when(
            value: $this->name->isNotEmpty(),
            callback: fn (Builder $query) => $query->whereLike('key', "%{$this->name->toString()}%")
        );

        return $next($builder);
    }
}
