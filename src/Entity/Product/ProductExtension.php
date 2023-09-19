<?php

namespace MyPlugin\Entity\Product;

use MyPlugin\Entity\Color\ColorDefinition;
use MyPlugin\Entity\ColorProduct\ColorProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityExtension;
use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToManyAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToOneAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Inherited;
class ProductExtension extends EntityExtension
{


    public function extendFields(FieldCollection $collection):void
    {
        $collection->add(
            (new ManyToManyAssociationField(
                'colors',
                ColorDefinition::class,
                ColorProductDefinition::class,
                'product_id',
                'color_id'
            ))->addFlags(new Inherited())
        );
    }


    public function getDefinitionClass(): string
    {
        return ProductDefinition::class;
    }
}