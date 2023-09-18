<?php

namespace MyPlugin\Entity\Product;

use MyPlugin\Entity\Color\ColorDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityExtension;
use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToManyAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToOneAssociationField;
class ProductExtension extends EntityExtension
{


    public function extendFields(FieldCollection $collection):void
    {
    }


    public function getDefinitionClass(): string
    {
        return ProductDefinition::class;
    }
}