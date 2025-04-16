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
#[ORM\Table(name: 'sudcms_website_settings_general')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsGeneral implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-general';
    public const RESOURCE_KEY = 'website_settings_general';
    public const FORM_KEY = 'website_settings_general_details';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    // Permet de définir si le serveur possède NODE pour le build
    #[ORM\Column(type: Types::BOOLEAN, nullable: false)]
    private bool $serverNode = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => true])]
    private bool $breadcrumb = true;

    /* Couleurs et styles généraux */
    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteBackground')]
    #[ORM\JoinColumn(name: 'background_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $backgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteSecondBackground')]
    #[ORM\JoinColumn(name: 'second_background_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $secondBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteText')]
    #[ORM\JoinColumn(name: 'text_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $textColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteSecondText')]
    #[ORM\JoinColumn(name: 'second_text_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $secondTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteLink')]
    #[ORM\JoinColumn(name: 'link_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $linkColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteSecondLink')]
    #[ORM\JoinColumn(name: 'second_link_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $secondLinkColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultTitle')]
    #[ORM\JoinColumn(name: 'default_title_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultTitleColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultBreadcrumb')]
    #[ORM\JoinColumn(name: 'default_breadcrumb_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultBreadcrumbColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsButtonsStyles::class, inversedBy: 'websiteDefaultButtonStyle')]
    #[ORM\JoinColumn(name: 'default_button_style_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsButtonsStyles $defaultButtonStyle = null;

    /* Couleurs et styles des formulaires */
    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteFormInput')]
    #[ORM\JoinColumn(name: 'form_input_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $formInputColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteFormInputText')]
    #[ORM\JoinColumn(name: 'form_input_text_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $formInputTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteFormInputBorder')]
    #[ORM\JoinColumn(name: 'form_input_border_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $formInputBorderColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteFormInputBorderFocus')]
    #[ORM\JoinColumn(name: 'form_input_border_focus_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $formInputBorderFocusColor = null;

    #[ORM\Column(type: Types::STRING, length: 5, nullable: true)]
    private ?string $formInputRadius = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsButtonsStyles::class, inversedBy: 'websiteFormButtonStyle')]
    #[ORM\JoinColumn(name: 'form_button_style_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsButtonsStyles $formButtonStyle = null;

    /* Fonts */
    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'websiteH1')]
    #[ORM\JoinColumn(name: 'h1_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $h1Font = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'websiteH2')]
    #[ORM\JoinColumn(name: 'h2_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $h2Font = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'websiteH3')]
    #[ORM\JoinColumn(name: 'h3_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $h3Font = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'websiteH4')]
    #[ORM\JoinColumn(name: 'h4_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $h4Font = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'websiteH5')]
    #[ORM\JoinColumn(name: 'h5_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $h5Font = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'websiteH6')]
    #[ORM\JoinColumn(name: 'h6_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $h6Font = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'websiteParagraph')]
    #[ORM\JoinColumn(name: 'paragraph_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $paragraphFont = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'websiteLink')]
    #[ORM\JoinColumn(name: 'link_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $linkFont = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'websiteList')]
    #[ORM\JoinColumn(name: 'list_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $listFont = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'websiteSpan')]
    #[ORM\JoinColumn(name: 'span_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $spanFont = null;

    /* Image par défaut */
    #[ORM\ManyToOne(targetEntity: MediaInterface::class)]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?MediaInterface $defaultImage = null;

    /* FancyBox */
    #[ORM\Column(type: Types::INTEGER, nullable: false, options: ['default' => 1])]
    private int $fancyboxDuration = 1;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $fancyboxShowProgress = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $fancyboxShowDots = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getServerNode(): ?bool
    {
        return $this->serverNode;
    }

    public function setServerNode(?bool $serverNode): void
    {
        $this->serverNode = $serverNode;
    }

    public function getBreadcrumb(): bool
    {
        return $this->breadcrumb;
    }

    public function setBreadcrumb(bool $breadcrumb): void
    {
        $this->breadcrumb = $breadcrumb;
    }

    public function getBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->backgroundColor;
    }

    public function setBackgroundColor(?WebsiteSettingsColors $backgroundColor): self
    {
        $this->backgroundColor = $backgroundColor;

        return $this;
    }

    public function getSecondBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->secondBackgroundColor;
    }

    public function setSecondBackgroundColor(?WebsiteSettingsColors $secondBackgroundColor): self
    {
        $this->secondBackgroundColor = $secondBackgroundColor;

        return $this;
    }

    public function getTextColor(): ?WebsiteSettingsColors
    {
        return $this->textColor;
    }

    public function setTextColor(?WebsiteSettingsColors $textColor): self
    {
        $this->textColor = $textColor;

        return $this;
    }

    public function getSecondTextColor(): ?WebsiteSettingsColors
    {
        return $this->secondTextColor;
    }

    public function setSecondTextColor(?WebsiteSettingsColors $secondTextColor): self
    {
        $this->secondTextColor = $secondTextColor;

        return $this;
    }

    public function getLinkColor(): ?WebsiteSettingsColors
    {
        return $this->linkColor;
    }

    public function setLinkColor(?WebsiteSettingsColors $linkColor): self
    {
        $this->linkColor = $linkColor;

        return $this;
    }

    public function getSecondLinkColor(): ?WebsiteSettingsColors
    {
        return $this->secondLinkColor;
    }

    public function setSecondLinkColor(?WebsiteSettingsColors $secondLinkColor): self
    {
        $this->secondLinkColor = $secondLinkColor;

        return $this;
    }

    public function getDefaultTitleColor(): ?WebsiteSettingsColors
    {
        return $this->defaultTitleColor;
    }

    public function setDefaultTitleColor(?WebsiteSettingsColors $defaultTitleColor): self
    {
        $this->defaultTitleColor = $defaultTitleColor;

        return $this;
    }

    public function getDefaultBreadcrumbColor(): ?WebsiteSettingsColors
    {
        return $this->defaultBreadcrumbColor;
    }

    public function setDefaultBreadcrumbColor(?WebsiteSettingsColors $defaultBreadcrumbColor): self
    {
        $this->defaultBreadcrumbColor = $defaultBreadcrumbColor;

        return $this;
    }

    public function getDefaultButtonStyle(): ?WebsiteSettingsButtonsStyles
    {
        return $this->defaultButtonStyle;
    }

    public function setDefaultButtonStyle(?WebsiteSettingsButtonsStyles $defaultButtonStyle): self
    {
        $this->defaultButtonStyle = $defaultButtonStyle;

        return $this;
    }

    public function getFormInputColor(): ?WebsiteSettingsColors
    {
        return $this->formInputColor;
    }

    public function setFormInputColor(?WebsiteSettingsColors $formInputColor): self
    {
        $this->formInputColor = $formInputColor;

        return $this;
    }

    public function getFormInputTextColor(): ?WebsiteSettingsColors
    {
        return $this->formInputTextColor;
    }

    public function setFormInputTextColor(?WebsiteSettingsColors $formInputTextColor): self
    {
        $this->formInputTextColor = $formInputTextColor;

        return $this;
    }

    public function getFormInputBorderColor(): ?WebsiteSettingsColors
    {
        return $this->formInputBorderColor;
    }

    public function setFormInputBorderColor(?WebsiteSettingsColors $formInputBorderColor): self
    {
        $this->formInputBorderColor = $formInputBorderColor;

        return $this;
    }

    public function getFormInputBorderFocusColor(): ?WebsiteSettingsColors
    {
        return $this->formInputBorderFocusColor;
    }

    public function setFormInputBorderFocusColor(?WebsiteSettingsColors $formInputBorderFocusColor): self
    {
        $this->formInputBorderFocusColor = $formInputBorderFocusColor;

        return $this;
    }

    public function getFormInputRadius(): ?string
    {
        return $this->formInputRadius;
    }

    public function setFormInputRadius(?string $formInputRadius): self
    {
        $this->formInputRadius = $formInputRadius;

        return $this;
    }

    public function getFormButtonStyle(): ?WebsiteSettingsButtonsStyles
    {
        return $this->formButtonStyle;
    }

    public function setFormButtonStyle(?WebsiteSettingsButtonsStyles $formButtonStyle): self
    {
        $this->formButtonStyle = $formButtonStyle;

        return $this;
    }

    public function getH1Font(): ?WebsiteSettingsFontsProperties
    {
        return $this->h1Font;
    }

    public function setH1Font(?WebsiteSettingsFontsProperties $h1Font): self
    {
        $this->h1Font = $h1Font;

        return $this;
    }

    public function getH2Font(): ?WebsiteSettingsFontsProperties
    {
        return $this->h2Font;
    }

    public function setH2Font(?WebsiteSettingsFontsProperties $h2Font): self
    {
        $this->h2Font = $h2Font;

        return $this;
    }

    public function getH3Font(): ?WebsiteSettingsFontsProperties
    {
        return $this->h3Font;
    }

    public function setH3Font(?WebsiteSettingsFontsProperties $h3Font): self
    {
        $this->h3Font = $h3Font;

        return $this;
    }

    public function getH4Font(): ?WebsiteSettingsFontsProperties
    {
        return $this->h4Font;
    }

    public function setH4Font(?WebsiteSettingsFontsProperties $h4Font): self
    {
        $this->h4Font = $h4Font;

        return $this;
    }

    public function getH5Font(): ?WebsiteSettingsFontsProperties
    {
        return $this->h5Font;
    }

    public function setH5Font(?WebsiteSettingsFontsProperties $h5Font): self
    {
        $this->h5Font = $h5Font;

        return $this;
    }

    public function getH6Font(): ?WebsiteSettingsFontsProperties
    {
        return $this->h6Font;
    }

    public function setH6Font(?WebsiteSettingsFontsProperties $h6Font): self
    {
        $this->h6Font = $h6Font;

        return $this;
    }

    public function getParagraphFont(): ?WebsiteSettingsFontsProperties
    {
        return $this->paragraphFont;
    }

    public function setParagraphFont(?WebsiteSettingsFontsProperties $paragraphFont): self
    {
        $this->paragraphFont = $paragraphFont;

        return $this;
    }

    public function getLinkFont(): ?WebsiteSettingsFontsProperties
    {
        return $this->linkFont;
    }

    public function setLinkFont(?WebsiteSettingsFontsProperties $linkFont): self
    {
        $this->linkFont = $linkFont;

        return $this;
    }

    public function getListFont(): ?WebsiteSettingsFontsProperties
    {
        return $this->listFont;
    }

    public function setListFont(?WebsiteSettingsFontsProperties $listFont): self
    {
        $this->listFont = $listFont;

        return $this;
    }

    public function getSpanFont(): ?WebsiteSettingsFontsProperties
    {
        return $this->spanFont;
    }

    public function setSpanFont(?WebsiteSettingsFontsProperties $spanFont): self
    {
        $this->spanFont = $spanFont;

        return $this;
    }

    public function getDefaultImage(): ?MediaInterface
    {
        return $this->defaultImage;
    }

    public function setDefaultImage(?MediaInterface $defaultImage): void
    {
        $this->defaultImage = $defaultImage;
    }

    public function getFancyboxDuration(): int
    {
        return $this->fancyboxDuration;
    }

    public function setFancyboxDuration(int $fancyboxDuration): void
    {
        $this->fancyboxDuration = $fancyboxDuration;
    }

    public function getFancyboxShowProgress(): bool
    {
        return $this->fancyboxShowProgress;
    }

    public function setFancyboxShowProgress(bool $fancyboxShowProgress): void
    {
        $this->fancyboxShowProgress = $fancyboxShowProgress;
    }

    public function getFancyboxShowDots(): bool
    {
        return $this->fancyboxShowDots;
    }

    public function setFancyboxShowDots(bool $fancyboxShowDots): void
    {
        $this->fancyboxShowDots = $fancyboxShowDots;
    }
}
