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
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralPopup;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Sulu\Component\Rest\AbstractRestController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-general-popup")
 *
 * @phpstan-type WebsiteSettingsGeneralPopupData array{
 *     id: int|null,
 *     defaultPopupTitleColor: int,
 *     defaultPopupTextColor: int,
 *     defaultPopupBackgroundColor: int,
 *     defaultPopupBorderColor: int,
 *     defaultPopupSeparatorColor: int,
 *     defaultPopupIconColor: int,
 *     defaultPopupAcceptButtonStyle: int,
 *     defaultPopupCancelButtonStyle: int,
 * }
 */
class WebsiteSettingsGeneralPopupController extends AbstractRestController implements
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
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneralPopup::class)->findOneBY([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneralPopup();
        }

        if (!$entity instanceof WebsiteSettingsGeneralPopup) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneralPopup::class)->findOneBy([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneralPopup();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsGeneralPopup) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsGeneralPopupData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsGeneralPopup();
        /** @var WebsiteSettingsGeneralPopupData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function getDataForEntity(
        WebsiteSettingsGeneralPopup $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'popupTitleColor' => $entity->getDefaultPopupTitleColor()?->getId(),
            'popupTextColor' => $entity->getDefaultPopupTextColor()?->getId(),
            'popupBackgroundColor' => $entity->getDefaultPopupBackgroundColor()?->getId(),
            'popupBorderColor' => $entity->getDefaultPopupBorderColor()?->getId(),
            'popupSeparatorColor' => $entity->getDefaultPopupSeparatorColor()?->getId(),
            'popupIconColor' => $entity->getDefaultPopupIconColor()?->getId(),
            'popupAcceptButtonStyle' => $entity->getDefaultPopupAcceptButtonStyle()?->getId(),
            'popupCancelButtonStyle' => $entity->getDefaultPopupCancelButtonStyle()?->getId(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsGeneralPopup $entity): void
    {
        $entity->setDefaultPopupTitleColor(
            $data['popupTitleColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['popupTitleColor']
            ) : null
        );
        $entity->setDefaultPopupTextColor(
            $data['popupTextColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['popupTextColor']
            ) : null
        );
        $entity->setDefaultPopupBackgroundColor(
            $data['popupBackgroundColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['popupBackgroundColor']
            ) : null
        );
        $entity->setDefaultPopupBorderColor(
            $data['popupBorderColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['popupBorderColor']
            ) : null
        );
        $entity->setDefaultPopupSeparatorColor(
            $data['popupSeparatorColor'] ? $this->entityManager->getRepository(websiteSettingsColors::class)->find(
                $data['popupSeparatorColor']
            ) : null
        );
        $entity->setDefaultPopupIconColor(
            $data['popupIconColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['popupIconColor']
            ) : null
        );
        $entity->setDefaultPopupAcceptButtonStyle(
            $data['popupAcceptButtonStyle'] ? $this->entityManager->getRepository(
                WebsiteSettingsButtonsStyles::class
            )->find(
                $data['popupAcceptButtonStyle']
            ) : null
        );
        $entity->setDefaultPopupCancelButtonStyle(
            $data['popupCancelButtonStyle'] ? $this->entityManager->getRepository(
                WebsiteSettingsButtonsStyles::class
            )->find(
                $data['popupCancelButtonStyle']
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
