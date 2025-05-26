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
#[ORM\Table(name: 'sudcms_website_settings_general_form')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsGeneralForm implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-general-form';
    public const RESOURCE_KEY = 'website_settings_general_form';
    public const FORM_KEY = 'website_settings_general_form';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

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

    public function getId(): ?int
    {
        return $this->id;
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
}
