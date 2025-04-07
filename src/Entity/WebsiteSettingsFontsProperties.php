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
#[ORM\Table(name: 'sudcms_website_settings_fonts_properties')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsFontsProperties implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-fonts-properties';
    public const RESOURCE_KEY = 'website_settings_fonts_properties';
    public const FORM_KEY = 'website_settings_fonts_properties_details';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    // Relation avec WebsiteSettingsFonts
    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFonts::class, inversedBy: 'properties')]
    #[ORM\JoinColumn(name: 'font_id', referencedColumnName: 'id', nullable: false)]
    private WebsiteSettingsFonts $font;

    #[ORM\Column(type: Types::STRING, length: 50, unique: true, nullable: false)]
    private string $cssClass;

    #[ORM\Column(type: Types::STRING, length: 100, nullable: false)]
    private string $fontFamily;

    #[ORM\Column(type: Types::STRING, length: 20, nullable: false)]
    private string $fontStyle;

    #[ORM\Column(type: Types::INTEGER, nullable: false)]
    private int $fontWeight;

    #[ORM\OneToMany(mappedBy: 'titleFont', targetEntity: WebsiteSettingsBlocks::class, orphanRemoval: false)]
    private iterable $blockTitle;

    #[ORM\OneToMany(mappedBy: 'subTitleFont', targetEntity: WebsiteSettingsBlocks::class, orphanRemoval: false)]
    private iterable $blockSubTitle;

    #[ORM\OneToMany(mappedBy: 'paragraphFont', targetEntity: WebsiteSettingsBlocks::class, orphanRemoval: false)]
    private iterable $blockParagraph;

    #[ORM\OneToMany(mappedBy: 'h1Font', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: false)]
    private iterable $websiteH1;

    #[ORM\OneToMany(mappedBy: 'h2Font', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: false)]
    private iterable $websiteH2;

    #[ORM\OneToMany(mappedBy: 'h3Font', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: false)]
    private iterable $websiteH3;

    #[ORM\OneToMany(mappedBy: 'h4Font', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: false)]
    private iterable $websiteH4;

    #[ORM\OneToMany(mappedBy: 'h5Font', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: false)]
    private iterable $websiteH5;

    #[ORM\OneToMany(mappedBy: 'h6Font', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: false)]
    private iterable $websiteH6;

    #[ORM\OneToMany(mappedBy: 'paragraphFont', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: false)]
    private iterable $websiteParagraph;

    #[ORM\OneToMany(mappedBy: 'linkFont', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: false)]
    private iterable $websiteLink;

    #[ORM\OneToMany(mappedBy: 'listFont', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: false)]
    private iterable $websiteList;

    #[ORM\OneToMany(mappedBy: 'spanFont', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: false)]
    private iterable $websiteSpan;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFont(): WebsiteSettingsFonts
    {
        return $this->font;
    }

    public function setFont(WebsiteSettingsFonts $font): self
    {
        $this->font = $font;

        return $this;
    }

    public function getCssClass(): string
    {
        return $this->cssClass;
    }

    public function setCssClass(string $cssClass): self
    {
        $this->cssClass = $cssClass;

        return $this;
    }

    public function getFontFamily(): string
    {
        return $this->fontFamily;
    }

    public function setFontFamily(string $fontFamily): self
    {
        $this->fontFamily = $fontFamily;

        return $this;
    }

    public function getFontStyle(): string
    {
        return $this->fontStyle;
    }

    public function setFontStyle(string $fontStyle): self
    {
        $this->fontStyle = $fontStyle;

        return $this;
    }

    public function getFontWeight(): int
    {
        return $this->fontWeight;
    }

    public function setFontWeight(int $fontWeight): self
    {
        $this->fontWeight = $fontWeight;

        return $this;
    }
}
