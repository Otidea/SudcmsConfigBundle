<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Doctrine\ORM\EntityManagerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-blocks-colors")
 *
 * @phpstan-type WebsiteSettingsBlocksColorsData array{
 *     id: int|null,
 *     name: string,
 *     titleColor: int,
 *     subTitleColor: int,
 *     paragraphColor: int,
 *     backgroundColor: int,
 * }
 */
class WebsiteSettingsBlocksColorsController extends AbstractRestController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DoctrineListRepresentationFactory $doctrineListRepresentationFactory,
        private readonly ParameterBagInterface $params,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function cgetAction(Request $request): Response
    {
        $isActive = $request->get('isActive');

        $filters = 'true' === $isActive ? ['isActive' => true] : [];

        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsBlocksColors::RESOURCE_KEY,
            $filters,
            ['locale' => $this->getLocale($request)],
        );

        return $this->handleView($this->view($listRepresentation));
    }

    public function getAction(int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsBlocksColors();
        }

        if (!$entity instanceof WebsiteSettingsBlocksColors) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request, int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsBlocksColors();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsBlocksColors) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsBlocksColorsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsBlocksColors();
        /** @var WebsiteSettingsBlocksColorsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function deleteAction(int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)->find($id);

        if (!$entity) {
            throw new NotFoundHttpException();
        }

        $this->entityManager->remove($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view(null, 204));
    }

    public function getDataForEntity(
        WebsiteSettingsBlocksColors $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'titleColor' => $entity->getTitleColor()->getId(),
            'subTitleColor' => $entity->getSubTitleColor()->getId(),
            'paragraphColor' => $entity->getParagraphColor()->getId(),
            'backgroundColor' => $entity->getBackgroundColor()->getId(),
            'hrColor' => $entity->getHrColor()->getId(),
            'isActive' => $entity->isActive() ?? false,
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsBlocksColors $entity): void
    {
        $entity->setTitleColor($this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['titleColor']));
        $entity->setSubTitleColor($this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['subTitleColor']));
        $entity->setParagraphColor($this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['paragraphColor']));
        $entity->setBackgroundColor($this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['backgroundColor']));
        $entity->setHrColor($this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['hrColor']));
        $entity->setActive($data['isActive'] ?? false);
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
