<?php

namespace MyPlugin\Entity\Color;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

class ColorCollection extends EntityCollection
{

    public function getExpectedClass() : string
    {
        return ColorEntity::class;
    }

}