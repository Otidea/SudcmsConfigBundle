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
#[ORM\Table(name: 'sudcms_website_settings_general_popup')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsGeneralPopup implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-general-popup';
    public const RESOURCE_KEY = 'website_settings_general_popup';
    public const FORM_KEY = 'website_settings_general_popup';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    /* Couleurs et styles des Popups */
    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPopupTitle')]
    #[ORM\JoinColumn(name: 'default_popup_title_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPopupTitleColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPopupText')]
    #[ORM\JoinColumn(name: 'default_popup_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPopupTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPopupBackground')]
    #[ORM\JoinColumn(name: 'default_popup_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPopupBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPopupBorder')]
    #[ORM\JoinColumn(name: 'default_popup_border_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPopupBorderColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPopupSeparator')]
    #[ORM\JoinColumn(name: 'default_popup_separator_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPopupSeparatorColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPopupIcon')]
    #[ORM\JoinColumn(name: 'default_popup_icon_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPopupIconColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsButtonsStyles::class, inversedBy: 'websiteDefaultPopupAcceptButtonStyle')]
    #[ORM\JoinColumn(name: 'default_popup_accept_button_style', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsButtonsStyles $defaultPopupAcceptButtonStyle = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsButtonsStyles::class, inversedBy: 'websiteDefaultPopupCancelButtonStyle')]
    #[ORM\JoinColumn(name: 'default_popup_cancel_button_style', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsButtonsStyles $defaultPopupCancelButtonStyle = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDefaultPopupTitleColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPopupTitleColor;
    }

    public function setDefaultPopupTitleColor(?WebsiteSettingsColors $defaultPopupTitleColor): void
    {
        $this->defaultPopupTitleColor = $defaultPopupTitleColor;
    }

    public function getDefaultPopupTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPopupTextColor;
    }

    public function setDefaultPopupTextColor(?WebsiteSettingsColors $defaultPopupTextColor): void
    {
        $this->defaultPopupTextColor = $defaultPopupTextColor;
    }

    public function getDefaultPopupBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPopupBackgroundColor;
    }

    public function setDefaultPopupBackgroundColor(?WebsiteSettingsColors $defaultPopupBackgroundColor): void
    {
        $this->defaultPopupBackgroundColor = $defaultPopupBackgroundColor;
    }

    public function getDefaultPopupBorderColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPopupBorderColor;
    }

    public function setDefaultPopupBorderColor(?WebsiteSettingsColors $defaultPopupBorderColor): void
    {
        $this->defaultPopupBorderColor = $defaultPopupBorderColor;
    }

    public function getDefaultPopupSeparatorColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPopupSeparatorColor;
    }

    public function setDefaultPopupSeparatorColor(?WebsiteSettingsColors $defaultPopupSeparatorColor): void
    {
        $this->defaultPopupSeparatorColor = $defaultPopupSeparatorColor;
    }

    public function getDefaultPopupIconColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPopupIconColor;
    }

    public function setDefaultPopupIconColor(?WebsiteSettingsColors $defaultPopupIconColor): void
    {
        $this->defaultPopupIconColor = $defaultPopupIconColor;
    }

    public function getDefaultPopupAcceptButtonStyle(): ?WebsiteSettingsButtonsStyles
    {
        return $this->defaultPopupAcceptButtonStyle;
    }

    public function setDefaultPopupAcceptButtonStyle(?WebsiteSettingsButtonsStyles $defaultPopupAcceptButtonStyle): void
    {
        $this->defaultPopupAcceptButtonStyle = $defaultPopupAcceptButtonStyle;
    }

    public function getDefaultPopupCancelButtonStyle(): ?WebsiteSettingsButtonsStyles
    {
        return $this->defaultPopupCancelButtonStyle;
    }

    public function setDefaultPopupCancelButtonStyle(?WebsiteSettingsButtonsStyles $defaultPopupCancelButtonStyle): void
    {
        $this->defaultPopupCancelButtonStyle = $defaultPopupCancelButtonStyle;
    }
}
