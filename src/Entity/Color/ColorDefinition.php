<?php

namespace MyPlugin\Entity\Color;

use MyPlugin\Entity\ColorProduct\ColorProductDefinition;
use MyPlugin\Entity\Translation\ColorTranslationDefinition;
use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToManyAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\TranslatedField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\TranslationsAssociationField;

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
            (new StringField('color','color'))->addFlags(new Required()),
            new TranslatedField('name'),
            new TranslationsAssociationField(
                ColorTranslationDefinition::class,
                'color_id'
            ),
            new ManyToManyAssociationField('products', ProductDefinition::class, ColorProductDefinition::class, 'color_id', 'product_id')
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