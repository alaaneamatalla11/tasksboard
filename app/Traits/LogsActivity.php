<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            $model->storeActivity('created');
        });

        static::updated(function ($model) {
            $changes = [
                'old' => array_intersect_key($model->getOriginal(), $model->getChanges()),
                'new' => $model->getChanges()
            ];
            $model->storeActivity('updated', $changes);
        });

        static::deleted(function ($model) {
            $model->storeActivity('deleted');
        });
    }

    public function log(string $action, string $description, array $changes = null)
    {
        $this->storeActivity($action, $changes, $description);
    }


    protected function storeActivity(string $action, array $changes = null, string $description = null)
{
    ActivityLog::create([
        'user_id'    => Auth::check() ? Auth::id() : null,
        'action'     => $action,
        'model_type' => get_class($this),
        'model_id'   => $this->id,
        'description'=> $description ?? $this->getActivityDescription($action),
        'changes'    => $changes ? json_encode($changes, JSON_UNESCAPED_UNICODE) : null,
    ]);
}

    protected function getActivityDescription(string $action): string
    {
        return match ($action) {
            'created' => "Created {$this->getTable()} with ID #{$this->id}",
            'updated' => "Updated {$this->getTable()} with ID #{$this->id}",
            'deleted' => "Deleted {$this->getTable()} with ID #{$this->id}",
            default   => "Performed {$action} on {$this->getTable()}",
        };
    }



}
