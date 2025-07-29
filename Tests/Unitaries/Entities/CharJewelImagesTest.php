<?php

declare (strict_types = 1);

use GenshinTeam\Entities\CharJewelImage;
use PHPUnit\Framework\TestCase;

class CharJewelImageTest extends TestCase
{
    public function testValidConstruction(): void
    {
        $image = new CharJewelImage("Étoile brillante", "images/stars/shine_path", CharJewelImage::RARITY_4, 7);
        $this->assertSame("Étoile brillante", $image->getName());
        $this->assertSame("images/stars/shine_path", $image->getImagePath());
        $this->assertSame(CharJewelImage::RARITY_4, $image->getRarity());
        $this->assertSame(7, $image->getElementId());
    }

    public function testInvalidNameThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new CharJewelImage("!!", "images/path", CharJewelImage::RARITY_3, 1);
    }

    public function testInvalidImagePathThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new CharJewelImage("Valid Name", "images/with space.jpg", CharJewelImage::RARITY_3, 1);
    }

    public function testInvalidRarityThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new CharJewelImage("Étoile", "images/path", 6, 1);
    }

    public function testInvalidJewelIdThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new CharJewelImage("Étoile", "images/path", CharJewelImage::RARITY_3, -1);
    }

    public function testSettersUpdateValuesCorrectly(): void
    {
        $image = new CharJewelImage("Nom", "images/pic", CharJewelImage::RARITY_2, 1);
        $image->setName("Éclair Argenté");
        $image->setImagePath("assets/jewels/path");
        $image->setRarity(CharJewelImage::RARITY_5);
        $image->setElementId(99);

        $this->assertSame("Éclair Argenté", $image->getName());
        $this->assertSame("assets/jewels/path", $image->getImagePath());
        $this->assertSame(CharJewelImage::RARITY_5, $image->getRarity());
        $this->assertSame(99, $image->getElementId());
    }

    public function testSetNameThrowsExceptionWithInvalidName(): void
    {
        $image = new CharJewelImage("Valid Name", "images/path", CharJewelImage::RARITY_3, 1);
        $this->expectException(\InvalidArgumentException::class);
        $image->setName("$$$");
    }

    public function testSetImagePathThrowsExceptionWithInvalidPath(): void
    {
        $image = new CharJewelImage("Valid Name", "images/path", CharJewelImage::RARITY_3, 1);
        $this->expectException(\InvalidArgumentException::class);
        $image->setImagePath("bad path/with space");
    }

    public function testSetRarityThrowsExceptionWithInvalidRarity(): void
    {
        $image = new CharJewelImage("Valid Name", "images/path", CharJewelImage::RARITY_3, 1);
        $this->expectException(\InvalidArgumentException::class);
        $image->setRarity(6);
    }

    public function testSetJewelIdThrowsExceptionWithNegativeValue(): void
    {
        $image = new CharJewelImage("Valid Name", "images/path", CharJewelImage::RARITY_3, 1);
        $this->expectException(\InvalidArgumentException::class);
        $image->setElementId(-5);
    }

    public function testGetIdCharJewelImageReturnsExpectedValue(): void
    {
        $image = new CharJewelImage("Nom", "images/test", CharJewelImage::RARITY_2, 10, 42);
        $this->assertSame(42, $image->getId());
    }

    public function testGetAvailableRaritiesReturnsAllValidValues(): void
    {
        $expected = [
            CharJewelImage::RARITY_2,
            CharJewelImage::RARITY_3,
            CharJewelImage::RARITY_4,
            CharJewelImage::RARITY_5,
        ];
        $this->assertSame($expected, CharJewelImage::getAvailableRarities());
    }
}
