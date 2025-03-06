<?php

namespace Otd\SudcmsConfigBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Sulu\Bundle\ContactBundle\Entity\Contact as SuluContact;

#[ORM\Entity]
#[ORM\Table(name: 'co_contacts')]
#[Serializer\ExclusionPolicy('all')]
class Contact extends SuluContact
{
    public const ROUTE_KEY_SEO = 'contact-seo';
    public const ROUTE_KEY_EXCERPT = 'contact-excerpt';
    public const ROUTE_KEY_CONTENT = 'contact-content';
    public const RESOURCE_KEY_SEO = 'contact_seo';
    public const RESOURCE_KEY_EXCERPT = 'contact_excerpt';
    public const RESOURCE_KEY_CONTENT = 'contact_content';
    public const FORM_KEY_SEO = 'contact_seo';
    public const FORM_KEY_EXCERPT = 'contact_excerpt';
    public const FORM_KEY_CONTENT = 'contact_content';

    #[ORM\OneToMany(mappedBy: 'contact', targetEntity: ContactTranslation::class, cascade: [
        'all'
    ], fetch: 'EXTRA_LAZY', orphanRemoval: true, indexBy: 'locale')]
    #[Serializer\Exclude]
    private $translations;

    /**
     * @return array<string, ContactTranslation>
     */
    public function getTranslations(): array
    {
        return $this->translations->toArray();
    }

    public function getTranslation(string $locale = 'fr'): ?ContactTranslation
    {
        if (!$this->translations->containsKey($locale)) {
            return null;
        }
        return $this->translations->get($locale);
    }

    public function createTranslation(string $locale): ContactTranslation
    {
        $translation = new ContactTranslation($this, $locale);
        $this->translations->set($locale, $translation);
        return $translation;
    }
}
