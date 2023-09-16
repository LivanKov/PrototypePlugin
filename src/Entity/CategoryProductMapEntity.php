<?php

namespace MyPlugin\Entity;

use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;
use Shopware\Core\System\Tag\TagCollection;
use Shopware\Core\Framework\DataAbstractionLayer\EntityCustomFieldsTrait;



class CategoryProductMapEntity extends Entity
{
    use EntityIdTrait;
    protected ?string $category;

    /**
     * @return int|null
     */


    /**
     * @return string|null
     */
    public function getCategory(): ?string
    {
        return $this->category;
    }

    /**
     * @param string|null $setting
     */
    public function setCategory(?string $category): void
    {
        $this->category = $category;
    }


}