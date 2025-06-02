<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Otd\SudcmsConfigBundle\Repository\WebsiteSettingsButtonsStylesRepository;
use Sulu\Component\Persistence\Model\AuditableInterface;
use Sulu\Component\Persistence\Model\AuditableTrait;
use Sulu\Component\Persistence\Model\TimestampableTrait;

#[ORM\Entity(repositoryClass: WebsiteSettingsButtonsStylesRepository::class)]
#[ORM\Table(name: 'sudcms_website_settings_buttons_styles')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsButtonsStyles implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-buttons-styles';
    public const RESOURCE_KEY = 'website_settings_buttons_styles';
    public const FORM_KEY = 'website_settings_buttons_styles_details';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'buttonText')]
    #[ORM\JoinColumn(name: 'text_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $textColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'buttonHoverText')]
    #[ORM\JoinColumn(name: 'hover_text_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $hoverTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'buttonBorder')]
    #[ORM\JoinColumn(name: 'border_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $borderColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'buttonBackground')]
    #[ORM\JoinColumn(name: 'background_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $backgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'buttonHoverBackground')]
    #[ORM\JoinColumn(name: 'hover_background_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $hoverBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'buttonHoverBorder')]
    #[ORM\JoinColumn(name: 'hover_border_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $hoverBorderColor = null;

    #[ORM\OneToMany(mappedBy: 'defaultButtonStyle', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteDefaultButtonStyle;

    #[ORM\OneToMany(mappedBy: 'defaultSearchClearButtonStyle', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchClearButtonStyle;

    #[ORM\OneToMany(mappedBy: 'defaultSearchValidButtonStyle', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchValidButtonStyle;

    #[ORM\OneToMany(mappedBy: 'defaultPopupAcceptButtonStyle', targetEntity: WebsiteSettingsGeneralPopup::class, orphanRemoval: true)]
    private iterable $websiteDefaultPopupAcceptButtonStyle;

    #[ORM\OneToMany(mappedBy: 'defaultPopupCancelButtonStyle', targetEntity: WebsiteSettingsGeneralPopup::class, orphanRemoval: true)]
    private iterable $websiteDefaultPopupCancelButtonStyle;

    #[ORM\OneToMany(mappedBy: 'formButtonStyle', targetEntity: WebsiteSettingsGeneralForm::class, orphanRemoval: true)]
    private iterable $websiteFormButtonStyle;

    #[ORM\Column(type: Types::STRING, length: 15, nullable: true)]
    private ?string $borderRadius = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTextColor(): ?WebsiteSettingsColors
    {
        return $this->textColor;
    }

    public function setTextColor(?WebsiteSettingsColors $textColor): void
    {
        $this->textColor = $textColor;
    }

    public function getHoverTextColor(): ?WebsiteSettingsColors
    {
        return $this->hoverTextColor;
    }

    public function setHoverTextColor(?WebsiteSettingsColors $hoverTextColor): void
    {
        $this->hoverTextColor = $hoverTextColor;
    }

    public function getBorderColor(): ?WebsiteSettingsColors
    {
        return $this->borderColor;
    }

    public function setBorderColor(?WebsiteSettingsColors $borderColor): void
    {
        $this->borderColor = $borderColor;
    }

    public function getBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->backgroundColor;
    }

    public function setBackgroundColor(?WebsiteSettingsColors $backgroundColor): void
    {
        $this->backgroundColor = $backgroundColor;
    }

    public function getHoverBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->hoverBackgroundColor;
    }

    public function setHoverBackgroundColor(?WebsiteSettingsColors $hoverBackgroundColor): void
    {
        $this->hoverBackgroundColor = $hoverBackgroundColor;
    }

    public function getHoverBorderColor(): ?WebsiteSettingsColors
    {
        return $this->hoverBorderColor;
    }

    public function setHoverBorderColor(?WebsiteSettingsColors $hoverBorderColor): void
    {
        $this->hoverBorderColor = $hoverBorderColor;
    }

    public function getBorderRadius(): ?string
    {
        return $this->borderRadius;
    }

    public function setBorderRadius(?string $borderRadius): void
    {
        $this->borderRadius = $borderRadius;
    }
}
