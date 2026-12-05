<?php

declare(strict_types=1);

namespace GildedRose;

final class ConjuredItemUpdater extends BaseItemUpdater
{
    private const DAILY_LOSS = 2;

    protected function updateQualityForTheDay(Item $item): void
    {
        $this->decreaseQuality($item, self::DAILY_LOSS);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->decreaseQuality($item, self::DAILY_LOSS);
    }
}