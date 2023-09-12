<?php

namespace MyPlugin\Entity;

use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;
use Shopware\Core\System\Tag\TagCollection;


class CategoryProductMapEntity extends Entity
{

    protected ?int $myVar;
    protected ?string $setting;

    /**
     * @return int|null
     */
    public function getMyVar(): ?int
    {
        return $this->myVar;
    }

    /**
     * @return string|null
     */
    public function getSetting(): ?string
    {
        return $this->setting;
    }

    /**
     * @param int|null $myVar
     */
    public function setMyVar(?int $myVar): void
    {
        $this->myVar = $myVar;
    }

    /**
     * @param string|null $setting
     */
    public function setSetting(?string $setting): void
    {
        $this->setting = $setting;
    }


}