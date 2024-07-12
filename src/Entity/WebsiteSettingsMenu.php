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
#[ORM\Table(name: 'sudcms_website_settings_menu')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsMenu implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings_menu';
    public const RESOURCE_KEY = 'website_settings_menu';
    public const FORM_KEY = 'website_settings_menu_details';
    public const SECURITY_CONTEXT = 'sulu.settings.website_settings';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $animationMenu = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $typeMenu = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    private ?bool $activateClickParentPageMenu = null;

    #[ORM\Column(type: Types::INTEGER, options: ['default' => 3, 'min' => 1, 'max' => 10])]
    private int $nbChildInMenu;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAnimationMenu(): ?string
    {
        return $this->animationMenu ?? 'right-to-left';
    }

    public function setAnimationMenu(?string $animationMenu): void
    {
        $this->animationMenu = $animationMenu;
    }

    public function getTypeMenu(): ?string
    {
        return $this->typeMenu ?? 'burger';
    }

    public function setTypeMenu(?string $typeMenu): void
    {
        $this->typeMenu = $typeMenu;
    }

    public function getActivateClickParentPageMenu(): ?bool
    {
        return $this->activateClickParentPageMenu;
    }

    public function setActivateClickParentPageMenu(?bool $activateClickParentPageMenu): void
    {
        $this->activateClickParentPageMenu = $activateClickParentPageMenu;
    }

    public function getNbChildInMenu(): int
    {
        return $this->nbChildInMenu ?? 3;
    }

    public function setNbChildInMenu(int $nbChildInMenu): void
    {
        $this->nbChildInMenu = $nbChildInMenu;
    }
}
