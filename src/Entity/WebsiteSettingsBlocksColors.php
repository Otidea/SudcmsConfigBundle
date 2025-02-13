<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Otd\SudcmsConfigBundle\Repository\WebsiteSettingsBlocksColorsRepository;
use Sulu\Component\Persistence\Model\AuditableInterface;
use Sulu\Component\Persistence\Model\AuditableTrait;
use Sulu\Component\Persistence\Model\TimestampableTrait;

#[ORM\Entity(repositoryClass: WebsiteSettingsBlocksColorsRepository::class)]
#[ORM\Table(name: 'sudcms_website_settings_blocks_colors')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsBlocksColors implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-blocks-colors';
    public const RESOURCE_KEY = 'website_settings_blocks_colors';
    public const FORM_KEY = 'website_settings_blocks_colors_details';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'blockTitle')]
    #[ORM\JoinColumn(name: 'title_color_id', referencedColumnName: 'id', nullable: false)]
    private WebsiteSettingsColors $titleColor;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'blockSubTitle')]
    #[ORM\JoinColumn(name: 'sub_title_color_id', referencedColumnName: 'id', nullable: false)]
    private WebsiteSettingsColors $subTitleColor;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'blockParagraph')]
    #[ORM\JoinColumn(name: 'paragraph_color_id', referencedColumnName: 'id', nullable: false)]
    private WebsiteSettingsColors $paragraphColor;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'blockLink')]
    #[ORM\JoinColumn(name: 'link_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $linkColor;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'blockList')]
    #[ORM\JoinColumn(name: 'list_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $listColor;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'blockBackgroundParagraph')]
    #[ORM\JoinColumn(name: 'background_paragraph_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $backgroundParagraphColor;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'blockBackground')]
    #[ORM\JoinColumn(name: 'background_color_id', referencedColumnName: 'id', nullable: false)]
    private WebsiteSettingsColors $backgroundColor;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'blockHr')]
    #[ORM\JoinColumn(name: 'hr_color_id', referencedColumnName: 'id', nullable: false)]
    private WebsiteSettingsColors $hrColor;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false)]
    private bool $isActive = true;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitleColor(): WebsiteSettingsColors
    {
        return $this->titleColor;
    }

    public function setTitleColor(WebsiteSettingsColors $titleColor): self
    {
        $this->titleColor = $titleColor;

        return $this;
    }

    public function getSubTitleColor(): WebsiteSettingsColors
    {
        return $this->subTitleColor;
    }

    public function setSubTitleColor(WebsiteSettingsColors $subTitleColor): self
    {
        $this->subTitleColor = $subTitleColor;

        return $this;
    }

    public function getParagraphColor(): WebsiteSettingsColors
    {
        return $this->paragraphColor;
    }

    public function setParagraphColor(WebsiteSettingsColors $paragraphColor): self
    {
        $this->paragraphColor = $paragraphColor;

        return $this;
    }

    public function getLinkColor(): ?WebsiteSettingsColors
    {
        return $this->linkColor;
    }

    public function setLinkColor(?WebsiteSettingsColors $linkColor): self
    {
        $this->linkColor = $linkColor;

        return $this;
    }

    public function getListColor(): ?WebsiteSettingsColors
    {
        return $this->listColor;
    }

    public function setListColor(?WebsiteSettingsColors $listColor): self
    {
        $this->listColor = $listColor;

        return $this;
    }

    public function getBackgroundParagraphColor(): ?WebsiteSettingsColors
    {
        return $this->backgroundParagraphColor;
    }

    public function setBackgroundParagraphColor(?WebsiteSettingsColors $backgroundParagraphColor): self
    {
        $this->backgroundParagraphColor = $backgroundParagraphColor;

        return $this;
    }

    public function getBackgroundColor(): WebsiteSettingsColors
    {
        return $this->backgroundColor;
    }

    public function setBackgroundColor(WebsiteSettingsColors $backgroundColor): self
    {
        $this->backgroundColor = $backgroundColor;

        return $this;
    }

    public function getBackgroundColorHexadecimal(): string
    {
        return $this->backgroundColor->getHexadecimalColor();
    }

    public function getHrColor(): WebsiteSettingsColors
    {
        return $this->hrColor;
    }

    public function setHrColor(WebsiteSettingsColors $hrColor): self
    {
        $this->hrColor = $hrColor;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }
}
