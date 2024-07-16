<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFonts;
use Doctrine\ORM\EntityManagerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-fonts")
 *
 * @phpstan-type WebsiteSettingsFontsData array{
 *     id: int|null,
 *     googleApiFontFamily: string,
 * }
 */
class WebsiteSettingsFontsController extends AbstractRestController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DoctrineListRepresentationFactory $doctrineListRepresentationFactory,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function cgetAction(Request $request): Response
    {
        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsFonts::RESOURCE_KEY,
            [],
            ['locale' => $this->getLocale($request)],
        );

        return $this->handleView($this->view($listRepresentation));
    }

    public function getAction(int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsFonts();
        }

        if (!$entity instanceof WebsiteSettingsFonts) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request, int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsFonts();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsFonts) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsFontsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsFonts();
        /** @var WebsiteSettingsFontsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function deleteAction(int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($id);

        if (!$entity) {
            throw new NotFoundHttpException();
        }

        $this->entityManager->remove($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view(null, 204));
    }

    public function getDataForEntity(
        WebsiteSettingsFonts $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'googleApiFontFamily' => $entity->getGoogleApiFontFamily(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsFonts $entity): void
    {
        $entity->setGoogleApiFontFamily($data['googleApiFontFamily']);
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
