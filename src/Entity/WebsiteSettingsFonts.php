<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Sulu\Component\Persistence\Model\AuditableInterface;
use Sulu\Component\Persistence\Model\AuditableTrait;
use Sulu\Component\Persistence\Model\TimestampableTrait;

#[ORM\Entity]
#[ORM\Table(name: 'sudcms_website_settings_fonts')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsFonts implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings_fonts';
    public const RESOURCE_KEY = 'website_settings_fonts';
    public const FORM_KEY = 'website_settings_fonts_details';
    public const SECURITY_CONTEXT = 'sulu.settings.website_settings';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    // Relations avec WebsiteSettingsFontsProperties
    #[ORM\OneToMany(mappedBy: 'font', targetEntity: WebsiteSettingsFontsProperties::class, orphanRemoval: true)]
    private iterable $properties;

    #[ORM\Column(type: Types::STRING, length: 255, unique: true, nullable: false)]
    private string $googleApiFontFamily;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProperties(): iterable
    {
        return $this->properties;
    }

    public function addProperty(WebsiteSettingsFontsProperties $property): self
    {
        $this->properties[] = $property;

        return $this;
    }

    public function getGoogleApiFontFamily(): string
    {
        return $this->googleApiFontFamily;
    }

    public function setGoogleApiFontFamily(string $googleApiFontFamily): self
    {
        $this->googleApiFontFamily = $googleApiFontFamily;

        return $this;
    }
}
