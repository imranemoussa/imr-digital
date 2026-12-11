<?php

namespace App\Models;

use App\Enums\LeadStatus;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Demande de démonstration envoyée depuis une landing page (piste commerciale).
 */
class DemoRequest extends Model
{
    use LogsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => LeadStatus::class,
            'scheduled_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return array<string, string>
     */
    public static function companySizes(): array
    {
        return [
            '1-10' => '1 à 10 salariés',
            '11-50' => '11 à 50 salariés',
            '51-200' => '51 à 200 salariés',
            '201-500' => '201 à 500 salariés',
            '500+' => 'Plus de 500 salariés',
        ];
    }
}
