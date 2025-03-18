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

    // Permet de définir le serveur possède NODE pour le build
    #[ORM\Column(type: Types::BOOLEAN, nullable: false)]
    private bool $serverNode = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => true])]
    private bool $breadcrumb = true;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'websiteBackground')]
    #[ORM\JoinColumn(name: 'background_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $backgroundColor = null;

    #[ORM\ManyToOne(targetEntity: MediaInterface::class)]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?MediaInterface $defaultImage = null;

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
