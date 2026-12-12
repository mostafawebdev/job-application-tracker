<?php

declare(strict_types=1);

namespace App\Enums;

enum Stage: string
{
    case Wishlist = 'wishlist';
    case Applied = 'applied';
    case Screening = 'screening';
    case Interview = 'interview';
    case Offer = 'offer';
    case Rejected = 'rejected';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Wishlist => 'Wishlist',
            self::Applied => 'Applied',
            self::Screening => 'Screening',
            self::Interview => 'Interview',
            self::Offer => 'Offer',
            self::Rejected => 'Rejected',
            self::Archived => 'Archived',
        };
    }

    /**
     * Stages shown on the board, in pipeline order.
     *
     * @return list<self>
     */
    public static function board(): array
    {
        return [self::Wishlist, self::Applied, self::Screening, self::Interview, self::Offer];
    }

    public function isClosed(): bool
    {
        return $this === self::Rejected || $this === self::Archived;
    }

    public function next(): ?self
    {
        $stages = self::board();
        $position = array_search($this, $stages, true);

        if ($position === false || $position === count($stages) - 1) {
            return null;
        }

        return $stages[$position + 1];
    }

    public function previous(): ?self
    {
        $stages = self::board();
        $position = array_search($this, $stages, true);

        if ($position === false || $position === 0) {
            return null;
        }

        return $stages[$position - 1];
    }
}
