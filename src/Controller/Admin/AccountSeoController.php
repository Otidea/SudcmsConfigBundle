<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Entity\Account;
use Otd\SudcmsConfigBundle\Entity\AccountTranslation;
use Sulu\Bundle\ContactBundle\Admin\ContactAdmin;
use Sulu\Bundle\ContactBundle\Entity\AccountInterface;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("account-seo")
 *
 * @phpstan-type AccountSeoData array{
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
class AccountSeoController extends AbstractRestController implements ClassResourceInterface, SecuredControllerInterface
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

        /** @var Account|null $account */
        $account = $this->entityManager->getRepository(AccountInterface::class)->find($id);

        $accountSeo = $account?->getTranslation($locale);

        if (!$accountSeo) {
            $accountSeo = $account?->createTranslation($locale);
        }

        if (!$accountSeo) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($accountSeo)));
    }

    public function putAction(Request $request, int $id): Response
    {
        $locale = $this->getLocale($request);

        /** @var Account|null $account */
        $account = $this->entityManager->getRepository(AccountInterface::class)->find($id);

        $accountSeo = $account->getTranslation($locale);

        if (!$accountSeo) {
            $accountSeo = $account->createTranslation($locale);
        }

        if (!$accountSeo) {
            throw new NotFoundHttpException();
        }

        /** @var AccountSeoData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $accountSeo);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($accountSeo)));
    }

    /**
     * @return AccountSeoData
     */
    protected function getDataForEntity(AccountTranslation $entity): array
    {
        return [
            'id' => $entity->getAccount()->getId(),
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
     * @param AccountSeoData $data
     */
    protected function mapDataToEntity(array $data, AccountTranslation $entity): void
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
