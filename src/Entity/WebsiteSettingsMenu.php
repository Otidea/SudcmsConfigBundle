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
#[ORM\Table(name: 'sudcms_website_settings_menu')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsMenu implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-menu';
    public const RESOURCE_KEY = 'website_settings_menu';
    public const FORM_KEY = 'website_settings_menu_details';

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

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuNavbarBackground')]
    #[ORM\JoinColumn(name: 'navbar_background_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $navbarBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuBackground')]
    #[ORM\JoinColumn(name: 'background_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $backgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuSecondBackground')]
    #[ORM\JoinColumn(name: 'second_background_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $secondBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuThirdBackground')]
    #[ORM\JoinColumn(name: 'third_background_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $thirdBackgroundColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuDivider')]
    #[ORM\JoinColumn(name: 'divider_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $dividerColor = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    private ?bool $displayLogoDesktop = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    private ?bool $displayLogoMobile = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    private ?bool $displayName = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuText')]
    #[ORM\JoinColumn(name: 'text_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $textColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuSecondText')]
    #[ORM\JoinColumn(name: 'second_text_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $secondTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuThirdText')]
    #[ORM\JoinColumn(name: 'third_text_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $thirdTextColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuTextBackgroundHover')]
    #[ORM\JoinColumn(name: 'text_background_hover_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $textBackgroundHoverColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuSecondTextBackgroundHover')]
    #[ORM\JoinColumn(name: 'second_text_background_hover_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $secondTextBackgroundHoverColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuThirdTextBackgroundHover')]
    #[ORM\JoinColumn(name: 'third_text_background_hover_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $thirdTextBackgroundHoverColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuTextHover')]
    #[ORM\JoinColumn(name: 'text_hover_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $textHoverColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuSecondTextHover')]
    #[ORM\JoinColumn(name: 'second_text_hover_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $secondTextHoverColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuThirdTextHover')]
    #[ORM\JoinColumn(name: 'third_text_hover_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $thirdTextHoverColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuBurgerOpen')]
    #[ORM\JoinColumn(name: 'burger_open_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $burgerOpenColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuBurgerClose')]
    #[ORM\JoinColumn(name: 'burger_close_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $burgerCloseColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuSocialMedia')]
    #[ORM\JoinColumn(name: 'social_media_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $socialMediaColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuSocialMediaHover')]
    #[ORM\JoinColumn(name: 'social_media_color_hover_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $socialMediaHoverColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'menuSocialMediaBackground')]
    #[ORM\JoinColumn(name: 'social_media_color_background_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $socialMediaBackgroundColor = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    private ?bool $displaySocialMediaInNavbar = null;

    #[ORM\ManyToOne(targetEntity: MediaInterface::class)]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?MediaInterface $image = null;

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

    public function getNavbarBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->navbarBackgroundColor;
    }

    public function setNavbarBackgroundColor(?WebsiteSettingsColors $navbarBackgroundColor): self
    {
        $this->navbarBackgroundColor = $navbarBackgroundColor;

        return $this;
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

    public function getSecondBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->secondBackgroundColor;
    }

    public function setSecondBackgroundColor(?WebsiteSettingsColors $secondBackgroundColor): self
    {
        $this->secondBackgroundColor = $secondBackgroundColor;

        return $this;
    }

    public function getThirdBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->thirdBackgroundColor;
    }

    public function setThirdBackgroundColor(?WebsiteSettingsColors $thirdBackgroundColor): self
    {
        $this->thirdBackgroundColor = $thirdBackgroundColor;

        return $this;
    }

    public function getDividerColor(): ?WebsiteSettingsColors
    {
        return $this->dividerColor;
    }

    public function setDividerColor(?WebsiteSettingsColors $dividerColor): self
    {
        $this->dividerColor = $dividerColor;

        return $this;
    }

    public function getDisplayLogoDesktop(): ?bool
    {
        return $this->displayLogoDesktop;
    }

    public function setDisplayLogoDesktop(?bool $displayLogoDesktop): self
    {
        $this->displayLogoDesktop = $displayLogoDesktop;

        return $this;
    }

    public function getDisplayLogoMobile(): ?bool
    {
        return $this->displayLogoMobile;
    }

    public function setDisplayLogoMobile(?bool $displayLogoMobile): self
    {
        $this->displayLogoMobile = $displayLogoMobile;

        return $this;
    }

    public function getDisplayName(): ?bool
    {
        return $this->displayName;
    }

    public function setDisplayName(?bool $displayName): self
    {
        $this->displayName = $displayName;

        return $this;
    }

    public function getTextColor(): ?WebsiteSettingsColors
    {
        return $this->textColor;
    }

    public function setTextColor(?WebsiteSettingsColors $textColor): self
    {
        $this->textColor = $textColor;

        return $this;
    }

    public function getSecondTextColor(): ?WebsiteSettingsColors
    {
        return $this->secondTextColor;
    }

    public function setSecondTextColor(?WebsiteSettingsColors $secondTextColor): self
    {
        $this->secondTextColor = $secondTextColor;

        return $this;
    }

    public function getThirdTextColor(): ?WebsiteSettingsColors
    {
        return $this->thirdTextColor;
    }

    public function setThirdTextColor(?WebsiteSettingsColors $thirdTextColor): self
    {
        $this->thirdTextColor = $thirdTextColor;

        return $this;
    }

    public function getTextBackgroundHoverColor(): ?WebsiteSettingsColors
    {
        return $this->textBackgroundHoverColor;
    }

    public function setTextBackgroundHoverColor(?WebsiteSettingsColors $textBackgroundHoverColor): self
    {
        $this->textBackgroundHoverColor = $textBackgroundHoverColor;

        return $this;
    }

    public function getSecondTextBackgroundHoverColor(): ?WebsiteSettingsColors
    {
        return $this->secondTextBackgroundHoverColor;
    }

    public function setSecondTextBackgroundHoverColor(?WebsiteSettingsColors $secondTextBackgroundHoverColor): self
    {
        $this->secondTextBackgroundHoverColor = $secondTextBackgroundHoverColor;

        return $this;
    }

    public function getThirdTextBackgroundHoverColor(): ?WebsiteSettingsColors
    {
        return $this->thirdTextBackgroundHoverColor;
    }

    public function setThirdTextBackgroundHoverColor(?WebsiteSettingsColors $thirdTextBackgroundHoverColor): self
    {
        $this->thirdTextBackgroundHoverColor = $thirdTextBackgroundHoverColor;

        return $this;
    }

    public function getTextHoverColor(): ?WebsiteSettingsColors
    {
        return $this->textHoverColor;
    }

    public function setTextHoverColor(?WebsiteSettingsColors $textHoverColor): self
    {
        $this->textHoverColor = $textHoverColor;

        return $this;
    }

    public function getSecondTextHoverColor(): ?WebsiteSettingsColors
    {
        return $this->secondTextHoverColor;
    }

    public function setSecondTextHoverColor(?WebsiteSettingsColors $secondTextHoverColor): self
    {
        $this->secondTextHoverColor = $secondTextHoverColor;

        return $this;
    }

    public function getThirdTextHoverColor(): ?WebsiteSettingsColors
    {
        return $this->thirdTextHoverColor;
    }

    public function setThirdTextHoverColor(?WebsiteSettingsColors $thirdTextHoverColor): self
    {
        $this->thirdTextHoverColor = $thirdTextHoverColor;

        return $this;
    }

    public function getBurgerOpenColor(): ?WebsiteSettingsColors
    {
        return $this->burgerOpenColor;
    }

    public function setBurgerOpenColor(?WebsiteSettingsColors $burgerOpenColor): self
    {
        $this->burgerOpenColor = $burgerOpenColor;

        return $this;
    }

    public function getBurgerCloseColor(): ?WebsiteSettingsColors
    {
        return $this->burgerCloseColor;
    }

    public function setBurgerCloseColor(?WebsiteSettingsColors $burgerCloseColor): self
    {
        $this->burgerCloseColor = $burgerCloseColor;

        return $this;
    }

    public function getSocialMediaColor(): ?WebsiteSettingsColors
    {
        return $this->socialMediaColor;
    }

    public function setSocialMediaColor(?WebsiteSettingsColors $socialMediaColor): self
    {
        $this->socialMediaColor = $socialMediaColor;

        return $this;
    }

    public function getSocialMediaHoverColor(): ?WebsiteSettingsColors
    {
        return $this->socialMediaHoverColor;
    }

    public function setSocialMediaHoverColor(?WebsiteSettingsColors $socialMediaHoverColor): self
    {
        $this->socialMediaHoverColor = $socialMediaHoverColor;

        return $this;
    }

    public function getSocialMediaBackgroundColor(): ?WebsiteSettingsColors
    {
        return $this->socialMediaBackgroundColor;
    }

    public function setSocialMediaBackgroundColor(?WebsiteSettingsColors $socialMediaBackgroundColor): self
    {
        $this->socialMediaBackgroundColor = $socialMediaBackgroundColor;

        return $this;
    }

    public function getDisplaySocialMediaInNavbar(): ?bool
    {
        return $this->displaySocialMediaInNavbar;
    }

    public function setDisplaySocialMediaInNavbar(?bool $displaySocialMediaInNavbar): self
    {
        $this->displaySocialMediaInNavbar = $displaySocialMediaInNavbar;

        return $this;
    }

    public function getImage(): ?MediaInterface
    {
        return $this->image;
    }

    public function setImage(?MediaInterface $image): self
    {
        $this->image = $image;

        return $this;
    }
}
