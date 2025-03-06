<?php

namespace Otd\SudcmsConfigBundle\Service;

use PHPCR\SessionInterface;
use Sulu\Component\Webspace\Analyzer\RequestAnalyzerInterface;

readonly class ContactPageService
{
    public function __construct(
        private RequestAnalyzerInterface $requestAnalyzer,
        private SessionInterface $session
    ) {
    }

    /**
     * Permet de récupérer l'url de la page de liste des contacts
     * @param string $baseUrl
     * @return array|null
     */
    public function getContactPageBaseUrlAndUuid(string $baseUrl): ?array
    {
        $locale = $this->requestAnalyzer->getCurrentLocalization()?->getLocale();
        $queryManager = $this->session->getWorkspace()->getQueryManager();

        $query = 'SELECT * FROM [nt:unstructured] AS n
                  WHERE n.[i18n:' . $locale . '-template] = "address_book_list"';

        // Exécute la requête JCR-SQL2
        $rows = $queryManager->createQuery($query, 'JCR-SQL2')->execute();

        // Parcours des nœuds retournés
        foreach ($rows->getNodes() as $node) {
            // Si un nœud contient la propriété, on envoie la valeur
            if ($node->hasProperty('i18n:' . $locale . '-template') && $node->getProperty(
                    'i18n:' . $locale . '-template'
                )->getString() == 'address_book_list' && (trim(
                        $expectedBaseUrl = $node->getProperty('i18n:' . $locale . '-url')->getValue(),
                        '/'
                    ) == $baseUrl || 'admin' === $baseUrl || 'sitemap' === $baseUrl)) {
                return [
                    'expectedBaseUrl' => $expectedBaseUrl,
                    'uuid' => $node->getProperty('jcr:uuid')->getValue()
                ];
            }
        }

        // Retourne null si aucun nœud ne correspond
        return null;
    }
}
