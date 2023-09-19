<?php

namespace MyPlugin\Entity\Translation;

use MyPlugin\Entity\Color\ColorDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityTranslationDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;

class ColorTranslationDefinition extends EntityTranslationDefinition
{
    public const ENTITY_NAME = 'mpx_inspiration_translation';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getParentDefinitionClass(): string
    {
        return ColorDefinition::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new StringField('name', 'name'))->addFlags(new Required()),
        ]);
    }

    public function getEntityClass(): string
    {
        return ColorTranslationEntity::class;
    }

    public function getCollectionClass(): string
    {
        return ColorTranslationCollection::class;
    }
}