<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\PermissionRegistrar;

class PermissionObserver
{
    public function saved(Model $model)
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if (method_exists($model, 'forgetCachedPermissions')) {
            $model->forgetCachedPermissions();
        }

        if (method_exists($model, 'users')) {
            $model->users()->get()->each->forgetCachedPermissions();
        }
    }

    public function deleted(Model $model)
    {
        $this->saved($model);
    }
}
