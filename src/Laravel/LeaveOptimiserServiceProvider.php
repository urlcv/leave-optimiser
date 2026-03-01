<?php

declare(strict_types=1);

namespace URLCV\LeaveOptimiser\Laravel;

use Illuminate\Support\ServiceProvider;

class LeaveOptimiserServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'leave-optimiser');
    }
}
