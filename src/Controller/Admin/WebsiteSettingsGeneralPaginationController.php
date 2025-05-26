<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralPagination;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Sulu\Component\Rest\AbstractRestController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-general-pagination")
 *
 * @phpstan-type WebsiteSettingsGeneralPaginationData array{
 *     id: int|null,
 *     defaultPaginationTextColor: int,
 *     defaultPaginationBackgroundColor: int,
 *     defaultPaginationBorderColor: int,
 *     defaultPaginationHoverTextColor: int,
 *     defaultPaginationHoverBackgroundColor: int,
 *     defaultPaginationHoverBorderColor: int,
 *     defaultPaginationSelectedTextColor: int,
 *     defaultPaginationSelectedBackgroundColor: int,
 *     defaultPaginationSelectedBorderColor: int,
 * }
 */
class WebsiteSettingsGeneralPaginationController extends AbstractRestController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MediaManagerInterface $mediaManager,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function getAction(): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneralPagination::class)->findOneBY([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneralPagination();
        }

        if (!$entity instanceof WebsiteSettingsGeneralPagination) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneralPagination::class)->findOneBy([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneralPagination();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsGeneralPagination) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsGeneralPaginationData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsGeneralPagination();
        /** @var WebsiteSettingsGeneralPaginationData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function getDataForEntity(
        WebsiteSettingsGeneralPagination $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'paginationTextColor' => $entity->getDefaultPaginationTextColor()?->getId(),
            'paginationBackgroundColor' => $entity->getDefaultPaginationBackgroundColor()?->getId(),
            'paginationBorderColor' => $entity->getDefaultPaginationBorderColor()?->getId(),
            'paginationHoverTextColor' => $entity->getDefaultPaginationHoverTextColor()?->getId(),
            'paginationHoverBackgroundColor' => $entity->getDefaultPaginationHoverBackgroundColor()?->getId(),
            'paginationHoverBorderColor' => $entity->getDefaultPaginationHoverBorderColor()?->getId(),
            'paginationSelectedTextColor' => $entity->getDefaultPaginationSelectedTextColor()?->getId(),
            'paginationSelectedBackgroundColor' => $entity->getDefaultPaginationSelectedBackgroundColor()?->getId(),
            'paginationSelectedBorderColor' => $entity->getDefaultPaginationSelectedBorderColor()?->getId(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsGeneralPagination $entity): void
    {
        $entity->setDefaultPaginationTextColor(
            $data['paginationTextColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['paginationTextColor']) : null
        );
        $entity->setDefaultPaginationBackgroundColor(
            $data['paginationBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['paginationBackgroundColor']
            ) : null
        );
        $entity->setDefaultPaginationBorderColor(
            $data['paginationBorderColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['paginationBorderColor']
            ) : null
        );
        $entity->setDefaultPaginationHoverTextColor(
            $data['paginationHoverTextColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['paginationHoverTextColor']
            ) : null
        );
        $entity->setDefaultPaginationHoverBackgroundColor(
            $data['paginationHoverBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['paginationHoverBackgroundColor']
            ) : null
        );
        $entity->setDefaultPaginationHoverBorderColor(
            $data['paginationHoverBorderColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['paginationHoverBorderColor']
            ) : null
        );
        $entity->setDefaultPaginationSelectedTextColor(
            $data['paginationSelectedTextColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['paginationSelectedTextColor']
            ) : null
        );
        $entity->setDefaultPaginationSelectedBackgroundColor(
            $data['paginationSelectedBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['paginationSelectedBackgroundColor']
            ) : null
        );
        $entity->setDefaultPaginationSelectedBorderColor(
            $data['paginationSelectedBorderColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['paginationSelectedBorderColor']
            ) : null
        );
    }

    public function getSecurityContext(): string
    {
        return WebsiteSettingsAdmin::SECURITY_CONTEXT;
    }

    public function getLocale(Request $request): ?string
    {
        return $request->query->get('locale');
    }
}
