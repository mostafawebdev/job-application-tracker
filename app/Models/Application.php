<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Stage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'company',
        'role',
        'location',
        'source',
        'url',
        'salary_range',
        'stage',
        'applied_at',
        'next_follow_up_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'stage' => Stage::class,
            'applied_at' => 'date',
            'next_follow_up_at' => 'date',
            'closed_at' => 'datetime',
        ];
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ApplicationNote::class)->latest();
    }

    public function stageEvents(): HasMany
    {
        return $this->hasMany(StageEvent::class)->latest();
    }

    /**
     * Open cards whose follow-up date is today or already past.
     */
    public function scopeDueFollowUp($query)
    {
        return $query
            ->whereNotNull('next_follow_up_at')
            ->whereDate('next_follow_up_at', '<=', today()->toDateString())
            ->whereNull('closed_at');
    }

    public function isOverdue(): bool
    {
        return $this->next_follow_up_at !== null
            && $this->next_follow_up_at->toDateString() < today()->toDateString();
    }

    public function isDueToday(): bool
    {
        return $this->next_follow_up_at !== null
            && $this->next_follow_up_at->toDateString() === today()->toDateString();
    }

    /**
     * Moves the card and records the move so the history survives.
     */
    public function moveTo(Stage $stage): void
    {
        $from = $this->stage;

        if ($from === $stage) {
            return;
        }

        $this->stage = $stage;
        $this->closed_at = $stage->isClosed() ? now() : null;

        if ($stage->isClosed()) {
            $this->next_follow_up_at = null;
        }

        $this->save();

        $this->stageEvents()->create([
            'from_stage' => $from->value,
            'to_stage' => $stage->value,
        ]);
    }
}
