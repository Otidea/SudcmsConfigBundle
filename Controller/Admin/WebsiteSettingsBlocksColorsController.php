<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin\WebsiteSettings;

use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsBlocksColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsFontsProperties;
use Doctrine\ORM\EntityManagerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @phpstan-type WebsiteSettingsBlocksColorsData array{
 *     id: int|null,
 *     name: string,
 *     titleColor: int,
 *     subTitleColor: int,
 *     paragraphColor: int,
 *     backgroundColor: int,
 * }
 */
class WebsiteSettingsBlocksColorsController extends AbstractController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DoctrineListRepresentationFactory $doctrineListRepresentationFactory,
        private readonly ParameterBagInterface $params,
    ) {
    }

    #[Route(path: '/admin/api/website-settings/blocks-colors', name: 'app.get_website_settings_blocks_colors_list', methods: ['GET'])]
    public function getList(Request $request): Response
    {
        $isActive = $request->get('isActive');

        $filters = 'true' === $isActive ? ['isActive' => true] : [];

        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsBlocksColors::RESOURCE_KEY,
            $filters,
            ['locale' => $this->getLocale($request)],
        );

        return $this->json($listRepresentation->toArray());
    }

    #[Route(path: '/admin/api/website-settings/blocks-colors/{id}', name: 'app.get_website_settings_blocks_colors', methods: ['GET'])]
    public function get(int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsBlocksColors();
        }

        if (!$entity instanceof WebsiteSettingsBlocksColors) {
            throw new NotFoundHttpException();
        }

        return $this->json($this->getDataForEntity($entity));
    }

    #[Route(path: '/admin/api/website-settings/blocks-colors/{id}', name: 'app.put_website_settings_blocks_colors', methods: ['PUT'])]
    public function put(Request $request, int $id): Response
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

        return $this->json($this->getDataForEntity($entity));
    }

    #[Route(path: '/admin/api/website-settings/blocks-colors', name: 'app.post_website_settings_blocks_colors', methods: ['POST'])]
    public function post(Request $request): Response
    {
        $entity = new WebsiteSettingsBlocksColors();
        /** @var WebsiteSettingsBlocksColorsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($entity), 201);
    }

    #[Route(path: '/admin/api/website-settings/blocks-colors/{id}', name: 'app.delete_website_settings_blocks_colors', methods: ['DELETE'])]
    public function delete(int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)->find($id);

        if (!$entity) {
            throw new NotFoundHttpException();
        }

        $this->entityManager->remove($entity);
        $this->entityManager->flush();

        return new Response(null, 204);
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
        return WebsiteSettingsBlocksColors::SECURITY_CONTEXT;
    }

    public function getLocale(Request $request): ?string
    {
        return $request->query->get('locale');
    }
}
