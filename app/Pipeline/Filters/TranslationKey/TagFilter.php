<?php

declare(strict_types=1);

namespace App\Pipeline\Filters\TranslationKey;

use App\Pipeline\Filters\Contracts\PipelineFilter;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final readonly class TagFilter implements PipelineFilter
{
    /**
     * @param Collection<int, int> $tags
     */
    public function __construct(
        private Collection $tags,
    ) {}

    public function handle(Builder $builder, Closure $next): mixed
    {
        $builder->when(
            value: $this->tags->isNotEmpty(),
            callback: fn (Builder $query) => $query->whereHas('tags', fn (Builder $builder) => $builder->whereIn('id', $this->tags->toArray()))
        );

        return $next($builder);
    }
}
