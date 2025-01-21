<?php

declare(strict_types = 1);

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
 *     shape: string,
 *     radius: string,
 *     titleFont: int|null,
 *     titleAlign: string,
 *     subTitleFont: int|null,
 *     listStyleUlLevel1: string,
 *     listStyleUlLevel2: string,
 *     listStyleUlLevel3: string,
 *     listStyleOlLevel1: string,
 *     listStyleOlLevel2: string,
 *     listStyleOlLevel3: string,
 *     paragraphFont: int|null,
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
            'shape' => $entity->getShape(),
            'radius' => $entity->getRadius(),
            'titleFont' => $entity->getTitleFont()?->getId(),
            'titleAlign' => $entity->getTitleAlign(),
            'subTitleFont' => $entity->getSubTitleFont()?->getId(),
            'listStyleUlLevel1' => $entity->getListStyleUlLevel1(),
            'listStyleUlLevel2' => $entity->getListStyleUlLevel2(),
            'listStyleUlLevel3' => $entity->getListStyleUlLevel3(),
            'listStyleOlLevel1' => $entity->getListStyleOlLevel1(),
            'listStyleOlLevel2' => $entity->getListStyleOlLevel2(),
            'listStyleOlLevel3' => $entity->getListStyleOlLevel3(),
            'paragraphFont' => $entity->getParagraphFont()?->getId(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsBlocks $entity): void
    {
        $radius = 'rounded' === $data['shape'] ? ($data['radius'] ?: '') : null;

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
        $entity->setListStyleUlLevel1($data['listStyleUlLevel1'] ?? 'disc');
        $entity->setListStyleUlLevel2($data['listStyleUlLevel2'] ?? 'disc');
        $entity->setListStyleUlLevel3($data['listStyleUlLevel3'] ?? 'disc');
        $entity->setListStyleOlLevel1($data['listStyleOlLevel1'] ?? 'lower-latin');
        $entity->setListStyleOlLevel2($data['listStyleOlLevel2'] ?? 'lower-latin');
        $entity->setListStyleOlLevel3($data['listStyleOlLevel3'] ?? 'lower-latin');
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
