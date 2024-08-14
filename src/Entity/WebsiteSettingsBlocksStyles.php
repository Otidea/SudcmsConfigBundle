<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Sulu\Bundle\MediaBundle\Entity\MediaInterface;
use Sulu\Component\Persistence\Model\AuditableInterface;
use Sulu\Component\Persistence\Model\AuditableTrait;
use Sulu\Component\Persistence\Model\TimestampableTrait;

#[ORM\Entity]
#[ORM\Table(name: 'sudcms_website_settings_blocks_styles')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsBlocksStyles implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-blocks-styles';
    public const RESOURCE_KEY = 'website_settings_blocks_styles';
    public const FORM_KEY = 'website_settings_blocks_styles_details';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 50, nullable: false)]
    private string $blockType;

    #[ORM\ManyToOne(targetEntity: MediaInterface::class)]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?MediaInterface $image = null;

    #[ORM\Column(type: Types::STRING, length: 50, unique: true, nullable: false)]
    private string $twigFile;

    #[ORM\Column(type: Types::STRING, length: 50, nullable: false)]
    private string $animation;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false)]
    private bool $isActive = true;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBlockType(): string
    {
        return $this->blockType;
    }

    public function setBlockType(string $blockType): self
    {
        $this->blockType = $blockType;

        return $this;
    }

    public function getImage(): ?MediaInterface
    {
        return $this->image;
    }

    public function setImage(?MediaInterface $image): self
    {
        $this->image = $image;

        return $this;
    }

    public function getTwigFile(): string
    {
        return $this->twigFile;
    }

    public function setTwigFile(string $twigFile): self
    {
        $this->twigFile = $twigFile;

        return $this;
    }

    public function getAnimation(): string
    {
        return $this->animation;
    }

    public function setAnimation(string $animation): self
    {
        $this->animation = $animation;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setActive(bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }
}
