<?php

declare(strict_types = 1);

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

    public const ROUTE_KEY = 'website-settings-colors';
    public const RESOURCE_KEY = 'website_settings_colors';
    public const FORM_KEY = 'website_settings_colors_details';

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

    #[ORM\OneToMany(mappedBy: 'linkColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockLink;

    #[ORM\OneToMany(mappedBy: 'listColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockList;

    #[ORM\OneToMany(mappedBy: 'backgroundParagraphColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockBackgroundParagraph;

    #[ORM\OneToMany(mappedBy: 'backgroundColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockBackground;

    #[ORM\OneToMany(mappedBy: 'hrColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockHr;

    #[ORM\OneToMany(mappedBy: 'textColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonText;

    #[ORM\OneToMany(mappedBy: 'hoverTextColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonHoverText;

    #[ORM\OneToMany(mappedBy: 'borderColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonBorder;

    #[ORM\OneToMany(mappedBy: 'backgroundColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonBackground;

    #[ORM\OneToMany(mappedBy: 'hoverBackgroundColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonHoverBackground;

    #[ORM\OneToMany(mappedBy: 'backgroundColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteBackground;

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

    public function getBlockLink(): iterable
    {
        return $this->blockLink;
    }

    public function addBlockLink(WebsiteSettingsBlocksColors $blockLink): self
    {
        $this->blockLink[] = $blockLink;

        return $this;
    }

    public function getBlockBackgroundParagraph(): iterable
    {
        return $this->blockBackgroundParagraph;
    }

    public function addBlockBackgroundParagraph(WebsiteSettingsBlocksColors $blockBackgroundParagraph): self
    {
        $this->blockBackgroundParagraph[] = $blockBackgroundParagraph;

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

    public function getButtonText(): iterable
    {
        return $this->buttonText;
    }

    public function addButtonText(WebsiteSettingsButtonsStyles $buttonText): self
    {
        $this->buttonText[] = $buttonText;

        return $this;
    }

    public function getButtonHoverText(): iterable
    {
        return $this->buttonHoverText;
    }

    public function addButtonHoverText(WebsiteSettingsButtonsStyles $buttonHoverText): self
    {
        $this->buttonHoverText[] = $buttonHoverText;

        return $this;
    }

    public function getButtonBorder(): iterable
    {
        return $this->buttonBorder;
    }

    public function addButtonBorder(WebsiteSettingsButtonsStyles $buttonBorder): self
    {
        $this->buttonBorder[] = $buttonBorder;

        return $this;
    }

    public function getButtonBackground(): iterable
    {
        return $this->buttonBackground;
    }

    public function addButtonBackground(WebsiteSettingsButtonsStyles $buttonBackground): self
    {
        $this->buttonBackground[] = $buttonBackground;

        return $this;
    }

    public function getButtonHoverBackground(): iterable
    {
        return $this->buttonHoverBackground;
    }

    public function addButtonHoverBackground(WebsiteSettingsButtonsStyles $buttonHoverBackground): self
    {
        $this->buttonHoverBackground[] = $buttonHoverBackground;

        return $this;
    }

    public function getWebsiteBackground(): iterable
    {
        return $this->websiteBackground;
    }

    public function addWebsiteBackground(WebsiteSettingsBlocksColors $websiteBackground): self
    {
        $this->websiteBackground[] = $websiteBackground;

        return $this;
    }
}
