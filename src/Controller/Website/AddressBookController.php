<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Website;

use Doctrine\Common\Cache\Cache;
use FOS\RestBundle\Controller\Annotations\Route;
use Otd\SudcmsConfigBundle\Entity\Contact;
use Otd\SudcmsConfigBundle\Service\ContactPageService;
use Sulu\Bundle\ContactBundle\Entity\AccountInterface;
use Sulu\Bundle\ContactBundle\Entity\AccountRepository;
use Sulu\Bundle\ContactBundle\Entity\ContactInterface;
use Sulu\Bundle\ContactBundle\Entity\ContactRepository;
use Sulu\Bundle\PreviewBundle\Preview\Preview;
use Sulu\Bundle\WebsiteBundle\Resolver\TemplateAttributeResolverInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Route(
    path: '/{_locale}',
)]
class AddressBookController extends AbstractController
{
    public function __construct(
        private readonly AccountRepository $accountRepository,
        private readonly Cache $cache,
        private readonly ContactPageService $contactPageService,
        private readonly ContactRepository $contactRepository,
        private readonly TemplateAttributeResolverInterface $templateAttributeResolver
    ) {
    }

    public function indexAction(
        Request $request,
        Contact $contact,
        $attributes = [],
        $preview = false,
        $partial = false
    ): Response|array {
        if (!$contact) {
            throw new NotFoundHttpException();
        }

        $datas = $this->show($request, 'admin', 'contact', $contact->getId());

        $parameters = $this->templateAttributeResolver->resolve([
            'contact' => $contact,
            'content' => $datas['content'],
            'uuid' => $datas['uuid'],
            'additional_breadcrumb_datas' => $datas['additional_breadcrumb_datas'],
        ]);

        if ($partial) {
            $response = $this->renderBlock(
                '@OtdSudcmsConfig/pages/address_book_card.html.twig',
                'content',
                $parameters
            );
        } elseif ($preview) {
            $response = $this->renderPreview(
                '@OtdSudcmsConfig/pages/address_book_card.html.twig',
                $parameters
            );
        } else {
            $response = $this->renderView(
                '@OtdSudcmsConfig/pages/address_book_card.html.twig',
                $parameters
            );
        }

        $content = $response instanceof Response ? $response->getContent() : $response;

        return new Response($content);
    }

    protected function renderPreview(string $view, array $parameters = []): string
    {
        $parameters['previewParentTemplate'] = $view;
        $parameters['previewContentReplacer'] = Preview::CONTENT_REPLACER;

        return $this->renderView('@SuluWebsite/Preview/preview.html.twig', $parameters);
    }

    #[Route('/{baseUrl}/{type}/{fullName}/{id}', name: 'otd_sudcmsconfig_website_address_book_card', requirements: ['id' => '\d+'])]
    public function show(Request $request, string $baseUrl, string $type, int $id): Response|array
    {
        $contactPageBaseUrlAndUuid = $this->contactPageService->getContactPageBaseUrlAndUuid($baseUrl);

        if (!$contactPageBaseUrlAndUuid['expectedBaseUrl'] || (trim(
                    $contactPageBaseUrlAndUuid['expectedBaseUrl'],
                    '/'
                ) !== $baseUrl && $baseUrl !== 'admin')) {
            throw $this->createNotFoundException('Page introuvable');
        }

        $contact = $type == 'contact' ? $this->getContactDatas($id) : $this->getAccountDatas($id);
        $contactName = $type == 'contact' ? $contact->getFirstName() . ' ' . $contact->getLastName(
            ) : $contact->getName();

        $translation = $contact->getTranslation($request->getLocale());

        $content = [
            'title' => $contactName,
            'title_color' => [
                'name' => 'white'
            ],
            'breadcrumb_color' => [
                'name' => 'white',
                'hexadecimalColor' => '#ffffff'
            ],
            'hero_section_image' => null,
            'description' => $translation?->getDescription(),
            'blocks' => $type == 'contact' ? $translation?->getBlocks() : []
        ];

        $extension = [
            'seo' => [
                'title' => $translation?->getSeoTitle(),
                'description' => $translation?->getSeoDescription(),
                'keywords' => $translation?->getSeoKeywords(),
                'canonicalUrl' => $translation?->getSeoCanonicalUrl(),
                'noIndex' => $translation?->getSeoNoIndex(),
                'noFollow' => $translation?->getSeoNoFollow(),
            ],
            'excerpt' => [
                'title' => $translation?->getExcerptTitle(),
                'description' => $translation?->getExcerptDescription(),
                'images' => $translation?->getExcerptImages()
            ]
        ];

        $localizations = [];

        $additional_breadcrumb_datas = [
            [
                'title' => $contactName,
                'url' => '/' . $baseUrl . '/' . $type . '/' . strtolower(
                        trim(preg_replace('/[^a-z0-9]+/i', '-', $contactName))
                    ) . '/' . $id
            ]
        ];

        if ('admin' === $baseUrl) {
            return [
                'content' => $content,
                'uuid' => $contactPageBaseUrlAndUuid['uuid'],
                'additional_breadcrumb_datas' => $additional_breadcrumb_datas,
                'extension' => $extension,
                'localizations' => $localizations
            ];
        }

        return $this->render('@OtdSudcmsConfig/pages/address_book_card.html.twig', [
            'contact' => $contact,
            'contactId' => $id,
            'type' => $type,
            'content' => $content,
            'uuid' => $contactPageBaseUrlAndUuid['uuid'],
            'additional_breadcrumb_datas' => $additional_breadcrumb_datas,
            'extension' => $extension,
            'localizations' => $localizations
        ]);
    }

    /**
     * Méthode générique pour récupérer des données en cache ou depuis la base de données.
     *
     * @param int $id id à résoudre
     * @param object $repository Le repository à utiliser (contactRepository ou accountRepository)
     * @param string $cacheKey Le cache key pour stocker les résultats
     *
     * @return mixed|null
     */
    private function getDataFromCacheOrRepository(int $id, object $repository, string $cacheKey): mixed
    {
        if ($this->cache->contains($cacheKey . $id)) {
            return $this->cache->fetch($cacheKey . $id);
        }

        $data = $repository->find($id);
        if (null === $data) {
            return null;
        }

        $this->cache->save($cacheKey . $id, $data);

        return $data;
    }

    /**
     * @param int $id id to resolve
     *
     * @return ContactInterface|null
     */
    private function getContactDatas(int $id): ?ContactInterface
    {
        return $this->getDataFromCacheOrRepository($id, $this->contactRepository, 'contact_');
    }

    /**
     * @param int $id id to resolve
     *
     * @return AccountInterface|null
     */
    private function getAccountDatas(int $id): ?AccountInterface
    {
        return $this->getDataFromCacheOrRepository($id, $this->accountRepository, 'account_');
    }
}
