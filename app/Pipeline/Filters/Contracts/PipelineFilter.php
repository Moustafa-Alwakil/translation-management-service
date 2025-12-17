<?php

declare(strict_types=1);

namespace App\Pipeline\Filters\Contracts;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

interface PipelineFilter
{
    /**
     * @param Builder<Model> $builder
     */
    public function handle(Builder $builder, Closure $next): mixed;
}
