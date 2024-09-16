<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocks;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFontsProperties;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings_blocks")
 *
 * @phpstan-type WebsiteSettingsBlocksData array{
 *     id: int|null,
 *     primaryColor: string,
 *     secondaryColor: string,
 * }
 */
class WebsiteSettingsBlocksController extends AbstractRestController implements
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
        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocks::class)->findOneBY([]);

        if (!$entity) {
            $entity = new WebsiteSettingsBlocks();
        }

        if (!$entity instanceof WebsiteSettingsBlocks) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocks::class)->findOneBy([]);

        if (!$entity) {
            $entity = new WebsiteSettingsBlocks();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsBlocks) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsBlocksData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsBlocks();
        /** @var WebsiteSettingsBlocksData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function getDataForEntity(
        WebsiteSettingsBlocks $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'layout' => $entity->getLayout(),
            'shape' => $entity->getShape(),
            'radius' => $entity->getRadius(),
            'titleFont' => $entity->getTitleFont()?->getId(),
            'titleAlign' => $entity->getTitleAlign(),
            'subTitleFont' => $entity->getSubTitleFont()?->getId(),
            'subTitleAlign' => $entity->getSubTitleAlign(),
            'paragraphFont' => $entity->getParagraphFont()?->getId(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsBlocks $entity): void
    {
        $radius = 'rounded' === $data['shape'] ? ($data['radius'] ?: '') : null;

        $entity->setLayout($data['layout'] ?? null);
        $entity->setShape($data['shape'] ?? null);
        $entity->setRadius($radius);
        $entity->setTitleFont(
            $data['titleFont']
                ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($data['titleFont'])
                : null,
        );
        $entity->setTitleAlign($data['titleAlign'] ?? null);
        $entity->setSubTitleFont(
            $data['subTitleFont'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['subTitleFont'],
            ) : null,
        );
        $entity->setSubTitleAlign($data['subTitleAlign'] ?? null);
        $entity->setParagraphFont(
            $data['paragraphFont'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['paragraphFont'],
            ) : null,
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
