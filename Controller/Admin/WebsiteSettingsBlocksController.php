<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin\WebsiteSettings;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsBlocks;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsFontsProperties;
use Doctrine\ORM\EntityManagerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @phpstan-type WebsiteSettingsBlocksData array{
 *     id: int|null,
 *     primaryColor: string,
 *     secondaryColor: string,
 * }
 */
class WebsiteSettingsBlocksController extends AbstractController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    #[Route(path: '/admin/api/website-settings/blocks', name: 'app.get_website_settings_blocks', methods: ['GET'])]
    public function get(): Response
    {
        $websiteSettingsBlocks = $this->entityManager->getRepository(WebsiteSettingsBlocks::class)->findOneBY([]);

        if (!$websiteSettingsBlocks) {
            $websiteSettingsBlocks = new WebsiteSettingsBlocks();
        }

        if (!$websiteSettingsBlocks instanceof WebsiteSettingsBlocks) {
            throw new NotFoundHttpException();
        }

        return $this->json($this->getDataForEntity($websiteSettingsBlocks));
    }

    #[Route(path: '/admin/api/website-settings/blocks', name: 'app.put_website_settings_blocks', methods: ['PUT'])]
    public function put(Request $request): Response
    {
        $websiteSettingsBlocks = $this->entityManager->getRepository(WebsiteSettingsBlocks::class)->findOneBy([]);

        if (!$websiteSettingsBlocks) {
            $websiteSettingsBlocks = new WebsiteSettingsBlocks();
            $this->entityManager->persist($websiteSettingsBlocks);
        }

        if (!$websiteSettingsBlocks instanceof WebsiteSettingsBlocks) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsBlocksData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettingsBlocks);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($websiteSettingsBlocks));
    }

    #[Route(path: '/admin/api/website-settings/blocks', name: 'app.post_website_settings_blocks', methods: ['POST'])]
    public function post(Request $request): Response
    {
        $websiteSettingsBlocks = new WebsiteSettingsBlocks();
        /** @var WebsiteSettingsBlocksData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettingsBlocks);
        $this->entityManager->persist($websiteSettingsBlocks);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($websiteSettingsBlocks), 201);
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
        $entity->setLayout($data['layout'] ?? null);
        $entity->setShape($data['shape'] ?? null);
        $entity->setRadius($data['radius'] ?? null);
        $entity->setTitleFont($this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($data['titleFont']) ?? null);
        $entity->setTitleAlign($data['titleAlign'] ?? null);
        $entity->setSubTitleFont($this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($data['subTitleFont']) ?? null);
        $entity->setSubTitleAlign($data['subTitleAlign'] ?? null);
        $entity->setParagraphFont($this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($data['paragraphFont']) ?? null);
    }

    public function getSecurityContext(): string
    {
        return WebsiteSettingsBlocks::SECURITY_CONTEXT;
    }

    public function getLocale(Request $request): ?string
    {
        return $request->query->get('locale');
    }
}
