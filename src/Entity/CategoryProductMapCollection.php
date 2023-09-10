<?php

namespace MyPlugin\Entity;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;
class CategoryProductMapCollection extends EntityCollection
{

    public function getExpectedClass() : string
    {
        return CategoryProductMapEntity::class;
    }

}