<?php

declare (strict_types = 1);

namespace GenshinTeam\Models;

class CharJewelImageModel extends AbstractCrudModel
{
    protected string $table     = 'zell_char_jewel_images';
    protected string $idField   = 'id_char_jewel_image';
    public const ALLOWED_FIELDS = ['id_char_jewel_image', 'name', 'image_path', 'rarity', 'id_element'];
}
