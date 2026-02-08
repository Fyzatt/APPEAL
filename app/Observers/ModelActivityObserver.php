<?php

namespace App\Observers;

use App\Models\LogAktivitas;
use Illuminate\Support\Str;

class ModelActivityObserver
{
    protected function write($model, $action)
    {
        try {
            $userId = auth()->check() ? auth()->user()->id_user ?? auth()->id() : null;
        } catch (\Exception $e) {
            $userId = null;
        }

        // If there is no authenticated user, attempt to infer the user id:
        // - If the model itself is a User (registration), use the newly created user's id
        // - If the model has an 'id_user' attribute (owner), use that
        if (empty($userId)) {
            // model primary key name
            $pkName = $model->getKeyName();
            if ($model instanceof \App\Models\User) {
                $userId = $model->{$pkName} ?? null;
            } elseif (!empty($model->getAttribute('id_user'))) {
                $userId = $model->getAttribute('id_user');
            }
        }

        $modelName = class_basename($model);
        $pkName = $model->getKeyName();
        $pk = $model->{$pkName} ?? null;

        $desc = ucfirst($action) . ' ' . $modelName;
        if ($pk) {
            $desc .= ' (id: ' . $pk . ')';
        }

        // Optionally include changed attributes for updates
        if ($action === 'memperbarui') {
            $changes = $model->getChanges();
            if (!empty($changes)) {
                $attrs = [];
                foreach ($changes as $k => $v) {
                    $attrs[] = $k . ': ' . (is_scalar($v) ? $v : json_encode($v));
                }
                $desc .= ' — perubahan: ' . implode(', ', $attrs);
            }
        }

        // If we still don't have a user id, skip creating the activity log to avoid DB constraint errors.
        if (empty($userId)) {
            return;
        }

        LogAktivitas::create([
            'id_user' => $userId,
            'aktivitas' => $desc,
            'waktu' => now(),
        ]);
    }

    public function created($model)
    {
        $this->write($model, 'menambah');
    }

    public function updated($model)
    {
        $this->write($model, 'memperbarui');
    }

    public function deleted($model)
    {
        $this->write($model, 'menghapus');
    }
}
