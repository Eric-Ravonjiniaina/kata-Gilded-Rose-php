<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Chooses the ItemUpdater matching an item.
 */
final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
    private const CONJURED_PREFIX = 'Conjured';

    private const NORMAL_DAILY_RATE = 1;
    private const CONJURED_DAILY_RATE = 2;

    /** @var array<string, ItemUpdater> */
    private array $updatersByName;
    private ItemUpdater $defaultUpdater;
    private ItemUpdater $conjuredUpdater;

    public function __construct()
    {
        $this->updatersByName = [
            self::AGED_BRIE => new AgedBrieUpdater(),
            self::SULFURAS => new SulfurasUpdater(),
            self::BACKSTAGE_PASS => new BackstagePassUpdater(),
        ];
        $this->defaultUpdater = new DegradingItemUpdater(self::NORMAL_DAILY_RATE);
        $this->conjuredUpdater = new DegradingItemUpdater(self::CONJURED_DAILY_RATE);
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        if (isset($this->updatersByName[$item->name])) {
            return $this->updatersByName[$item->name];
        }

        return str_starts_with($item->name, self::CONJURED_PREFIX)
            ? $this->conjuredUpdater
            : $this->defaultUpdater;
    }
}