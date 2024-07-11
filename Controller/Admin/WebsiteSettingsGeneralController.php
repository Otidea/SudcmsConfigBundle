<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin\WebsiteSettings;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsBlocks;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsGeneral;
use Doctrine\ORM\EntityManagerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @phpstan-type WebsiteSettingsGeneralData array{
 *     id: int|null,
 *     serverNode: bool,
 * }
 */
class WebsiteSettingsGeneralController extends AbstractController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    #[Route(path: '/admin/api/website-settings/general', name: 'app.get_website_settings_general', methods: ['GET'])]
    public function get(): Response
    {
        $websiteSettingsGeneral = $this->entityManager->getRepository(WebsiteSettingsGeneral::class)->findOneBY([]);

        if (!$websiteSettingsGeneral) {
            $websiteSettingsGeneral = new WebsiteSettingsGeneral();
        }

        if (!$websiteSettingsGeneral instanceof WebsiteSettingsGeneral) {
            throw new NotFoundHttpException();
        }

        return $this->json($this->getDataForEntity($websiteSettingsGeneral));
    }

    #[Route(path: '/admin/api/website-settings/general', name: 'app.put_website_settings_general', methods: ['PUT'])]
    public function put(Request $request): Response
    {
        $websiteSettingsGeneral = $this->entityManager->getRepository(WebsiteSettingsGeneral::class)->findOneBy([]);

        if (!$websiteSettingsGeneral) {
            $websiteSettingsGeneral = new WebsiteSettingsGeneral();
            $this->entityManager->persist($websiteSettingsGeneral);
        }

        if (!$websiteSettingsGeneral instanceof WebsiteSettingsGeneral) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsGeneralData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettingsGeneral);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($websiteSettingsGeneral));
    }

    #[Route(path: '/admin/api/website-settings/general', name: 'app.post_website_settings_general', methods: ['POST'])]
    public function post(Request $request): Response
    {
        $websiteSettingsGeneral = new WebsiteSettingsGeneral();
        /** @var WebsiteSettingsGeneralData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettingsGeneral);
        $this->entityManager->persist($websiteSettingsGeneral);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($websiteSettingsGeneral), 201);
    }

    public function getDataForEntity(
        WebsiteSettingsGeneral $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'serverNode' => $entity->getServerNode(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsGeneral $entity): void
    {
        $entity->setServerNode($data['serverNode'] ?? false);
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
