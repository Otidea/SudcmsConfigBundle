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
     * Récupère l'URL et le UUID de la page de liste des contacts.
     *
     * @param string $baseUrl
     * @return array|null
     */
    public function getContactPageBaseUrlAndUuid(string $baseUrl): ?array
    {
        $locale = $this->requestAnalyzer->getCurrentLocalization()?->getLocale();
        $queryManager = $this->session->getWorkspace()->getQueryManager();

        $templateProperty = "i18n:{$locale}-template";
        $urlProperty = "i18n:{$locale}-url";

        $query = <<<JCR
        SELECT * FROM [nt:unstructured] AS n
        WHERE n.[$templateProperty] = "address_book_list"
        JCR;

        $nodes = $queryManager->createQuery($query, 'JCR-SQL2')->execute()->getNodes();

        foreach ($nodes as $node) {
            if (!$node->hasProperty($templateProperty)) {
                continue;
            }

            $templateValue = $node->getProperty($templateProperty)->getString();
            if ($templateValue !== 'address_book_list') {
                continue;
            }

            $nodeUrl = trim($node->getProperty($urlProperty)->getValue(), '/');

            $isMatchingUrl = $nodeUrl === $baseUrl
                || $baseUrl === 'admin'
                || $baseUrl === 'address_book'
                || $baseUrl === 'sitemap';

            if ($isMatchingUrl) {
                return [
                    'expectedBaseUrl' => $nodeUrl,
                    'uuid' => $node->getProperty('jcr:uuid')->getValue(),
                ];
            }
        }

        return null;
    }
}
