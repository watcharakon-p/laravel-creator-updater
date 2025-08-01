<?php

namespace WatcharakonP\LaravelCreatorUpdater;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait HasCreatorAndUpdater
{
  /**
   * The "booting" method of the trait.
   */
  protected static function bootHasCreatorAndUpdater(): void
  {
    // updating created_by and updated_by when model is created
    static::creating(function (Model $model) {

      if (Auth::check()) {
        if (!$model->isDirty('created_by')) {
          $model->created_by = Auth::id();
        }
        if (!$model->isDirty('updated_by')) {
          $model->updated_by = Auth::id();
        }
      }
    });

    // updating updated_by when model is updated
    static::updating(function (Model $model) {
      if(Auth::check()) {
        if (!$model->isDirty('updated_by')) {
          $model->updated_by = Auth::id();
        }
      }
    });
  }


  public function creator()
  {
    return $this->belongsTo(User::class, 'created_by', 'id');
  }

  public function updater()
  {
    return $this->belongsTo(User::class, 'updated_by', 'id');
  }
}
