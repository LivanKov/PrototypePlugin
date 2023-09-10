<?php

namespace MyPlugin\Entity;

use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
class CategoryProductMapDefinition extends EntityDefinition
{

    public const ENTITY_NAME = 'mrpix_inspiration_plugin';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id','id')),
            (new StringField('setting','setting'))

        ]);
    }

    public function getEntityClass() : string
    {
        return CategoryProductMapEntity::class;
    }

    public function getCollectionClass():string
    {
        return CategoryProductMapCollection::class;
    }



}