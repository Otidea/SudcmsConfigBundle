<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin\WebsiteSettings;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsMenu;
use Doctrine\ORM\EntityManagerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @phpstan-type WebsiteSettingsMenuData array{
 *     id: int|null,
 *     animationMenu: string,
 *     typeMenu: string,
 *     activateClickParentPageMenu: bool,
 *     nbChildInMenu: int,
 * }
 */
class WebsiteSettingsMenuController extends AbstractController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    #[Route(path: '/admin/api/website-settings/menu', name: 'app.get_website_settings_menu', methods: ['GET'])]
    public function get(): Response
    {
        $websiteSettings = $this->entityManager->getRepository(WebsiteSettingsMenu::class)->findOneBY([]);

        if (!$websiteSettings) {
            $websiteSettings = new WebsiteSettingsMenu();
        }

        if (!$websiteSettings instanceof WebsiteSettingsMenu) {
            throw new NotFoundHttpException();
        }

        return $this->json($this->getDataForEntity($websiteSettings));
    }

    #[Route(path: '/admin/api/website-settings/menu', name: 'app.put_website_settings_menu', methods: ['PUT'])]
    public function put(Request $request): Response
    {
        $websiteSettings = $this->entityManager->getRepository(WebsiteSettingsMenu::class)->findOneBy([]);

        if (!$websiteSettings) {
            $websiteSettings = new WebsiteSettingsMenu();
            $this->entityManager->persist($websiteSettings);
        }

        if (!$websiteSettings instanceof WebsiteSettingsMenu) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsMenuData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettings);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($websiteSettings));
    }

    #[Route(path: '/admin/api/website-settings/menu', name: 'app.post_website_settings_menu', methods: ['POST'])]
    public function post(Request $request): Response
    {
        $websiteSettings = new WebsiteSettingsMenu();
        /** @var WebsiteSettingsMenuData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettings);
        $this->entityManager->persist($websiteSettings);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($websiteSettings), 201);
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
        return WebsiteSettingsMenu::SECURITY_CONTEXT;
    }

    public function getLocale(Request $request): ?string
    {
        return $request->query->get('locale');
    }
}
