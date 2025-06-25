<?php

namespace Otd\SudcmsConfigBundle\Sitemap;

use Otd\SudcmsConfigBundle\Repository\ContactRepository;
use Otd\SudcmsConfigBundle\Service\ContactPageService;
use Sulu\Bundle\WebsiteBundle\Sitemap\Sitemap;
use Sulu\Bundle\WebsiteBundle\Sitemap\SitemapProviderInterface;
use Sulu\Bundle\WebsiteBundle\Sitemap\SitemapUrl;
use Sulu\Bundle\WebsiteBundle\Sitemap\SitemapAlternateLink;
use Sulu\Component\Webspace\Manager\WebspaceManagerInterface;

readonly class ContactExtensionSitemapProvider implements SitemapProviderInterface
{
    public function __construct(
        private ContactPageService $contactPageService,
        private ContactRepository $repository,
        private WebspaceManagerInterface $webspaceManager
    ) {
    }

    public function build($page, $scheme, $host): array
    {
        $baseUrl = $this->contactPageService->getContactPageBaseUrlAndUuid('sitemap')['expectedBaseUrl'];

        // Récupération de toutes les clés de webspace pour cet hôte
        $webspaceKeys = $this->getWebspaceKeysByHost($host);

        // On récupère toutes les locales possibles pour ces webspaces
        $locales = [];
        foreach ($webspaceKeys as $webspaceKey) {
            $webspace = $this->webspaceManager->findWebspaceByKey($webspaceKey);
            if ($webspace) {
                foreach ($webspace->getLocalizations() as $localization) {
                    $locales[] = $localization->getLanguage();
                }
            }
        }
        $locales = array_unique($locales); // Évite les doublons

        $result = [];
        foreach ($this->findContacts(100, ($page - 1) * 100) as $entity) {
            $type = method_exists($entity, 'getContact') ? 'contact' : 'account';
            $contact = $type === 'contact' ? $entity->getContact() : $entity->getAccount();
            $contactName = $type === 'contact'
                ? $contact->getFirstName() . '-' . $contact->getLastName()
                : $contact->getName();

            // Nettoyage du nom pour éviter des caractères spéciaux problématiques dans l'URL
            $contactName = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $contactName), '-'));

            $url = new SitemapUrl(
                $scheme . '://' . $host . $baseUrl . '/' . $entity->getLocale(
                ) . '/' . $type . '/' . $contactName . '/' . $contact->getId(),
                $entity->getLocale(),
                $entity->getLocale(),
                $entity->getChanged()
            );

            // Ajout des URLs alternatives pour chaque langue sous forme d'objet SitemapAlternateLink
            foreach ($locales as $locale) {
                if ($locale !== $entity->getLocale()) {
                    $altHref = $scheme . '://' . $host . $baseUrl . '/' . $locale . '/' . $type . '/' . $contactName . '/' . $contact->getId(
                        );
                    $url->addAlternateLink(new SitemapAlternateLink($altHref, $locale));
                }
            }

            $result[] = $url;
        }

        return $result;
    }

    public function createSitemap($scheme, $host): Sitemap
    {
        return new Sitemap($this->getAlias(), $this->getMaxPage($scheme, $host));
    }

    public function getAlias(): string
    {
        return 'contacts';
    }

    public function getMaxPage($scheme, $host): ?float
    {
        return ceil($this->repository->countForSitemap() / 100);
    }

    private function findContacts(?int $limit = null, ?int $offset = null): array
    {
        return $this->repository->findAllForSitemap($limit, $offset);
    }

    private function getWebspaceKeysByHost(string $host): array
    {
        $portalInformations = $this->webspaceManager->findPortalInformationsByHostIncludingSubdomains($host);

        $webspaceKeys = [];
        foreach ($portalInformations as $portalInformation) {
            $webspaceKeys[] = $portalInformation->getWebspaceKey();
        }

        return array_unique($webspaceKeys);
    }
}
