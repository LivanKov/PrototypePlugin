<?php

namespace MyPlugin\Entity\Color;

use MyPlugin\Entity\ColorProduct\ColorProductDefinition;
use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToManyAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;

class ColorDefinition extends EntityDefinition
{

    public const ENTITY_NAME = 'mpx_inspiration_data';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new Required(), new PrimaryKey()),
            (new StringField('color','color')),
            (new TranslatedField('name'))->addFlags(new ApiAware(), new Required()),
            (new TranslationsAssociationField(
                ExampleTranslationDefinition::class,
                'color_id'
            ))->addFlags(new ApiAware(), new Required()),
            new ManyToManyAssociationField('products', ProductDefinition::class, ColorProductDefinition::class, 'color', 'product_id')
        ]);
    }

    public function getEntityClass() : string
    {
        return ColorEntity::class;
    }

    public function getCollectionClass():string
    {
        return ColorCollection::class;
    }



}