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
#[ORM\Table(name: 'sudcms_website_settings_general_pagination')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsGeneralPagination implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-general-pagination';
    public const RESOURCE_KEY = 'website_settings_general_pagination';
    public const FORM_KEY = 'website_settings_general_pagination';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    /* Couleurs et styles de la pagination */
    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPaginationText')]
    #[ORM\JoinColumn(name: 'default_pagination_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPaginationTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPaginationBackground')]
    #[ORM\JoinColumn(name: 'default_pagination_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPaginationBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPaginationBorder')]
    #[ORM\JoinColumn(name: 'default_pagination_border_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPaginationBorderColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPaginationHoverText')]
    #[ORM\JoinColumn(name: 'default_pagination_hover_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPaginationHoverTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPaginationHoverBackground')]
    #[ORM\JoinColumn(name: 'default_pagination_hover_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPaginationHoverBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPaginationHoverBorder')]
    #[ORM\JoinColumn(name: 'default_pagination_hover_border_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPaginationHoverBorderColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPaginationSelectedText')]
    #[ORM\JoinColumn(name: 'default_pagination_selected_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPaginationSelectedTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPaginationSelectedBackground')]
    #[ORM\JoinColumn(name: 'default_pagination_selected_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPaginationSelectedBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultPaginationSelectedBorder')]
    #[ORM\JoinColumn(name: 'default_pagination_selected_border_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultPaginationSelectedBorderColor = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDefaultPaginationTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPaginationTextColor;
    }

    public function setDefaultPaginationTextColor(?WebsiteSettingsColors $defaultPaginationTextColor): void
    {
        $this->defaultPaginationTextColor = $defaultPaginationTextColor;
    }

    public function getDefaultPaginationBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPaginationBackgroundColor;
    }

    public function setDefaultPaginationBackgroundColor(?WebsiteSettingsColors $defaultPaginationBackgroundColor): void
    {
        $this->defaultPaginationBackgroundColor = $defaultPaginationBackgroundColor;
    }

    public function getDefaultPaginationBorderColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPaginationBorderColor;
    }

    public function setDefaultPaginationBorderColor(?WebsiteSettingsColors $defaultPaginationBorderColor): void
    {
        $this->defaultPaginationBorderColor = $defaultPaginationBorderColor;
    }

    public function getDefaultPaginationHoverTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPaginationHoverTextColor;
    }

    public function setDefaultPaginationHoverTextColor(?WebsiteSettingsColors $defaultPaginationHoverTextColor): void
    {
        $this->defaultPaginationHoverTextColor = $defaultPaginationHoverTextColor;
    }

    public function getDefaultPaginationHoverBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPaginationHoverBackgroundColor;
    }

    public function setDefaultPaginationHoverBackgroundColor(
        ?WebsiteSettingsColors $defaultPaginationHoverBackgroundColor
    ): void {
        $this->defaultPaginationHoverBackgroundColor = $defaultPaginationHoverBackgroundColor;
    }

    public function getDefaultPaginationHoverBorderColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPaginationHoverBorderColor;
    }

    public function setDefaultPaginationHoverBorderColor(?WebsiteSettingsColors $defaultPaginationHoverBorderColor
    ): void {
        $this->defaultPaginationHoverBorderColor = $defaultPaginationHoverBorderColor;
    }

    public function getDefaultPaginationSelectedTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPaginationSelectedTextColor;
    }

    public function setDefaultPaginationSelectedTextColor(?WebsiteSettingsColors $defaultPaginationSelectedTextColor
    ): void {
        $this->defaultPaginationSelectedTextColor = $defaultPaginationSelectedTextColor;
    }

    public function getDefaultPaginationSelectedBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPaginationSelectedBackgroundColor;
    }

    public function setDefaultPaginationSelectedBackgroundColor(
        ?WebsiteSettingsColors $defaultPaginationSelectedBackgroundColor
    ): void {
        $this->defaultPaginationSelectedBackgroundColor = $defaultPaginationSelectedBackgroundColor;
    }

    public function getDefaultPaginationSelectedBorderColor(): ?WebsiteSettingsColors
    {
        return $this->defaultPaginationSelectedBorderColor;
    }

    public function setDefaultPaginationSelectedBorderColor(?WebsiteSettingsColors $defaultPaginationSelectedBorderColor
    ): void {
        $this->defaultPaginationSelectedBorderColor = $defaultPaginationSelectedBorderColor;
    }
}
