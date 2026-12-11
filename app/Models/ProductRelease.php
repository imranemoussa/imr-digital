<?php

namespace App\Models;

use App\Enums\ReleaseStatus;
use App\Enums\ReleaseType;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Version d'un logiciel : de la planification au déploiement (feuille de route
 * et journal des nouveautés publié sur la landing page).
 */
class ProductRelease extends Model
{
    use LogsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => ReleaseType::class,
            'status' => ReleaseStatus::class,
            'planned_for' => 'date',
            'released_at' => 'datetime',
            'changes' => 'array',
            'is_public' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $release) {
            $release->created_by ??= auth()->id();
        });

        static::saving(function (self $release) {
            if ($release->status === ReleaseStatus::Released && $release->released_at === null) {
                $release->released_at = now();
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePending(Builder $query): void
    {
        $query->whereIn('status', ReleaseStatus::pending());
    }

    public function isOverdue(): bool
    {
        return $this->status !== ReleaseStatus::Released
            && $this->planned_for !== null
            && $this->planned_for->isPast()
            && ! $this->planned_for->isToday();
    }
}
