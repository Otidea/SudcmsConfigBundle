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
#[ORM\Table(name: 'sudcms_website_settings_fonts_properties')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsFontsProperties implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings_fonts_properties';
    public const RESOURCE_KEY = 'website_settings_fonts_properties';
    public const FORM_KEY = 'website_settings_fonts_properties_details';
    public const SECURITY_CONTEXT = 'sulu.settings.website_settings';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    // Relation avec WebsiteSettingsFonts
    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFonts::class, inversedBy: 'properties')]
    #[ORM\JoinColumn(name: 'font_id', referencedColumnName: 'id', nullable: false)]
    private WebsiteSettingsFonts $font;

    #[ORM\Column(type: Types::STRING, length: 20, unique: true, nullable: false)]
    private string $cssClass;

    #[ORM\Column(type: Types::STRING, length: 100, nullable: false)]
    private string $fontFamily;

    #[ORM\Column(type: Types::STRING, length: 20, nullable: false)]
    private string $fontStyle;

    #[ORM\Column(type: Types::INTEGER, nullable: false)]
    private int $fontWeight;

    #[ORM\OneToMany(mappedBy: 'titleFont', targetEntity: WebsiteSettingsBlocks::class, orphanRemoval: true)]
    private iterable $blockTitle;

    #[ORM\OneToMany(mappedBy: 'subTitleFont', targetEntity: WebsiteSettingsBlocks::class, orphanRemoval: true)]
    private iterable $blockSubTitle;

    #[ORM\OneToMany(mappedBy: 'paragraphFont', targetEntity: WebsiteSettingsBlocks::class, orphanRemoval: true)]
    private iterable $blockParagraph;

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

    public function getBlockTitle(): iterable
    {
        return $this->blockTitle;
    }

    public function addBlockTitle(WebsiteSettingsBlocks $blockTitle): self
    {
        $this->blockTitle[] = $blockTitle;

        return $this;
    }

    public function getBlockSubTitle(): iterable
    {
        return $this->blockSubTitle;
    }

    public function addBlockSubTitle(WebsiteSettingsBlocks $blockSubTitle): self
    {
        $this->blockSubTitle[] = $blockSubTitle;

        return $this;
    }

    public function getBlockParagraph(): iterable
    {
        return $this->blockParagraph;
    }

    public function addBlockParagraph(WebsiteSettingsBlocks $blockParagraph): self
    {
        $this->blockParagraph[] = $blockParagraph;

        return $this;
    }
}
