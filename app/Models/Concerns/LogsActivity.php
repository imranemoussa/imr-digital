<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Trace dans le journal d'activité chaque création, modification et suppression
 * effectuée par un utilisateur connecté (administration).
 *
 * Un modèle peut exclure des colonnes via la propriété $activityIgnored.
 */
trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(fn (Model $model) => static::recordActivity($model, 'created'));
        static::updated(fn (Model $model) => static::recordActivity($model, 'updated'));
        static::deleted(fn (Model $model) => static::recordActivity($model, 'deleted'));
    }

    protected static function recordActivity(Model $model, string $event): void
    {
        if (! auth()->check()) {
            return;
        }

        $ignored = array_merge(['created_at', 'updated_at'], property_exists($model, 'activityIgnored') ? $model->activityIgnored : []);
        $properties = null;

        if ($event === 'updated') {
            $changes = array_diff_key($model->getChanges(), array_flip($ignored));

            if ($changes === []) {
                return;
            }

            $properties = ['fields' => array_keys($changes)];
        }

        ActivityLog::query()->create([
            'user_id' => auth()->id(),
            'event' => $event,
            'subject_type' => $model->getMorphClass(),
            'subject_id' => $model->getKey(),
            'description' => Str::limit(static::activityLabel($model), 180),
            'properties' => $properties,
            'ip_address' => request()?->ip(),
        ]);
    }

    protected static function activityLabel(Model $model): string
    {
        foreach (['name', 'title', 'full_name', 'version', 'subject', 'author_name'] as $attribute) {
            $value = $model->getAttributes()[$attribute] ?? null;

            if (filled($value) && is_scalar($value)) {
                return (string) $value;
            }
        }

        return class_basename($model).' #'.$model->getKey();
    }
}
