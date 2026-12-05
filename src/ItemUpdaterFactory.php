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
        $this->defaultUpdater = new NormalItemUpdater();
        $this->conjuredUpdater = new ConjuredItemUpdater();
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