<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Entity\Contact;
use Otd\SudcmsConfigBundle\Entity\ContactTranslation;
use Sulu\Bundle\ContactBundle\Admin\ContactAdmin;
use Sulu\Bundle\ContactBundle\Entity\ContactInterface;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("contact-seo")
 *
 * @phpstan-type ContactSeoData array{
 *     id: int|null,
 *     seoTitle: string|null,
 *     seoDescription: string|null,
 *     seoKeywords: string|null,
 *     seoCanonicalUrl: string|null,
 *     seoNoIndex: bool|null,
 *     seoNoFollow: bool|null,
 *     seoHideInSitemap: bool|null,
 * }
 */
class ContactSeoController extends AbstractRestController implements ClassResourceInterface, SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function getAction(Request $request, int $id): Response
    {
        $locale = $this->getLocale($request);

        /** @var Contact|null $contact */
        $contact = $this->entityManager->getRepository(ContactInterface::class)->find($id);

        $contactSeo = $contact?->getTranslation($locale);

        if (!$contactSeo) {
            $contactSeo = $contact?->createTranslation($locale);
        }

        if (!$contactSeo) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($contactSeo)));
    }

    public function putAction(Request $request, int $id): Response
    {
        $locale = $this->getLocale($request);

        /** @var Contact|null $contact */
        $contact = $this->entityManager->getRepository(ContactInterface::class)->find($id);

        $contactSeo = $contact->getTranslation($locale);

        if (!$contactSeo) {
            $contactSeo = $contact->createTranslation($locale);
        }

        if (!$contactSeo) {
            throw new NotFoundHttpException();
        }

        /** @var ContactSeoData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $contactSeo);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($contactSeo)));
    }

    /**
     * @return ContactSeoData
     */
    protected function getDataForEntity(ContactTranslation $entity): array
    {
        return [
            'id' => $entity->getContact()->getId(),
            'ext' => [
                'seo' => [
                    'title' => $entity->getSeoTitle(),
                    'description' => $entity->getSeoDescription(),
                    'keywords' => $entity->getSeoKeywords(),
                    'canonicalUrl' => $entity->getSeoCanonicalUrl(),
                    'noIndex' => $entity->getSeoNoIndex(),
                    'noFollow' => $entity->getSeoNoFollow(),
                    'hideInSitemap' => $entity->getSeoHideInSitemap(),
                ]
            ],
        ];
    }

    /**
     * @param ContactSeoData $data
     */
    protected function mapDataToEntity(array $data, ContactTranslation $entity): void
    {
        $entity->setSeoTitle($data['ext']['seo']['title']);
        $entity->setSeoDescription($data['ext']['seo']['description']);
        $entity->setSeoKeywords($data['ext']['seo']['keywords']);
        $entity->setSeoCanonicalUrl($data['ext']['seo']['canonicalUrl']);
        $entity->setSeoNoIndex($data['ext']['seo']['noIndex']);
        $entity->setSeoNoFollow($data['ext']['seo']['noFollow']);
        $entity->setSeoHideInSitemap($data['ext']['seo']['hideInSitemap']);
    }

    public function getSecurityContext(): string
    {
        return ContactAdmin::CONTACT_SECURITY_CONTEXT;
    }

    public function getLocale(Request $request): ?string
    {
        if ($request->query->has('locale')) {
            return $request->query->get('locale');
        }

        if ($request->getLocale()) {
            return $request->getLocale();
        }

        return null;
    }
}
