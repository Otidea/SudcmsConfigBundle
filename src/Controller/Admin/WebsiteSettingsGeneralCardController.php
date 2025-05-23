<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralCard;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Sulu\Component\Rest\AbstractRestController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-general-card")
 *
 * @phpstan-type WebsiteSettingsGeneralCardData array{
 *     id: int|null,
 *     defaultCardTextColor: int,
 *     defaultCardSecondTextColor: int,
 *     defaultCardBackgroundColor: int,
 *     defaultCardContentDateTextColor: int,
 *     defaultCardContentDateBackgroundColor: int,
 *     defaultCardContentDateBorderColor: int,
 *     defaultCardContentDateSeparatorColor: int,
 *     defaultCardContentDateIconColor: int,
 *     defaultCardContentTitleColor: int,
 *     defaultCardContentTextColor: int,
 *     defaultCardContentBackgroundColor: int,
 *     defaultCardContentBorderColor: int,
 *     defaultCardContentSeparatorColor: int,
 *     defaultCardContentIconColor: int,
 * }
 */
class WebsiteSettingsGeneralCardController extends AbstractRestController implements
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
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneralCard::class)->findOneBY([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneralCard();
        }

        if (!$entity instanceof WebsiteSettingsGeneralCard) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneralCard::class)->findOneBy([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneralCard();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsGeneralCard) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsGeneralCardData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsGeneralCard();
        /** @var WebsiteSettingsGeneralCardData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function getDataForEntity(
        WebsiteSettingsGeneralCard $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'cardTextColor' => $entity->getDefaultCardTextColor()?->getId(),
            'cardSecondTextColor' => $entity->getDefaultCardSecondTextColor()?->getId(),
            'cardBackgroundColor' => $entity->getDefaultCardBackgroundColor()?->getId(),
            'cardContentDateTextColor' => $entity->getDefaultCardContentDateTextColor()?->getId(),
            'cardContentDateBackgroundColor' => $entity->getDefaultCardContentDateBackgroundColor()?->getId(),
            'cardContentDateBorderColor' => $entity->getDefaultCardContentDateBorderColor()?->getId(),
            'cardContentDateSeparatorColor' => $entity->getDefaultCardContentDateSeparatorColor()?->getId(),
            'cardContentDateIconColor' => $entity->getDefaultCardContentDateIconColor()?->getId(),
            'cardContentTitleColor' => $entity->getDefaultCardContentTitleColor()?->getId(),
            'cardContentTextColor' => $entity->getDefaultCardContentTextColor()?->getId(),
            'cardContentBackgroundColor' => $entity->getDefaultCardContentBackgroundColor()?->getId(),
            'cardContentBorderColor' => $entity->getDefaultCardContentBorderColor()?->getId(),
            'cardContentSeparatorColor' => $entity->getDefaultCardContentSeparatorColor()?->getId(),
            'cardContentIconColor' => $entity->getDefaultCardContentIconColor()?->getId(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsGeneralCard $entity): void
    {
        $entity->setDefaultCardTextColor(
            $data['cardTextColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['cardTextColor']
            ) : null
        );
        $entity->setDefaultCardSecondTextColor(
            $data['cardSecondTextColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardSecondTextColor']) : null
        );
        $entity->setDefaultCardBackgroundColor(
            $data['cardBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardBackgroundColor']) : null
        );
        $entity->setDefaultCardContentDateTextColor(
            $data['cardContentDateTextColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentDateTextColor']) : null
        );
        $entity->setDefaultCardContentDateBackgroundColor(
            $data['cardContentDateBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentDateBackgroundColor']) : null
        );
        $entity->setDefaultCardContentDateBorderColor(
            $data['cardContentDateBorderColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentDateBorderColor']) : null
        );
        $entity->setDefaultCardContentDateSeparatorColor(
            $data['cardContentDateSeparatorColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentDateSeparatorColor']) : null
        );
        $entity->setDefaultCardContentDateIconColor(
            $data['cardContentDateIconColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentDateIconColor']) : null
        );
        $entity->setDefaultCardContentTitleColor(
            $data['cardContentTitleColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentTitleColor']) : null
        );
        $entity->setDefaultCardContentTextColor(
            $data['cardContentTextColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentTextColor']) : null
        );
        $entity->setDefaultCardContentBackgroundColor(
            $data['cardContentBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentBackgroundColor']) : null
        );
        $entity->setDefaultCardContentBorderColor(
            $data['cardContentBorderColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentBorderColor']) : null
        );
        $entity->setDefaultCardContentSeparatorColor(
            $data['cardContentSeparatorColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentSeparatorColor']) : null
        );
        $entity->setDefaultCardContentIconColor(
            $data['cardContentIconColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['cardContentIconColor']) : null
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
