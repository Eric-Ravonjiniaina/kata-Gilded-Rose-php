<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GoldenMasterTest extends TestCase
{
    private const NAMES = [
        '+5 Dexterity Vest',
        'Aged Brie',
        'Sulfuras, Hand of Ragnaros',
        'Backstage passes to a TAFKAL80ETC concert',
    ];
    private const DAYS = 3;
    private const REFERENCE = __DIR__ . '/golden-master.txt';

    public function testBehaviorMatchesTheGoldenMaster(): void
    {
        $actual = $this->simulate();

        if (getenv('GOLDEN_UPDATE') === '1') {
            file_put_contents(self::REFERENCE, $actual);
        }

        $this->assertSame(file_get_contents(self::REFERENCE), $actual);
    }

    private function simulate(): string
    {
        $out = '';
        foreach (self::NAMES as $name) {
            for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
                for ($quality = 0; $quality <= 50; $quality++) {
                    $out .= $this->simulateOne($name, $sellIn, $quality);
                }
            }
        }
        for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
            $out .= $this->simulateOne('Sulfuras, Hand of Ragnaros', $sellIn, 80);
        }

        return $out;
    }

    private function simulateOne(string $name, int $sellIn, int $quality): string
    {
        $item = new Item($name, $sellIn, $quality);
        $app = new GildedRose([$item]);
        $line = (string) $item;
        for ($day = 1; $day <= self::DAYS; $day++) {
            $app->updateQuality();
            $line .= " -> {$item->sellIn},{$item->quality}";
        }

        return $line . "\n";
    }
}