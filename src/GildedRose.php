<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {

            if ($this->isSulfuras($item)) {
                continue;
            }

            $this->updateItemQuality($item);
            $item->sellIn--;

            if ($item->sellIn < 0) {
                $this->updateExpiredItemQuality($item);
            }

            $this->clampQuality($item);
        }
    }

    private function updateExpiredItemQuality(Item $item): void
    {
        if ($this->isAgedBrie($item)) {
            $item->quality++;
            return;
        }

        if ($this->isBackstagePass($item)) {
            $item->quality = 0;
            return;
        }

        $degrade = $this->isConjured($item) ? 2 : 1;
        $item->quality -= $degrade;
    }

    private function clampQuality(Item $item): void
    {
        $item->quality = max(0, min(50, $item->quality));
    }

    private function updateItemQuality(Item $item): void
    {
        if ($this->isAgedBrie($item)) {
            $item->quality++;
            return;
        }

        if ($this->isBackstagePass($item)) {
            $item->quality++;

            if ($item->sellIn <= 10) {
                $item->quality++;
            }

            if ($item->sellIn <= 5) {
                $item->quality++;
            }

            return;
        }

        $degrade = $this->isConjured($item) ? 2 : 1;
        $item->quality -= $degrade;
    }

    private function isAgedBrie(Item $item): bool
    {
        return $item->name === 'Aged Brie';
    }

    private function isBackstagePass(Item $item): bool
    {
        return $item->name === 'Backstage passes to a TAFKAL80ETC concert';
    }

    private function isSulfuras(Item $item): bool
    {
        return $item->name === 'Sulfuras, Hand of Ragnaros';
    }

    private function isConjured(Item $item): bool
    {
        return $item->name === 'Conjured Mana Cake';
    }
}
