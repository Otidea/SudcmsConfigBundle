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
 * @RouteResource("account-excerpt")
 *
 * @phpstan-type AccountExcerptData array{
 *     id: int|null,
 *     excerptTitle: string|null,
 *     excerptDescription: string|null,
 *     excerptImages: array|null,
 * }
 */
class AccountExcerptController extends AbstractRestController implements ClassResourceInterface,
                                                                         SecuredControllerInterface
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

        $accountExcerpt = $account?->getTranslation($locale);

        if (!$accountExcerpt) {
            $accountExcerpt = $account?->createTranslation($locale);
        }

        if (!$accountExcerpt) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($accountExcerpt)));
    }

    public function putAction(Request $request, int $id): Response
    {
        $locale = $this->getLocale($request);

        /** @var Account|null $contact */
        $account = $this->entityManager->getRepository(AccountInterface::class)->find($id);

        $accountExcerpt = $account->getTranslation($locale);

        if (!$accountExcerpt) {
            $accountExcerpt = $account->createTranslation($locale);
        }

        if (!$accountExcerpt) {
            throw new NotFoundHttpException();
        }

        /** @var AccountExcerptData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $accountExcerpt);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($accountExcerpt)));
    }

    /**
     * @return AccountExcerptData
     */
    protected function getDataForEntity(AccountTranslation $entity): array
    {
        return [
            'id' => $entity->getAccount()->getId(),
            'ext' => [
                'excerpt' => [
                    'title' => $entity->getExcerptTitle(),
                    'description' => $entity->getExcerptDescription(),
                    'images' => $entity->getExcerptImages()
                ],
            ],
        ];
    }

    /**
     * @param AccountExcerptData $data
     */
    protected function mapDataToEntity(array $data, AccountTranslation $entity): void
    {
        $entity->setExcerptTitle($data['ext']['excerpt']['title']);
        $entity->setExcerptDescription($data['ext']['excerpt']['description']);
        $entity->setExcerptImages($data['ext']['excerpt']['images']);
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
