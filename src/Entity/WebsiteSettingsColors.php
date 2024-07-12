<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Sulu\Component\Persistence\Model\AuditableInterface;
use Sulu\Component\Persistence\Model\AuditableTrait;
use Sulu\Component\Persistence\Model\TimestampableTrait;

#[ORM\Entity]
#[ORM\Table(name: 'sudcms_website_settings_colors')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsColors implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings_colors';
    public const RESOURCE_KEY = 'website_settings_colors';
    public const FORM_KEY = 'website_settings_colors_details';
    public const SECURITY_CONTEXT = 'sulu.settings.website_settings';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 20, unique: true, nullable: false)]
    private string $name;

    #[ORM\Column(type: Types::STRING, length: 10, unique: true, nullable: false)]
    private string $hexadecimalColor;

    #[ORM\OneToMany(mappedBy: 'titleColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockTitle;

    #[ORM\OneToMany(mappedBy: 'subTitleColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockSubTitle;

    #[ORM\OneToMany(mappedBy: 'paragraphColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockParagraph;

    #[ORM\OneToMany(mappedBy: 'backgroundColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockBackground;

    #[ORM\OneToMany(mappedBy: 'hrColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockHr;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getHexadecimalColor(): string
    {
        return $this->hexadecimalColor;
    }

    public function setHexadecimalColor(string $hexadecimalColor): void
    {
        $this->hexadecimalColor = $hexadecimalColor;
    }

    public function getBlockTitle(): iterable
    {
        return $this->blockTitle;
    }

    public function addBlockTitle(WebsiteSettingsBlocksColors $blockTitle): self
    {
        $this->blockTitle[] = $blockTitle;

        return $this;
    }

    public function getBlockSubTitle(): iterable
    {
        return $this->blockSubTitle;
    }

    public function addBlockSubTitle(WebsiteSettingsBlocksColors $blockSubTitle): self
    {
        $this->blockSubTitle[] = $blockSubTitle;

        return $this;
    }

    public function getBlockParagraph(): iterable
    {
        return $this->blockParagraph;
    }

    public function addBlockParagraph(WebsiteSettingsBlocksColors $blockParagraph): self
    {
        $this->blockParagraph[] = $blockParagraph;

        return $this;
    }

    public function getBlockBackground(): iterable
    {
        return $this->blockBackground;
    }

    public function addBlockBackground(WebsiteSettingsBlocksColors $blockBackground): self
    {
        $this->blockBackground[] = $blockBackground;

        return $this;
    }

    public function getBlockHr(): iterable
    {
        return $this->blockHr;
    }

    public function addBlockHr(WebsiteSettingsBlocksColors $blockHr): self
    {
        $this->blockHr[] = $blockHr;

        return $this;
    }
}
