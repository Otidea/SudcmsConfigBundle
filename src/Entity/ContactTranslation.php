<?php

namespace Otd\SudcmsConfigBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Sulu\Component\Persistence\Model\AuditableInterface;
use Sulu\Component\Persistence\Model\AuditableTrait;

#[ORM\Entity]
#[ORM\Table(name: 'co_contacts_translation')]
class ContactTranslation implements AuditableInterface
{
    use AuditableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Contact::class, inversedBy: 'translations')]
    #[ORM\JoinColumn(nullable: false)]
    private Contact $contact;

    #[ORM\Column(type: 'string', length: 5)]
    private string $locale;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'contactTitle')]
    #[ORM\JoinColumn(name: 'title_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $titleColor = null;

    #[ORM\ManyToOne(targetEntity: WebsiteSettingsColors::class, inversedBy: 'contactBreadcrumb')]
    #[ORM\JoinColumn(name: 'breadcrumb_color_id', referencedColumnName: 'id', nullable: true)]
    private ?WebsiteSettingsColors $breadcrumbColor = null;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private bool $displayAssociatedAccount = false;

    #[ORM\Column(type: 'string', length: 60, nullable: true)]
    private ?string $titleAssociatedAccount = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'json', nullable: true)]
    #[Serializer\Expose]
    private ?array $blocks = null;

    #[ORM\Column(type: 'string', length: 55, nullable: true)]
    private ?string $seoTitle = null;

    #[ORM\Column(type: 'text', length: 160, nullable: true)]
    private ?string $seoDescription = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $seoKeywords = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $seoCanonicalUrl = null;

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $seoNoIndex = null;

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $seoNoFollow = null;

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $seoHideInSitemap = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $excerptTitle = null;

    #[ORM\Column(type: 'text', length: 255, nullable: true)]
    private ?string $excerptDescription = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $excerptImages = null;

    public function __construct(Contact $contact, string $locale)
    {
        $this->contact = $contact;
        $this->locale = $locale;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContact(): Contact
    {
        return $this->contact;
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function getTitleColor(): ?WebsiteSettingsColors
    {
        return $this->titleColor;
    }

    public function setTitleColor(?WebsiteSettingsColors $titleColor): self
    {
        $this->titleColor = $titleColor;

        return $this;
    }

    public function getBreadcrumbColor(): ?WebsiteSettingsColors
    {
        return $this->breadcrumbColor;
    }

    public function setBreadcrumbColor(?WebsiteSettingsColors $breadcrumbColor): self
    {
        $this->breadcrumbColor = $breadcrumbColor;

        return $this;
    }

    public function setDisplayAssociatedAccount(bool $displayAssociatedAccount): void
    {
        $this->displayAssociatedAccount = $displayAssociatedAccount;
    }

    public function getDisplayAssociatedAccount(): bool
    {
        return $this->displayAssociatedAccount;
    }

    public function getTitleAssociatedAccount(): ?string
    {
        return $this->titleAssociatedAccount;
    }

    public function setTitleAssociatedAccount(?string $titleAssociatedAccount): void
    {
        $this->titleAssociatedAccount = $titleAssociatedAccount;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getBlocks(): ?array
    {
        return $this->blocks ?? [];
    }

    public function setBlocks(?array $blocks): void
    {
        $this->blocks = $blocks;
    }

    public function getSeoTitle(): ?string
    {
        return $this->seoTitle;
    }

    public function setSeoTitle(?string $seoTitle): void
    {
        $this->seoTitle = $seoTitle;
    }

    public function getSeoDescription(): ?string
    {
        return $this->seoDescription;
    }

    public function setSeoDescription(?string $seoDescription): void
    {
        $this->seoDescription = $seoDescription;
    }

    public function getSeoKeywords(): ?string
    {
        return $this->seoKeywords;
    }

    public function setSeoKeywords(?string $seoKeywords): void
    {
        $this->seoKeywords = $seoKeywords;
    }

    public function getSeoCanonicalUrl(): ?string
    {
        return $this->seoCanonicalUrl;
    }

    public function setSeoCanonicalUrl(?string $seoCanonicalUrl): void
    {
        $this->seoCanonicalUrl = $seoCanonicalUrl;
    }

    public function getSeoNoIndex(): ?bool
    {
        return $this->seoNoIndex;
    }

    public function setSeoNoIndex(?bool $seoNoIndex): void
    {
        $this->seoNoIndex = $seoNoIndex;
    }

    public function getSeoNoFollow(): ?bool
    {
        return $this->seoNoFollow;
    }

    public function setSeoNoFollow(?bool $seoNoFollow): void
    {
        $this->seoNoFollow = $seoNoFollow;
    }

    public function getSeoHideInSitemap(): ?bool
    {
        return $this->seoHideInSitemap;
    }

    public function setSeoHideInSitemap(?bool $seoHideInSitemap): void
    {
        $this->seoHideInSitemap = $seoHideInSitemap;
    }

    public function getExcerptTitle(): ?string
    {
        return $this->excerptTitle;
    }

    public function setExcerptTitle(?string $excerptTitle): void
    {
        $this->excerptTitle = $excerptTitle;
    }

    public function getExcerptDescription(): ?string
    {
        return $this->excerptDescription;
    }

    public function setExcerptDescription(?string $excerptDescription): void
    {
        $this->excerptDescription = $excerptDescription;
    }

    public function getExcerptImages(): ?array
    {
        return $this->excerptImages;
    }

    public function setExcerptImages(?array $excerptImages): void
    {
        $this->excerptImages = $excerptImages;
    }
}
