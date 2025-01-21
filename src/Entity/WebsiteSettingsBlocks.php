<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Otd\SudcmsConfigBundle\Repository\WebsiteSettingsBlocksRepository;
use Sulu\Component\Persistence\Model\AuditableInterface;
use Sulu\Component\Persistence\Model\AuditableTrait;
use Sulu\Component\Persistence\Model\TimestampableTrait;

#[ORM\Entity(repositoryClass: WebsiteSettingsBlocksRepository::class)]
#[ORM\Table(name: 'sudcms_website_settings_blocks')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsBlocks implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings_blocks';
    public const RESOURCE_KEY = 'website_settings_blocks';
    public const FORM_KEY = 'website_settings_blocks_details';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $shape = null;

    #[ORM\Column(type: Types::STRING, length: 15, nullable: true)]
    private ?string $radius = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'blockTitle')]
    #[ORM\JoinColumn(name: 'title_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $titleFont = null;

    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    private ?string $titleAlign = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'blockSubTitle')]
    #[ORM\JoinColumn(name: 'sub_title_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $subTitleFont = null;

    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    private ?string $listStyleUlLevel1 = null;

    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    private ?string $listStyleUlLevel2 = null;

    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    private ?string $listStyleUlLevel3 = null;

    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    private ?string $listStyleOlLevel1 = null;

    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    private ?string $listStyleOlLevel2 = null;

    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    private ?string $listStyleOlLevel3 = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsFontsProperties::class, inversedBy: 'blockParagraph')]
    #[ORM\JoinColumn(name: 'paragraph_font_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsFontsProperties $paragraphFont = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getShape(): ?string
    {
        return $this->shape;
    }

    public function setShape(?string $shape): void
    {
        $this->shape = $shape;
    }

    public function getRadius(): ?string
    {
        return $this->radius;
    }

    public function setRadius(?string $radius): void
    {
        $this->radius = $radius;
    }

    public function getTitleFont(): ?WebsiteSettingsFontsProperties
    {
        return $this->titleFont;
    }

    public function setTitleFont(?WebsiteSettingsFontsProperties $titleFont): void
    {
        $this->titleFont = $titleFont;
    }

    public function getTitleAlign(): ?string
    {
        return $this->titleAlign;
    }

    public function setTitleAlign(?string $titleAlign): void
    {
        $this->titleAlign = $titleAlign;
    }

    public function getSubTitleFont(): ?WebsiteSettingsFontsProperties
    {
        return $this->subTitleFont;
    }

    public function setSubTitleFont(?WebsiteSettingsFontsProperties $subTitleFont): void
    {
        $this->subTitleFont = $subTitleFont;
    }

    public function getListStyleUlLevel1(): ?string
    {
        return $this->listStyleUlLevel1;
    }

    public function setListStyleUlLevel1(?string $listStyleUlLevel1): void
    {
        $this->listStyleUlLevel1 = $listStyleUlLevel1;
    }

    public function getListStyleUlLevel2(): ?string
    {
        return $this->listStyleUlLevel2;
    }

    public function setListStyleUlLevel2(?string $listStyleUlLevel2): void
    {
        $this->listStyleUlLevel2 = $listStyleUlLevel2;
    }

    public function getListStyleUlLevel3(): ?string
    {
        return $this->listStyleUlLevel3;
    }

    public function setListStyleUlLevel3(?string $listStyleUlLevel3): void
    {
        $this->listStyleUlLevel3 = $listStyleUlLevel3;
    }

    public function getListStyleOlLevel1(): ?string
    {
        return $this->listStyleOlLevel1;
    }

    public function setListStyleOlLevel1(?string $listStyleOlLevel1): void
    {
        $this->listStyleOlLevel1 = $listStyleOlLevel1;
    }

    public function getListStyleOlLevel2(): ?string
    {
        return $this->listStyleOlLevel2;
    }

    public function setListStyleOlLevel2(?string $listStyleOlLevel2): void
    {
        $this->listStyleOlLevel2 = $listStyleOlLevel2;
    }

    public function getListStyleOlLevel3(): ?string
    {
        return $this->listStyleOlLevel3;
    }

    public function setListStyleOlLevel3(?string $listStyleOlLevel3): void
    {
        $this->listStyleOlLevel3 = $listStyleOlLevel3;
    }

    public function getParagraphFont(): ?WebsiteSettingsFontsProperties
    {
        return $this->paragraphFont;
    }

    public function setParagraphFont(?WebsiteSettingsFontsProperties $paragraphFont): void
    {
        $this->paragraphFont = $paragraphFont;
    }
}
