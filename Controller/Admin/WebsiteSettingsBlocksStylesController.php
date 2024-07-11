<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin\WebsiteSettings;

use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsBlocksStyles;
use Doctrine\ORM\EntityManagerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Sulu\Bundle\MediaBundle\Entity\MediaInterface;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Bundle\PageBundle\Document\PageDocument;
use Sulu\Bundle\ReferenceBundle\Domain\Model\Reference;
use Sulu\Component\DocumentManager\DocumentManager;
use Sulu\Component\DocumentManager\Exception\DocumentManagerException;
use Sulu\Component\Rest\Exception\ReferencingResourcesFoundException;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

/**
 * @phpstan-type WebsiteSettingsBlocksStylesData array{
 *     id: int|null,
 *     image: array{id: int}|null,
 *     twigFile: string,
 *     animation: string,
 * }
 */
class WebsiteSettingsBlocksStylesController extends AbstractController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DoctrineListRepresentationFactory $doctrineListRepresentationFactory,
        private readonly MediaManagerInterface $mediaManager,
        private readonly DocumentManager $documentManager,
    ) {
    }

    #[Route(path: '/admin/api/website-settings/blocks-styles', name: 'app.get_website_settings_blocks_styles_list', methods: ['GET'])]
    public function getList(Request $request): Response
    {
        $isActive = $request->get('isActive');

        $filters = 'true' === $isActive ? ['isActive' => true] : [];

        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsBlocksStyles::RESOURCE_KEY,
            $filters,
            ['locale' => $this->getLocale($request)],
        );

        return $this->json($listRepresentation->toArray());
    }

    #[Route(path: '/admin/api/website-settings/blocks-styles/{id}', name: 'app.get_website_settings_blocks_styles', methods: ['GET'])]
    public function get(int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksStyles::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsBlocksStyles();
        }

        if (!$entity instanceof WebsiteSettingsBlocksStyles) {
            throw new NotFoundHttpException();
        }

        return $this->json($this->getDataForEntity($entity));
    }

    #[Route(path: '/admin/api/website-settings/blocks-styles/{id}', name: 'app.put_website_settings_blocks_styles', methods: ['PUT'])]
    public function put(Request $request, int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksStyles::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsBlocksStyles();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsBlocksStyles) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsBlocksStylesData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($entity));
    }

    #[Route(path: '/admin/api/website-settings/blocks-styles', name: 'app.post_website_settings_blocks_styles', methods: ['POST'])]
    public function post(Request $request): Response
    {
        $entity = new WebsiteSettingsBlocksStyles();
        /** @var WebsiteSettingsBlocksStylesData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->json($this->getDataForEntity($entity), 201);
    }

    /**
     * @throws ReferencingResourcesFoundException
     * @throws DocumentManagerException
     */
    #[Route(path: '/admin/api/website-settings/blocks-styles/{id}', name: 'app.delete_website_settings_blocks_styles', methods: ['DELETE'])]
    public function delete(Request $request, int $id): JsonResponse
    {
        $locale = $this->getLocale($request);

        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksStyles::class)->find($id);

        $references = $this->entityManager->createQueryBuilder()->select('reference')
            ->from('Sulu\Bundle\ReferenceBundle\Domain\Model\Reference', 'reference')
            ->where('reference.resourceKey = :resourceKey')
            ->andWhere('reference.resourceId = :id')
            ->setParameter('resourceKey', 'website_settings_blocks_styles')
            ->setParameter('id', $id)
            ->getQuery()
            ->getResult();

        if (\count($references) > 0) {
            $this->throwReferentialIntegrityException($references, $id, $locale);
        }

        return new JsonResponse();

        //        if (!$entity) {
        //            throw new NotFoundHttpException();
        //        }
        //
        //        $this->entityManager->remove($entity);
        //        $this->entityManager->flush();



        return new Response(null, 204);
    }

    public function getDataForEntity(
        WebsiteSettingsBlocksStyles $entity,
    ): array {
        $image = $entity->getImage();

        return [
            'id' => $entity->getId(),
            'image' => $image instanceof MediaInterface
                ? ['id' => $image->getId()]
                : null,
            'twigFile' => $entity->getTwigFile(),
            'animation' => $entity->getAnimation(),
            'isActive' => $entity->isActive(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsBlocksStyles $entity): void
    {
        $imageId = $data['image']['id'] ?? null;

        $entity->setImage($imageId ? $this->mediaManager->getEntityById($imageId) : null);
        $entity->setTwigFile($data['twigFile']);
        $entity->setAnimation($data['animation']);
        $entity->setActive($data['isActive']);
    }

    public function getSecurityContext(): string
    {
        return WebsiteSettingsBlocksStyles::SECURITY_CONTEXT;
    }

    public function getLocale(Request $request): ?string
    {
        if ($request->query->has('locale')) {
            return $request->query->get('locale');
        }

        if ($request->getLocale()) {
            return $request->getLocale();
        }

        return null;
    }

    /**
     * Return a response for the case where there is an referential integrity violation.
     *
     * It will return a 409 (Conflict) response with an array of structures which reference
     * the node and an array of "other" nodes (i.e. non-structures) which reference the node.
     *
     * @param Reference[] $references
     *
     * @throws ReferencingResourcesFoundException|DocumentManagerException
     */
    private function throwReferentialIntegrityException(array $references, int $id, string $locale): void
    {
        $items = [];

        foreach ($references as $reference) {
            if ('pages' === $reference->getReferenceResourceKey()) {
                $content = $this->documentManager->find(
                    $reference->getReferenceResourceId(),
                    $locale,
                );

                $items[] = [
                    'id' => $content->getUuid(),
                    'resourceKey' => PageDocument::RESOURCE_KEY,
                    'title' => $content->getTitle(),
                ];
            }
        }

        throw new ReferencingResourcesFoundException(
            [
                'id' => $id,
                'resourceKey' => WebsiteSettingsBlocksStyles::RESOURCE_KEY,
            ],
            $items,
            \count($items),
        );
    }
}
