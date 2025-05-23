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

    /* SELECT DE RECHERCHE */
    #[ORM\OneToMany(mappedBy: 'defaultSearchTextColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchText;

    #[ORM\OneToMany(mappedBy: 'defaultSearchBackgroundColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchBackground;

    #[ORM\OneToMany(mappedBy: 'defaultSearchBorderColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchBorder;

    #[ORM\OneToMany(mappedBy: 'defaultSearchPopupTextColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchPopupText;

    #[ORM\OneToMany(mappedBy: 'defaultSearchPopupBackgroundColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchPopupBackground;

    #[ORM\OneToMany(mappedBy: 'defaultSearchPopupBorderColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchPopupBorder;

    #[ORM\OneToMany(mappedBy: 'defaultSearchPopupInputTextColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchPopupInputText;

    #[ORM\OneToMany(mappedBy: 'defaultSearchPopupInputBackgroundColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchPopupInputBackground;

    #[ORM\OneToMany(mappedBy: 'defaultSearchPopupHoverTextColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchPopupHoverText;

    #[ORM\OneToMany(mappedBy: 'defaultSearchPopupHoverBackgroundColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchPopupHoverBackground;

    #[ORM\OneToMany(mappedBy: 'defaultSearchPopupSelectedColor', targetEntity: WebsiteSettingsGeneralSearchSystem::class, orphanRemoval: true)]
    private iterable $websiteDefaultSearchPopupSelected;

    /* PAGINATION */
    #[ORM\OneToMany(mappedBy: 'defaultPaginationTextColor', targetEntity: WebsiteSettingsGeneralPagination::class, orphanRemoval: true)]
    private iterable $websiteDefaultPaginationText;

    #[ORM\OneToMany(mappedBy: 'defaultPaginationBackgroundColor', targetEntity: WebsiteSettingsGeneralPagination::class, orphanRemoval: true)]
    private iterable $websiteDefaultPaginationBackground;

    #[ORM\OneToMany(mappedBy: 'defaultPaginationBorderColor', targetEntity: WebsiteSettingsGeneralPagination::class, orphanRemoval: true)]
    private iterable $websiteDefaultPaginationBorder;

    #[ORM\OneToMany(mappedBy: 'defaultPaginationHoverTextColor', targetEntity: WebsiteSettingsGeneralPagination::class, orphanRemoval: true)]
    private iterable $websiteDefaultPaginationHoverText;

    #[ORM\OneToMany(mappedBy: 'defaultPaginationHoverBackgroundColor', targetEntity: WebsiteSettingsGeneralPagination::class, orphanRemoval: true)]
    private iterable $websiteDefaultPaginationHoverBackground;

    #[ORM\OneToMany(mappedBy: 'defaultPaginationHoverBorderColor', targetEntity: WebsiteSettingsGeneralPagination::class, orphanRemoval: true)]
    private iterable $websiteDefaultPaginationHoverBorder;

    #[ORM\OneToMany(mappedBy: 'defaultPaginationSelectedTextColor', targetEntity: WebsiteSettingsGeneralPagination::class, orphanRemoval: true)]
    private iterable $websiteDefaultPaginationSelectedText;

    #[ORM\OneToMany(mappedBy: 'defaultPaginationSelectedBackgroundColor', targetEntity: WebsiteSettingsGeneralPagination::class, orphanRemoval: true)]
    private iterable $websiteDefaultPaginationSelectedBackground;

    #[ORM\OneToMany(mappedBy: 'defaultPaginationSelectedBorderColor', targetEntity: WebsiteSettingsGeneralPagination::class, orphanRemoval: true)]
    private iterable $websiteDefaultPaginationSelectedBorder;

    /* VIGNETTES */
    #[ORM\OneToMany(mappedBy: 'defaultCardTextColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardText;

    #[ORM\OneToMany(mappedBy: 'defaultCardSecondTextColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardSecondText;

    #[ORM\OneToMany(mappedBy: 'defaultCardBackgroundColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardBackground;

    /* FICHE */
    #[ORM\OneToMany(mappedBy: 'defaultCardContentDateTextColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentDateText;

    #[ORM\OneToMany(mappedBy: 'defaultCardContentDateBackgroundColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentDateBackground;

    #[ORM\OneToMany(mappedBy: 'defaultCardContentDateBorderColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentDateBorder;

    #[ORM\OneToMany(mappedBy: 'defaultCardContentDateSeparatorColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentDateSeparator;

    #[ORM\OneToMany(mappedBy: 'defaultCardContentDateIconColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentDateIcon;

    #[ORM\OneToMany(mappedBy: 'defaultCardContentTitleColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentTitle;

    #[ORM\OneToMany(mappedBy: 'defaultCardContentTextColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentText;

    #[ORM\OneToMany(mappedBy: 'defaultCardContentBackgroundColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentBackground;

    #[ORM\OneToMany(mappedBy: 'defaultCardContentBorderColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentBorder;

    #[ORM\OneToMany(mappedBy: 'defaultCardContentSeparatorColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentSeparator;

    #[ORM\OneToMany(mappedBy: 'defaultCardContentIconColor', targetEntity: WebsiteSettingsGeneralCard::class, orphanRemoval: true)]
    private iterable $websiteDefaultCardContentIcon;

    /* POPUP */
    #[ORM\OneToMany(mappedBy: 'defaultPopupTitleColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteDefaultPopupTitle;

    #[ORM\OneToMany(mappedBy: 'defaultPopupTextColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteDefaultPopupText;

    #[ORM\OneToMany(mappedBy: 'defaultPopupBackgroundColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteDefaultPopupBackground;

    #[ORM\OneToMany(mappedBy: 'defaultPopupBorderColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteDefaultPopupBorder;

    #[ORM\OneToMany(mappedBy: 'defaultPopupSeparatorColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteDefaultPopupSeparator;

    #[ORM\OneToMany(mappedBy: 'defaultPopupIconColor', targetEntity: WebsiteSettingsGeneral::class, orphanRemoval: true)]
    private iterable $websiteDefaultPopupIcon;

    /* FORM */
    #[ORM\OneToMany(mappedBy: 'formInputColor', targetEntity: WebsiteSettingsGeneralForm::class, orphanRemoval: true)]
    private iterable $websiteFormInput;

    #[ORM\OneToMany(mappedBy: 'formInputTextColor', targetEntity: WebsiteSettingsGeneralForm::class, orphanRemoval: true)]
    private iterable $websiteFormInputText;

    #[ORM\OneToMany(mappedBy: 'formInputBorderColor', targetEntity: WebsiteSettingsGeneralForm::class, orphanRemoval: true)]
    private iterable $websiteFormInputBorder;

    #[ORM\OneToMany(mappedBy: 'formInputBorderFocusColor', targetEntity: WebsiteSettingsGeneralForm::class, orphanRemoval: true)]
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
}
