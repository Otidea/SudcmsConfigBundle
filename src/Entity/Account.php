<?php

namespace Otd\SudcmsConfigBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Sulu\Bundle\ContactBundle\Entity\Account as SuluAccount;

#[ORM\Entity]
#[ORM\Table(name: 'co_accounts')]
#[Serializer\ExclusionPolicy('all')]
class Account extends SuluAccount
{
    public const ROUTE_KEY_SEO = 'account-seo';
    public const ROUTE_KEY_EXCERPT = 'account-excerpt';
    public const ROUTE_KEY_CONTENT = 'account-content';
    public const RESOURCE_KEY_SEO = 'account_seo';
    public const RESOURCE_KEY_EXCERPT = 'account_excerpt';
    public const RESOURCE_KEY_CONTENT = 'account_content';
    public const FORM_KEY_SEO = 'account_seo';
    public const FORM_KEY_EXCERPT = 'account_excerpt';
    public const FORM_KEY_CONTENT = 'account_content';

    #[ORM\OneToMany(mappedBy: 'account', targetEntity: AccountTranslation::class, cascade: [
        'all'
    ], fetch: 'EXTRA_LAZY', orphanRemoval: true, indexBy: 'locale')]
    #[Serializer\Exclude]
    private $translations;

    /**
     * @return array<string, AccountTranslation>
     */
    public function getTranslations(): array
    {
        return $this->translations->toArray();
    }

    public function getTranslation(string $locale = 'fr'): ?AccountTranslation
    {
        if (!$this->translations->containsKey($locale)) {
            return null;
        }
        return $this->translations->get($locale);
    }

    public function createTranslation(string $locale): AccountTranslation
    {
        $translation = new AccountTranslation($this, $locale);
        $this->translations->set($locale, $translation);
        return $translation;
    }
}
