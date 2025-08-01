<?php

namespace WatcharakonP\LaravelCreatorUpdater;

use Illuminate\Support\ServiceProvider;

class LaravelCreatorUpdaterServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {
    // Publish migrations
    $this->publishes([
      __DIR__ . '/../database/migrations/' => database_path('migrations'),
    ], 'migrations');
  }
}
