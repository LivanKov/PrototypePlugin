<?php

namespace MyPlugin\Entity\Translation;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @method void                          add(ColorTranslationEntity $entity)
 * @method void                          set(string $key, ColorTranslationEntity $entity)
 * @method ColorTranslationEntity[]    getIterator()
 * @method ColorTranslationEntity[]    getElements()
 * @method ColorTranslationEntity|null get(string $key)
 * @method ColorTranslationEntity|null first()
 * @method ColorTranslationEntity|null last()
 */
class ColorTranslationCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return ColorTranslationEntity::class;
    }
}
