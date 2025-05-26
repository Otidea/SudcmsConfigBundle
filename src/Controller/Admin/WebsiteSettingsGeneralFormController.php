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
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralForm;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Sulu\Component\Rest\AbstractRestController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-general-form")
 *
 * @phpstan-type WebsiteSettingsGeneralFormData array{
 *     id: int|null,
 *     formInputColor: int,
 *     formInputTextColor: int,
 *     formInputBorderColor: int,
 *     formInputBorderFocusColor: int,
 *     formInputRadius: string,
 *     formButtonStyle: int,
 * }
 */
class WebsiteSettingsGeneralFormController extends AbstractRestController implements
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
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneralForm::class)->findOneBY([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneralForm();
        }

        if (!$entity instanceof WebsiteSettingsGeneralForm) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneralForm::class)->findOneBy([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneralForm();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsGeneralForm) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsGeneralFormData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsGeneralForm();
        /** @var WebsiteSettingsGeneralFormData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function getDataForEntity(
        WebsiteSettingsGeneralForm $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'formInputColor' => $entity->getFormInputColor()?->getId(),
            'formInputTextColor' => $entity->getFormInputTextColor()?->getId(),
            'formInputBorderColor' => $entity->getFormInputBorderColor()?->getId(),
            'formInputBorderFocusColor' => $entity->getFormInputBorderFocusColor()?->getId(),
            'formInputRadius' => $entity->getFormInputRadius(),
            'formButtonStyle' => $entity->getFormButtonStyle()?->getId(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsGeneralForm $entity): void
    {
        $entity->setFormInputColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['formInputColor'])
        );
        $entity->setFormInputTextColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['formInputTextColor'])
        );
        $entity->setFormInputBorderColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['formInputBorderColor'])
        );
        $entity->setFormInputBorderFocusColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['formInputBorderFocusColor'])
        );
        $entity->setFormInputRadius($data['formInputRadius']);
        $entity->setFormButtonStyle(
            $this->entityManager->getRepository(WebsiteSettingsButtonsStyles::class)->find($data['formButtonStyle'])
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
