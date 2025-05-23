<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsButtonsStyles;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralSearchSystem;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Sulu\Component\Rest\AbstractRestController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-general-search-system")
 *
 * @phpstan-type WebsiteSettingsGeneralSearchSystemData array{
 *     id: int|null,
 *     defaultSearchTextColor: int,
 *     defaultSearchBackgroundColor: int,
 *     defaultSearchBorderColor: int,
 *     defaultSearchPopupTextColor: int,
 *     defaultSearchPopupBackgroundColor: int,
 *     defaultSearchPopupBorderColor: int,
 *     defaultSearchPopupInputTextColor: int,
 *     defaultSearchPopupInputBackgroundColor: int,
 *     defaultSearchPopupHoverTextColor: int,
 *     defaultSearchPopupHoverBackgroundColor: int,
 *     defaultSearchPopupSelectedColor: int,
 *     defaultSearchClearButtonStyle: int,
 *     defaultSearchValidButtonStyle: int,
 * }
 */
class WebsiteSettingsGeneralSearchSystemController extends AbstractRestController implements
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
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneralSearchSystem::class)->findOneBY([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneralSearchSystem();
        }

        if (!$entity instanceof WebsiteSettingsGeneralSearchSystem) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneralSearchSystem::class)->findOneBy([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneralSearchSystem();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsGeneralSearchSystem) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsGeneralSearchSystemData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsGeneralSearchSystem();
        /** @var WebsiteSettingsGeneralSearchSystemData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function getDataForEntity(
        WebsiteSettingsGeneralSearchSystem $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'searchTextColor' => $entity->getDefaultSearchTextColor()?->getId(),
            'searchBackgroundColor' => $entity->getDefaultSearchBackgroundColor()?->getId(),
            'searchBorderColor' => $entity->getDefaultSearchBorderColor()?->getId(),
            'searchPopupTextColor' => $entity->getDefaultSearchPopupTextColor()?->getId(),
            'searchPopupBackgroundColor' => $entity->getDefaultSearchPopupBackgroundColor()?->getId(),
            'searchPopupBorderColor' => $entity->getDefaultSearchPopupBorderColor()?->getId(),
            'searchPopupInputTextColor' => $entity->getDefaultSearchPopupInputTextColor()?->getId(),
            'searchPopupInputBackgroundColor' => $entity->getDefaultSearchPopupInputBackgroundColor()?->getId(),
            'searchPopupHoverTextColor' => $entity->getDefaultSearchPopupHoverTextColor()?->getId(),
            'searchPopupHoverBackgroundColor' => $entity->getDefaultSearchPopupHoverBackgroundColor()?->getId(),
            'searchPopupSelectedColor' => $entity->getDefaultSearchPopupSelectedColor()?->getId(),
            'clearButtonStyle' => $entity->getDefaultSearchClearButtonStyle()?->getId(),
            'searchButtonStyle' => $entity->getDefaultSearchValidButtonStyle()?->getId(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsGeneralSearchSystem $entity): void
    {
        $entity->setDefaultSearchTextColor(
            $data['searchTextColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['searchTextColor']
            ) : null
        );
        $entity->setDefaultSearchBackgroundColor(
            $data['searchBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['searchBackgroundColor']
            ) : null
        );
        $entity->setDefaultSearchBorderColor(
            $data['searchBorderColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['searchBorderColor']
            ) : null
        );
        $entity->setDefaultSearchPopupTextColor(
            $data['searchPopupTextColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['searchPopupTextColor']
            ) : null
        );
        $entity->setDefaultSearchPopupBackgroundColor(
            $data['searchPopupBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['searchPopupBackgroundColor']
            ) : null
        );
        $entity->setDefaultSearchPopupBorderColor(
            $data['searchPopupBorderColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['searchPopupBorderColor']
            ) : null
        );
        $entity->setDefaultSearchPopupInputTextColor(
            $data['searchPopupInputTextColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['searchPopupInputTextColor']
            ) : null
        );
        $entity->setDefaultSearchPopupInputBackgroundColor(
            $data['searchPopupInputBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['searchPopupInputBackgroundColor']
            ) : null
        );
        $entity->setDefaultSearchPopupHoverTextColor(
            $data['searchPopupHoverTextColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['searchPopupHoverTextColor']
            ) : null
        );
        $entity->setDefaultSearchPopupHoverBackgroundColor(
            $data['searchPopupHoverBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['searchPopupHoverBackgroundColor']
            ) : null
        );
        $entity->setDefaultSearchPopupSelectedColor(
            $data['searchPopupSelectedColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find(
                $data['searchPopupSelectedColor']
            ) : null
        );
        $entity->setDefaultSearchClearButtonStyle(
            $data['clearButtonStyle'] ? $this->entityManager->getRepository(
                WebsiteSettingsButtonsStyles::class
            )->find(
                $data['clearButtonStyle']
            ) : null
        );
        $entity->setDefaultSearchValidButtonStyle(
            $data['searchButtonStyle'] ? $this->entityManager->getRepository(
                WebsiteSettingsButtonsStyles::class
            )->find(
                $data['searchButtonStyle']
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
