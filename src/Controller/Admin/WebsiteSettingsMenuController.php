<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsMenu;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-menu")
 *
 * @phpstan-type WebsiteSettingsMenuData array{
 *     id: int|null,
 *     animationMenu: string,
 *     typeMenu: string,
 *     activateClickParentPageMenu: bool,
 *     nbChildInMenu: int,
 * }
 */
class WebsiteSettingsMenuController extends AbstractRestController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function getAction(): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsMenu::class)->findOneBY([]);

        if (!$entity) {
            $entity = new WebsiteSettingsMenu();
        }

        if (!$entity instanceof WebsiteSettingsMenu) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsMenu::class)->findOneBy([]);

        if (!$entity) {
            $entity = new WebsiteSettingsMenu();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsMenu) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsMenuData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsMenu();
        /** @var WebsiteSettingsMenuData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function getDataForEntity(
        WebsiteSettingsMenu $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'animationMenu' => $entity->getAnimationMenu(),
            'typeMenu' => $entity->getTypeMenu(),
            'activateClickParentPageMenu' => $entity->getActivateClickParentPageMenu(),
            'nbChildInMenu' => $entity->getNbChildInMenu(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsMenu $entity): void
    {
        $entity->setAnimationMenu($data['animationMenu'] ?? null);
        $entity->setTypeMenu($data['typeMenu'] ?? null);
        $entity->setActivateClickParentPageMenu($data['activateClickParentPageMenu'] ?? null);
        $entity->setNbChildInMenu($data['nbChildInMenu'] ?? null);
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
