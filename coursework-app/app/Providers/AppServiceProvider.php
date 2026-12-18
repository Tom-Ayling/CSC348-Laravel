<?php

namespace App\Providers;

use App\Contracts\RecipeInspirationSource;
use App\Models\Comment;
use App\Models\Recipe;
use App\Models\User;
use App\Services\TheMealDbClient;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(RecipeInspirationSource::class, fn (): TheMealDbClient => new TheMealDbClient(
            Http::baseUrl(config('services.mealdb.base_url'))
                ->timeout(config('services.mealdb.timeout'))
                ->retry(2, 200)
                ->acceptJson(),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureModeration();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    /**
     * Short names for polymorphic types and the gate for moderator pages
     */
    protected function configureModeration(): void
    {
        Relation::morphMap([
            'recipe' => Recipe::class,
            'comment' => Comment::class,
        ]);

        Gate::define('moderate', fn (User $user): bool => $user->isModerator());
    }
}
