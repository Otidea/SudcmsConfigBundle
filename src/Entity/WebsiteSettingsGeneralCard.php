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
#[ORM\Table(name: 'sudcms_website_settings_general_card')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsGeneralCard implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-general-card';
    public const RESOURCE_KEY = 'website_settings_general_card';
    public const FORM_KEY = 'website_settings_general_card';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    /* Couleurs et styles des vignettes */
    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardText')]
    #[ORM\JoinColumn(name: 'default_card_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardSecondText')]
    #[ORM\JoinColumn(name: 'default_card_second_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardSecondTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardBackground')]
    #[ORM\JoinColumn(name: 'default_card_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardBackgroundColor = null;

    /* Couleurs et styles des fiches */
    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentDateText')]
    #[ORM\JoinColumn(name: 'default_card_content_date_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentDateTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentDateBackground')]
    #[ORM\JoinColumn(name: 'default_card_content_date_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentDateBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentDateBorder')]
    #[ORM\JoinColumn(name: 'default_card_content_date_border', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentDateBorderColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentDateSeparator')]
    #[ORM\JoinColumn(name: 'default_card_content_date_separator', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentDateSeparatorColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentDateIcon')]
    #[ORM\JoinColumn(name: 'default_card_content_date_icon', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentDateIconColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentTitle')]
    #[ORM\JoinColumn(name: 'default_card_content_title_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentTitleColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentText')]
    #[ORM\JoinColumn(name: 'default_card_content_text_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentBackground')]
    #[ORM\JoinColumn(name: 'default_card_content_background_color', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentBorder')]
    #[ORM\JoinColumn(name: 'default_card_content_border', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentBorderColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentSeparator')]
    #[ORM\JoinColumn(name: 'default_card_content_separator', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentSeparatorColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteDefaultCardContentIcon')]
    #[ORM\JoinColumn(name: 'default_card_content_icon', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $defaultCardContentIconColor = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDefaultCardTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardTextColor;
    }

    public function setDefaultCardTextColor(?WebsiteSettingsColors $defaultCardTextColor): void
    {
        $this->defaultCardTextColor = $defaultCardTextColor;
    }

    public function getDefaultCardSecondTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardSecondTextColor;
    }

    public function setDefaultCardSecondTextColor(?WebsiteSettingsColors $defaultCardSecondTextColor): void
    {
        $this->defaultCardSecondTextColor = $defaultCardSecondTextColor;
    }

    public function getDefaultCardBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardBackgroundColor;
    }

    public function setDefaultCardBackgroundColor(?WebsiteSettingsColors $defaultCardBackgroundColor): void
    {
        $this->defaultCardBackgroundColor = $defaultCardBackgroundColor;
    }

    public function getDefaultCardContentDateTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentDateTextColor;
    }

    public function setDefaultCardContentDateTextColor(?WebsiteSettingsColors $defaultCardContentDateTextColor): void
    {
        $this->defaultCardContentDateTextColor = $defaultCardContentDateTextColor;
    }

    public function getDefaultCardContentDateBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentDateBackgroundColor;
    }

    public function setDefaultCardContentDateBackgroundColor(
        ?WebsiteSettingsColors $defaultCardContentDateBackgroundColor
    ): void {
        $this->defaultCardContentDateBackgroundColor = $defaultCardContentDateBackgroundColor;
    }

    public function getDefaultCardContentDateBorderColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentDateBorderColor;
    }

    public function setDefaultCardContentDateBorderColor(?WebsiteSettingsColors $defaultCardContentDateBorderColor
    ): void {
        $this->defaultCardContentDateBorderColor = $defaultCardContentDateBorderColor;
    }

    public function getDefaultCardContentDateSeparatorColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentDateSeparatorColor;
    }

    public function setDefaultCardContentDateSeparatorColor(?WebsiteSettingsColors $defaultCardContentDateSeparatorColor
    ): void {
        $this->defaultCardContentDateSeparatorColor = $defaultCardContentDateSeparatorColor;
    }

    public function getDefaultCardContentDateIconColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentDateIconColor;
    }

    public function setDefaultCardContentDateIconColor(?WebsiteSettingsColors $defaultCardContentDateIconColor): void
    {
        $this->defaultCardContentDateIconColor = $defaultCardContentDateIconColor;
    }

    public function getDefaultCardContentTitleColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentTitleColor;
    }

    public function setDefaultCardContentTitleColor(?WebsiteSettingsColors $defaultCardContentTitleColor): void
    {
        $this->defaultCardContentTitleColor = $defaultCardContentTitleColor;
    }

    public function getDefaultCardContentTextColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentTextColor;
    }

    public function setDefaultCardContentTextColor(?WebsiteSettingsColors $defaultCardContentTextColor): void
    {
        $this->defaultCardContentTextColor = $defaultCardContentTextColor;
    }

    public function getDefaultCardContentBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentBackgroundColor;
    }

    public function setDefaultCardContentBackgroundColor(?WebsiteSettingsColors $defaultCardContentBackgroundColor
    ): void {
        $this->defaultCardContentBackgroundColor = $defaultCardContentBackgroundColor;
    }

    public function getDefaultCardContentBorderColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentBorderColor;
    }

    public function setDefaultCardContentBorderColor(?WebsiteSettingsColors $defaultCardContentBorderColor): void
    {
        $this->defaultCardContentBorderColor = $defaultCardContentBorderColor;
    }

    public function getDefaultCardContentSeparatorColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentSeparatorColor;
    }

    public function setDefaultCardContentSeparatorColor(?WebsiteSettingsColors $defaultCardContentSeparatorColor): void
    {
        $this->defaultCardContentSeparatorColor = $defaultCardContentSeparatorColor;
    }

    public function getDefaultCardContentIconColor(): ?WebsiteSettingsColors
    {
        return $this->defaultCardContentIconColor;
    }

    public function setDefaultCardContentIconColor(?WebsiteSettingsColors $defaultCardContentIconColor): void
    {
        $this->defaultCardContentIconColor = $defaultCardContentIconColor;
    }
}
