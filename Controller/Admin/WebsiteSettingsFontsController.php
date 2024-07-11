<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin\WebsiteSettings;

use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsFonts;
use Doctrine\ORM\EntityManagerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @phpstan-type WebsiteSettingsFontsData array{
 *     id: int|null,
 *     googleApiFontFamily: string,
 * }
 */
class WebsiteSettingsFontsController extends AbstractController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DoctrineListRepresentationFactory $doctrineListRepresentationFactory,
    ) {
    }

    #[Route(path: '/admin/api/website-settings/fonts', name: 'app.get_website_settings_fonts_list', methods: ['GET'])]
    public function getList(Request $request): Response
    {
        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsFonts::RESOURCE_KEY,
            [],
            ['locale' => $this->getLocale($request)],
        );

        return $this->json($listRepresentation->toArray());
    }

    #[Route(path: '/admin/api/website-settings/fonts/{id}', name: 'app.get_website_settings_fonts', methods: ['GET'])]
    public function get(int $id): Response
    {
        $websiteSettingsFonts = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($id);

        if (!$websiteSettingsFonts) {
            $websiteSettingsFonts = new WebsiteSettingsFonts();
        }

        if (!$websiteSettingsFonts instanceof WebsiteSettingsFonts) {
            throw new NotFoundHttpException();
        }

        return $this->json($this->getDataForEntity($websiteSettingsFonts));
    }

    #[Route(path: '/admin/api/website-settings/fonts/{id}', name: 'app.put_website_settings_fonts', methods: ['PUT'])]
    public function put(Request $request, int $id): Response
    {
        $websiteSettingsFonts = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($id);

        if (!$websiteSettingsFonts) {
            $websiteSettingsFonts = new WebsiteSettingsFonts();
            $this->entityManager->persist($websiteSettingsFonts);
        }

        if (!$websiteSettingsFonts instanceof WebsiteSettingsFonts) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsFontsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettingsFonts);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($websiteSettingsFonts));
    }

    #[Route(path: '/admin/api/website-settings/fonts', name: 'app.post_website_settings_fonts', methods: ['POST'])]
    public function post(Request $request): Response
    {
        $websiteSettingsFonts = new WebsiteSettingsFonts();
        /** @var WebsiteSettingsFontsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettingsFonts);
        $this->entityManager->persist($websiteSettingsFonts);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($websiteSettingsFonts), 201);
    }

    #[Route(path: '/admin/api/website-settings/fonts/{id}', name: 'app.delete_website_settings_fonts', methods: ['DELETE'])]
    public function delete(int $id): Response
    {
        $websiteSettingsFonts = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($id);

        if (!$websiteSettingsFonts) {
            throw new NotFoundHttpException();
        }

        $this->entityManager->remove($websiteSettingsFonts);
        $this->entityManager->flush();

        return new Response(null, 204);
    }

    public function getDataForEntity(
        WebsiteSettingsFonts $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'googleApiFontFamily' => $entity->getGoogleApiFontFamily(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsFonts $entity): void
    {
        $entity->setGoogleApiFontFamily($data['googleApiFontFamily']);
    }

    public function getSecurityContext(): string
    {
        return WebsiteSettingsFonts::SECURITY_CONTEXT;
    }

    public function getLocale(Request $request): ?string
    {
        return $request->query->get('locale');
    }
}
