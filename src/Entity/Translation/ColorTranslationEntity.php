<?php

namespace MyPlugin\Entity\Translation;
use MyPlugin\Entity\Color\ColorEntity;
use Shopware\Core\Framework\DataAbstractionLayer\TranslationEntity;


class ColorTranslationEntity extends TranslationEntity
{
    protected string $exampleId;

    protected ?string $name;

    protected ColorEntity $example;

    public function getExampleId(): string
    {
        return $this->exampleId;
    }

    public function setExampleId(string $exampleId): void
    {
        $this->exampleId = $exampleId;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getExample(): ColorEntity
    {
        return $this->example;
    }

    public function setExample(ColorEntity $example): void
    {
        $this->example = $example;
    }
}