<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksStyles;
use Sulu\Bundle\MediaBundle\Entity\MediaInterface;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Bundle\PageBundle\Document\PageDocument;
use Sulu\Bundle\ReferenceBundle\Domain\Model\Reference;
use Sulu\Component\DocumentManager\DocumentManager;
use Sulu\Component\DocumentManager\Exception\DocumentManagerException;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Rest\Exception\ReferencingResourcesFoundException;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @RouteResource("website-settings-blocks-styles")
 *
 * @phpstan-type WebsiteSettingsBlocksStylesData array{
 *     id: int|null,
 *     image: array{id: int}|null,
 *     twigFile: string,
 *     animation: string,
 * }
 */
class WebsiteSettingsBlocksStylesController extends AbstractRestController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DoctrineListRepresentationFactory $doctrineListRepresentationFactory,
        private readonly MediaManagerInterface $mediaManager,
        private readonly DocumentManager $documentManager,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
        private readonly TranslatorInterface $translator,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function cgetAction(Request $request): Response
    {
        $isActive = $request->get('isActive');
        $blockType = $request->get('blockType');

        $filters = 'true' === $isActive ? ['isActive' => true] : [];

        // Si on a un filtre sur le nom du fichier twig, on l'ajoute aux filtres
        !$blockType ?: $filters['blockType'] = $blockType;

        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsBlocksStyles::RESOURCE_KEY,
            $filters,
            ['locale' => $this->getLocale($request)],
        );

        return $this->handleView($this->view($listRepresentation));
    }

    public function getAction(int $id): Response
    {
        if (!$id) {
            throw new NotFoundHttpException();
        }

        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksStyles::class)->find($id);

        if (!$entity instanceof WebsiteSettingsBlocksStyles) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request, int $id): Response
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

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsBlocksStyles();
        /** @var WebsiteSettingsBlocksStylesData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    /**
     * @throws ReferencingResourcesFoundException
     * @throws DocumentManagerException
     */
    public function deleteAction(Request $request, int $id): JsonResponse
    {
        $locale = $this->getLocale($request);

        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksStyles::class)->find($id);

        if (!$entity) {
            throw new NotFoundHttpException();
        }

        $references = $this->entityManager->createQueryBuilder()->select('reference')
            ->from('Sulu\Bundle\ReferenceBundle\Domain\Model\Reference', 'reference')
            ->where('reference.resourceKey = :resourceKey')
            ->andWhere('reference.resourceId = :id')
            ->andWhere('reference.referenceContext = :admin')
            ->setParameter('resourceKey', 'website_settings_blocks_styles')
            ->setParameter('id', $id)
            ->setParameter('admin', 'admin')
            ->getQuery()
            ->getResult();

        if (\count($references) > 0) {
            $force = $request->query->get('force', false);
            if ($force) {
                $this->entityManager->remove($entity);
                $this->entityManager->flush();
            } else {
                $this->throwReferentialIntegrityException($references, $id, $locale);
            }
        } else {
            $this->entityManager->remove($entity);
            $this->entityManager->flush();
        }

        return new JsonResponse();
    }

    public function getDataForEntity(
        WebsiteSettingsBlocksStyles $entity,
    ): array {
        $image = $entity->getImage();

        return [
            'id' => $entity->getId(),
            'blockType' => $entity->getBlockType(),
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

        $entity->setBlockType($data['blockType']);
        $entity->setImage($imageId ? $this->mediaManager->getEntityById($imageId) : null);
        $entity->setTwigFile($data['twigFile']);
        $entity->setAnimation($data['animation']);
        $entity->setActive($data['isActive']);
    }

    public function getSecurityContext(): string
    {
        return WebsiteSettingsAdmin::SECURITY_CONTEXT;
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
                    'title' => $this->translator->trans(
                            'sudcms.website_settings.reference_page_title',
                            [],
                            'admin'
                        ) . ' ' . $content->getTitle() . ' / ' . $this->translator->trans(
                            'sudcms.website_settings.locale', [],
                            'admin'
                        ) . $this->translator->trans(
                            'sudcms.colon',
                            [],
                            'admin'
                        ) . ' ' . $reference->getReferenceLocale(),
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
