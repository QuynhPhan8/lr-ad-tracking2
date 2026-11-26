<?php

namespace App\Providers;

use App\Modules\Cms\Models\Category;
use App\Modules\Cms\Models\Post;
use App\Modules\Cms\Policies\CategoryPolicy;
use App\Modules\Cms\Policies\PostPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class PolicyServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Gate::policy(Post::class, PostPolicy::class);
    }
}
