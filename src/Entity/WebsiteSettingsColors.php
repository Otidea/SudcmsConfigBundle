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
#[ORM\Table(name: 'sudcms_website_settings_colors')]
#[Serializer\ExclusionPolicy('all')]
class WebsiteSettingsColors implements AuditableInterface
{
    use AuditableTrait;
    use TimestampableTrait;

    public const ROUTE_KEY = 'website-settings-colors';
    public const RESOURCE_KEY = 'website_settings_colors';
    public const FORM_KEY = 'website_settings_colors_details';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 20, unique: true, nullable: false)]
    private string $name;

    #[ORM\Column(type: Types::STRING, length: 10, unique: true, nullable: false)]
    private string $hexadecimalColor;

    /* BLOCKS */
    #[ORM\OneToMany(mappedBy: 'titleColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockTitle;

    #[ORM\OneToMany(mappedBy: 'subTitleColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockSubTitle;

    #[ORM\OneToMany(mappedBy: 'paragraphColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockParagraph;

    #[ORM\OneToMany(mappedBy: 'linkColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockLink;

    #[ORM\OneToMany(mappedBy: 'listColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockList;

    #[ORM\OneToMany(mappedBy: 'backgroundParagraphColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockBackgroundParagraph;

    #[ORM\OneToMany(mappedBy: 'backgroundColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockBackground;

    #[ORM\OneToMany(mappedBy: 'hrColor', targetEntity: WebsiteSettingsBlocksColors::class, orphanRemoval: true)]
    private iterable $blockHr;

    /* BUTTONS */
    #[ORM\OneToMany(mappedBy: 'textColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonText;

    #[ORM\OneToMany(mappedBy: 'hoverTextColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonHoverText;

    #[ORM\OneToMany(mappedBy: 'borderColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonBorder;

    #[ORM\OneToMany(mappedBy: 'backgroundColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonBackground;

    #[ORM\OneToMany(mappedBy: 'hoverBackgroundColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonHoverBackground;

    #[ORM\OneToMany(mappedBy: 'hoverBorderColor', targetEntity: WebsiteSettingsButtonsStyles::class, orphanRemoval: true)]
    private iterable $buttonHoverBorder;

    /* GENERAL */
    #[ORM\OneToMany(mappedBy: 'backgroundColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteBackground;

    #[ORM\OneToMany(mappedBy: 'secondBackgroundColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteSecondBackground;

    #[ORM\OneToMany(mappedBy: 'textColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteText;

    #[ORM\OneToMany(mappedBy: 'secondTextColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteSecondText;

    #[ORM\OneToMany(mappedBy: 'linkColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteLink;

    #[ORM\OneToMany(mappedBy: 'secondLinkColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteSecondLink;

    #[ORM\OneToMany(mappedBy: 'defaultTitleColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteDefaultTitle;

    #[ORM\OneToMany(mappedBy: 'defaultBreadcrumbColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteDefaultBreadcrumb;

    /* FORM */
    #[ORM\OneToMany(mappedBy: 'formInputColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteFormInput;

    #[ORM\OneToMany(mappedBy: 'formInputTextColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteFormInputText;

    #[ORM\OneToMany(mappedBy: 'formInputBorderColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteFormInputBorder;

    #[ORM\OneToMany(mappedBy: 'formInputBorderFocusColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteFormInputBorderFocus;

    /* MENU  */
    #[ORM\OneToMany(mappedBy: 'navbarBackgroundColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuNavbarBackground;

    #[ORM\OneToMany(mappedBy: 'backgroundColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuBackground;

    #[ORM\OneToMany(mappedBy: 'secondBackgroundColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuSecondBackground;

    #[ORM\OneToMany(mappedBy: 'thirdBackgroundColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuThirdBackground;

    #[ORM\OneToMany(mappedBy: 'dividerColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuDivider;

    #[ORM\OneToMany(mappedBy: 'textColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuText;

    #[ORM\OneToMany(mappedBy: 'secondTextColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuSecondText;

    #[ORM\OneToMany(mappedBy: 'thirdTextColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuThirdText;

    #[ORM\OneToMany(mappedBy: 'textBackgroundHoverColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuTextBackgroundHover;

    #[ORM\OneToMany(mappedBy: 'secondTextBackgroundHoverColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuSecondTextBackgroundHover;

    #[ORM\OneToMany(mappedBy: 'thirdTextBackgroundHoverColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuThirdTextBackgroundHover;

    #[ORM\OneToMany(mappedBy: 'textHoverColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuTextHover;

    #[ORM\OneToMany(mappedBy: 'secondTextHoverColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuSecondTextHover;

    #[ORM\OneToMany(mappedBy: 'thirdTextHoverColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuThirdTextHover;

    #[ORM\OneToMany(mappedBy: 'burgerOpenColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuBurgerOpen;

    #[ORM\OneToMany(mappedBy: 'burgerCloseColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuBurgerClose;

    #[ORM\OneToMany(mappedBy: 'socialMediaColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuSocialMedia;

    #[ORM\OneToMany(mappedBy: 'socialMediaHoverColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuSocialMediaHover;

    #[ORM\OneToMany(mappedBy: 'socialMediaBackgroundColor', targetEntity: WebsiteSettingsMenu::class, orphanRemoval: true)]
    private iterable $menuSocialMediaBackground;

    #[ORM\OneToMany(mappedBy: 'titleColor', targetEntity: ContactTranslation::class, orphanRemoval: true)]
    private iterable $contactTitle;

    #[ORM\OneToMany(mappedBy: 'breadcrumbColor', targetEntity: ContactTranslation::class, orphanRemoval: true)]
    private iterable $contactBreadcrumb;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getHexadecimalColor(): string
    {
        return $this->hexadecimalColor;
    }

    public function setHexadecimalColor(string $hexadecimalColor): void
    {
        $this->hexadecimalColor = $hexadecimalColor;
    }

//    public function getBlockTitle(): iterable
//    {
//        return $this->blockTitle;
//    }
//
//    public function addBlockTitle(WebsiteSettingsBlocksColors $blockTitle): self
//    {
//        $this->blockTitle[] = $blockTitle;
//
//        return $this;
//    }
//
//    public function getBlockSubTitle(): iterable
//    {
//        return $this->blockSubTitle;
//    }
//
//    public function addBlockSubTitle(WebsiteSettingsBlocksColors $blockSubTitle): self
//    {
//        $this->blockSubTitle[] = $blockSubTitle;
//
//        return $this;
//    }
//
//    public function getBlockParagraph(): iterable
//    {
//        return $this->blockParagraph;
//    }
//
//    public function addBlockParagraph(WebsiteSettingsBlocksColors $blockParagraph): self
//    {
//        $this->blockParagraph[] = $blockParagraph;
//
//        return $this;
//    }
//
//    public function getBlockLink(): iterable
//    {
//        return $this->blockLink;
//    }
//
//    public function addBlockLink(WebsiteSettingsBlocksColors $blockLink): self
//    {
//        $this->blockLink[] = $blockLink;
//
//        return $this;
//    }
//
//    public function getBlockBackgroundParagraph(): iterable
//    {
//        return $this->blockBackgroundParagraph;
//    }
//
//    public function addBlockBackgroundParagraph(WebsiteSettingsBlocksColors $blockBackgroundParagraph): self
//    {
//        $this->blockBackgroundParagraph[] = $blockBackgroundParagraph;
//
//        return $this;
//    }
//
//    public function getBlockBackground(): iterable
//    {
//        return $this->blockBackground;
//    }
//
//    public function addBlockBackground(WebsiteSettingsBlocksColors $blockBackground): self
//    {
//        $this->blockBackground[] = $blockBackground;
//
//        return $this;
//    }
//
//    public function getBlockHr(): iterable
//    {
//        return $this->blockHr;
//    }
//
//    public function addBlockHr(WebsiteSettingsBlocksColors $blockHr): self
//    {
//        $this->blockHr[] = $blockHr;
//
//        return $this;
//    }
//
//    public function getButtonText(): iterable
//    {
//        return $this->buttonText;
//    }
//
//    public function addButtonText(WebsiteSettingsButtonsStyles $buttonText): self
//    {
//        $this->buttonText[] = $buttonText;
//
//        return $this;
//    }
//
//    public function getButtonHoverText(): iterable
//    {
//        return $this->buttonHoverText;
//    }
//
//    public function addButtonHoverText(WebsiteSettingsButtonsStyles $buttonHoverText): self
//    {
//        $this->buttonHoverText[] = $buttonHoverText;
//
//        return $this;
//    }
//
//    public function getButtonBorder(): iterable
//    {
//        return $this->buttonBorder;
//    }
//
//    public function addButtonBorder(WebsiteSettingsButtonsStyles $buttonBorder): self
//    {
//        $this->buttonBorder[] = $buttonBorder;
//
//        return $this;
//    }
//
//    public function getButtonBackground(): iterable
//    {
//        return $this->buttonBackground;
//    }
//
//    public function addButtonBackground(WebsiteSettingsButtonsStyles $buttonBackground): self
//    {
//        $this->buttonBackground[] = $buttonBackground;
//
//        return $this;
//    }
//
//    public function getButtonHoverBackground(): iterable
//    {
//        return $this->buttonHoverBackground;
//    }
//
//    public function addButtonHoverBackground(WebsiteSettingsButtonsStyles $buttonHoverBackground): self
//    {
//        $this->buttonHoverBackground[] = $buttonHoverBackground;
//
//        return $this;
//    }
//
//    public function getWebsiteBackground(): iterable
//    {
//        return $this->websiteBackground;
//    }
//
//    public function addWebsiteBackground(WebsiteSettingsBlocksColors $websiteBackground): self
//    {
//        $this->websiteBackground[] = $websiteBackground;
//
//        return $this;
//    }
//
//    public function getMenuNavbarBackground(): iterable
//    {
//        return $this->menuNavbarBackground;
//    }
//
//    public function addMenuNavbarBackground(WebsiteSettingsMenu $menuNavbarBackground): self
//    {
//        $this->menuNavbarBackground[] = $menuNavbarBackground;
//
//        return $this;
//    }
//
//    public function getMenuBackground(): iterable
//    {
//        return $this->menuBackground;
//    }
//
//    public function addMenuBackground(WebsiteSettingsMenu $menuBackground): self
//    {
//        $this->menuBackground[] = $menuBackground;
//
//        return $this;
//    }
//
//    public function getMenuSecondBackground(): iterable
//    {
//        return $this->menuSecondBackground;
//    }
//
//    public function addMenuSecondBackground(WebsiteSettingsMenu $menuSecondBackground): self
//    {
//        $this->menuSecondBackground[] = $menuSecondBackground;
//
//        return $this;
//    }
//
//    public function getMenuThirdBackground(): iterable
//    {
//        return $this->menuThirdBackground;
//    }
//
//    public function addMenuThirdBackground(WebsiteSettingsMenu $menuThirdBackground): self
//    {
//        $this->menuThirdBackground[] = $menuThirdBackground;
//
//        return $this;
//    }
//
//    public function getMenuDivider(): iterable
//    {
//        return $this->menuDivider;
//    }
//
//    public function addMenuDivider(WebsiteSettingsMenu $menuDivider): self
//    {
//        $this->menuDivider[] = $menuDivider;
//
//        return $this;
//    }
//
//    public function getMenuTextColor(): iterable
//    {
//        return $this->menuTextColor;
//    }
//
//    public function addMenuTextColor(WebsiteSettingsMenu $menuTextColor): self
//    {
//        $this->menuTextColor[] = $menuTextColor;
//
//        return $this;
//    }
//
//    public function getMenuSecondTextColor(): iterable
//    {
//        return $this->menuSecondTextColor;
//    }
//
//    public function addMenuSecondTextColor(WebsiteSettingsMenu $menuSecondTextColor): self
//    {
//        $this->menuSecondTextColor[] = $menuSecondTextColor;
//
//        return $this;
//    }
//
//    public function getMenuTextBackgroundHoverColor(): iterable
//    {
//        return $this->menuTextBackgroundHoverColor;
//    }
//
//    public function addMenuTextBackgroundHoverColor(WebsiteSettingsMenu $menuTextBackgroundHoverColor): self
//    {
//        $this->menuTextBackgroundHoverColor[] = $menuTextBackgroundHoverColor;
//
//        return $this;
//    }
//
//    public function getMenuSecondTextBackgroundHoverColor(): iterable
//    {
//        return $this->menuSecondTextBackgroundHoverColor;
//    }
//
//    public function addMenuSecondTextBackgroundHoverColor(WebsiteSettingsMenu $menuSecondTextBackgroundHoverColor): self
//    {
//        $this->menuSecondTextBackgroundHoverColor[] = $menuSecondTextBackgroundHoverColor;
//
//        return $this;
//    }
//
//    public function getMenuTextHoverColor(): iterable
//    {
//        return $this->menuTextHoverColor;
//    }
//
//    public function addMenuTextHoverColor(WebsiteSettingsMenu $menuTextHoverColor): self
//    {
//        $this->menuTextHoverColor[] = $menuTextHoverColor;
//
//        return $this;
//    }
//
//    public function getSecondMenuTextHoverColor(): iterable
//    {
//        return $this->menuSecondTextHoverColor;
//    }
//
//    public function addSecondMenuTextHoverColor(WebsiteSettingsMenu $menuSecondTextHoverColor): self
//    {
//        $this->menuSecondTextHoverColor[] = $menuSecondTextHoverColor;
//
//        return $this;
//    }
//
//    public function getMenuBurgerOpenColor(): iterable
//    {
//        return $this->menuBurgerOpenColor;
//    }
//
//    public function addMenuBurgerOpenColor(WebsiteSettingsMenu $menuBurgerOpenColor): self
//    {
//        $this->menuBurgerOpenColor[] = $menuBurgerOpenColor;
//
//        return $this;
//    }
//
//    public function getMenuBurgerCloseColor(): iterable
//    {
//        return $this->menuBurgerCloseColor;
//    }
//
//    public function addMenuBurgerCloseColor(WebsiteSettingsMenu $menuBurgerCloseColor): self
//    {
//        $this->menuBurgerCloseColor[] = $menuBurgerCloseColor;
//
//        return $this;
//    }
//
//    public function getMenuSocialMediaColor(): iterable
//    {
//        return $this->menuSocialMediaColor;
//    }
//
//    public function addMenuSocialMediaColor(WebsiteSettingsMenu $menuSocialMediaColor): self
//    {
//        $this->menuSocialMediaColor[] = $menuSocialMediaColor;
//
//        return $this;
//    }
//
//    public function getMenuSocialMediaHoverColor(): iterable
//    {
//        return $this->menuSocialMediaHoverColor;
//    }
//
//    public function addMenuSocialMediaHoverColor(WebsiteSettingsMenu $menuSocialMediaHoverColor): self
//    {
//        $this->menuSocialMediaHoverColor[] = $menuSocialMediaHoverColor;
//
//        return $this;
//    }
//
//    public function getMenuSocialMediaBackgroundColor(): iterable
//    {
//        return $this->menuSocialMediaBackgroundColor;
//    }
//
//    public function addMenuSocialMediaBackgroundColor(WebsiteSettingsMenu $menuSocialMediaBackgroundColor): self
//    {
//        $this->menuSocialMediaBackgroundColor[] = $menuSocialMediaBackgroundColor;
//
//        return $this;
//    }
}
