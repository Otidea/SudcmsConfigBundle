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
#[ORM\Table(name: 'sudcms_website_settings_general_search_system')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsGeneralSearchSystem implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-general-search-system';
    public const RESOURCE_KEY = 'website_settings_general_search_system';
    public const FORM_KEY = 'website_settings_general_search_system';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    /* Couleurs et styles du select de recherche */
    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchText')]
    #[ORM\JoinColumn(name: 'default_search_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchBackground')]
    #[ORM\JoinColumn(name: 'default_search_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchBorder')]
    #[ORM\JoinColumn(name: 'default_search_border_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchBorderColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchPopupText')]
    #[ORM\JoinColumn(name: 'default_search_popup_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchPopupTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchPopupBackground')]
    #[ORM\JoinColumn(name: 'default_search_popup_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchPopupBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchPopupBorder')]
    #[ORM\JoinColumn(name: 'default_search_popup_border_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchPopupBorderColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchPopupInputText')]
    #[ORM\JoinColumn(name: 'default_search_popup_input_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchPopupInputTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchPopupInputBackground')]
    #[ORM\JoinColumn(name: 'default_search_popup_input_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchPopupInputBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchPopupHoverText')]
    #[ORM\JoinColumn(name: 'default_search_popup_hover_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchPopupHoverTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchPopupHoverBackground')]
    #[ORM\JoinColumn(name: 'default_search_popup_hover_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchPopupHoverBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultSearchPopupSelected')]
    #[ORM\JoinColumn(name: 'default_search_popup_selected_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultSearchPopupSelectedColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsButtonsStyles::class, inversedBy: 'websiteDefaultSearchClearButtonStyle')]
    #[ORM\JoinColumn(name: 'default_search_clear_button_style', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsButtonsStyles $defaultSearchClearButtonStyle = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsButtonsStyles::class, inversedBy: 'websiteDefaultSearchValidButtonStyle')]
    #[ORM\JoinColumn(name: 'default_search_valid_button_style', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsButtonsStyles $defaultSearchValidButtonStyle = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDefaultSearchTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchTextColor;
    }

    public function setDefaultSearchTextColor(?WebsiteSettingsColors $defaultSearchTextColor): void
    {
        $this->defaultSearchTextColor = $defaultSearchTextColor;
    }

    public function getDefaultSearchBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchBackgroundColor;
    }

    public function setDefaultSearchBackgroundColor(?WebsiteSettingsColors $defaultSearchBackgroundColor): void
    {
        $this->defaultSearchBackgroundColor = $defaultSearchBackgroundColor;
    }

    public function getDefaultSearchBorderColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchBorderColor;
    }

    public function setDefaultSearchBorderColor(?WebsiteSettingsColors $defaultSearchBorderColor): void
    {
        $this->defaultSearchBorderColor = $defaultSearchBorderColor;
    }

    public function getDefaultSearchPopupTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchPopupTextColor;
    }

    public function setDefaultSearchPopupTextColor(?WebsiteSettingsColors $defaultSearchPopupTextColor): void
    {
        $this->defaultSearchPopupTextColor = $defaultSearchPopupTextColor;
    }

    public function getDefaultSearchPopupBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchPopupBackgroundColor;
    }

    public function setDefaultSearchPopupBackgroundColor(?WebsiteSettingsColors $defaultSearchPopupBackgroundColor
    ): void {
        $this->defaultSearchPopupBackgroundColor = $defaultSearchPopupBackgroundColor;
    }

    public function getDefaultSearchPopupBorderColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchPopupBorderColor;
    }

    public function setDefaultSearchPopupBorderColor(?WebsiteSettingsColors $defaultSearchPopupBorderColor): void
    {
        $this->defaultSearchPopupBorderColor = $defaultSearchPopupBorderColor;
    }

    public function getDefaultSearchPopupInputTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchPopupInputTextColor;
    }

    public function setDefaultSearchPopupInputTextColor(?WebsiteSettingsColors $defaultSearchPopupInputTextColor): void
    {
        $this->defaultSearchPopupInputTextColor = $defaultSearchPopupInputTextColor;
    }

    public function getDefaultSearchPopupInputBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchPopupInputBackgroundColor;
    }

    public function setDefaultSearchPopupInputBackgroundColor(
        ?WebsiteSettingsColors $defaultSearchPopupInputBackgroundColor
    ): void {
        $this->defaultSearchPopupInputBackgroundColor = $defaultSearchPopupInputBackgroundColor;
    }

    public function getDefaultSearchPopupHoverTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchPopupHoverTextColor;
    }

    public function setDefaultSearchPopupHoverTextColor(?WebsiteSettingsColors $defaultSearchPopupHoverTextColor): void
    {
        $this->defaultSearchPopupHoverTextColor = $defaultSearchPopupHoverTextColor;
    }

    public function getDefaultSearchPopupHoverBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchPopupHoverBackgroundColor;
    }

    public function setDefaultSearchPopupHoverBackgroundColor(
        ?WebsiteSettingsColors $defaultSearchPopupHoverBackgroundColor
    ): void {
        $this->defaultSearchPopupHoverBackgroundColor = $defaultSearchPopupHoverBackgroundColor;
    }

    public function getDefaultSearchPopupSelectedColor(): ?WebsiteSettingsColors
    {
        return $this->defaultSearchPopupSelectedColor;
    }

    public function setDefaultSearchPopupSelectedColor(?WebsiteSettingsColors $defaultSearchPopupSelectedColor): void
    {
        $this->defaultSearchPopupSelectedColor = $defaultSearchPopupSelectedColor;
    }

    public function getDefaultSearchClearButtonStyle(): ?WebsiteSettingsButtonsStyles
    {
        return $this->defaultSearchClearButtonStyle;
    }

    public function setDefaultSearchClearButtonStyle(?WebsiteSettingsButtonsStyles $defaultSearchClearButtonStyle): void
    {
        $this->defaultSearchClearButtonStyle = $defaultSearchClearButtonStyle;
    }

    public function getDefaultSearchValidButtonStyle(): ?WebsiteSettingsButtonsStyles
    {
        return $this->defaultSearchValidButtonStyle;
    }

    public function setDefaultSearchValidButtonStyle(?WebsiteSettingsButtonsStyles $defaultSearchValidButtonStyle): void
    {
        $this->defaultSearchValidButtonStyle = $defaultSearchValidButtonStyle;
    }
}
