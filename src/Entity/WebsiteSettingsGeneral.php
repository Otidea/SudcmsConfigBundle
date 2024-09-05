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
}
