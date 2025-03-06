<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneral;
use Sulu\Bundle\MediaBundle\Entity\MediaInterface;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Sulu\Component\Rest\AbstractRestController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-general")
 *
 * @phpstan-type WebsiteSettingsGeneralData array{
 *     id: int|null,
 *     serverNode: bool,
 *     breadcrumb: bool,
 *     backgroundColor: int,
 *     defaultImage: string,
 *     fancyBoxDuration: int,
 *     fancyBoxShowProgress: bool,
 *     fancyboxShowDots: bool,
 * }
 */
class WebsiteSettingsGeneralController extends AbstractRestController implements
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
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneral::class)->findOneBY([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneral();
        }

        if (!$entity instanceof WebsiteSettingsGeneral) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneral::class)->findOneBy([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneral();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsGeneral) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsGeneralData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsGeneral();
        /** @var WebsiteSettingsGeneralData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function getDataForEntity(
        WebsiteSettingsGeneral $entity,
    ): array {
        $defaultImage = $entity->getDefaultImage();

        return [
            'id' => $entity->getId(),
            'serverNode' => $entity->getServerNode(),
            'breadcrumb' => $entity->getBreadcrumb(),
            'backgroundColor' => $entity->getBackgroundColor()?->getId(),
            'defaultImage' => $defaultImage instanceof MediaInterface
                ? ['id' => $defaultImage->getId()]
                : null,
            'fancyboxDuration' => $entity->getFancyboxDuration(),
            'fancyboxShowProgress' => $entity->getFancyboxShowProgress(),
            'fancyboxShowDots' => $entity->getFancyboxShowDots(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsGeneral $entity): void
    {
        $defaultImageId = $data['defaultImage']['id'] ?? null;

        $entity->setServerNode($data['serverNode'] ?? false);
        $entity->setBreadcrumb($data['breadcrumb'] ?? true);
        $entity->setBackgroundColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['backgroundColor'])
        );
        $entity->setDefaultImage($defaultImageId ? $this->mediaManager->getEntityById($defaultImageId) : null);
        $entity->setFancyboxDuration($data['fancyboxDuration'] ?? 1);
        $entity->setFancyboxShowProgress($data['fancyboxShowProgress'] ?? false);
        $entity->setFancyboxShowDots($data['fancyboxShowDots'] ?? false);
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
