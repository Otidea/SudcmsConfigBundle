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
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsButtonsStyles;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Sulu\Bundle\PageBundle\Document\PageDocument;
use Sulu\Bundle\ReferenceBundle\Domain\Model\Reference;
use Sulu\Component\DocumentManager\DocumentManager;
use Sulu\Component\DocumentManager\Exception\DocumentManagerException;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Rest\Exception\ReferencingResourcesFoundException;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @RouteResource("website-settings-buttons-styles")
 *
 * @phpstan-type WebsiteSettingsButtonsStylesData array{
 *     id: int|null,
 *     textColor: int,
 *     hoverTextColor: int,
 *     borderColor: int,
 *     backgroundColor: int,
 *     hoverBackgroundColor: int,
 *     hoverBorderColor: int,
 *     borderRadius: int,
 * }
 */
class WebsiteSettingsButtonsStylesController extends AbstractRestController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DoctrineListRepresentationFactory $doctrineListRepresentationFactory,
        private readonly DocumentManager $documentManager,
        private readonly ParameterBagInterface $params,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
        private readonly TranslatorInterface $translator,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function cgetAction(Request $request): Response
    {
        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsButtonsStyles::RESOURCE_KEY,
            [],
            ['locale' => $this->getLocale($request)],
        );

        return $this->handleView($this->view($listRepresentation));
    }

    public function getAction(int $id): Response
    {
        if (!$id) {
            throw new NotFoundHttpException();
        }

        $entity = $this->entityManager->getRepository(WebsiteSettingsButtonsStyles::class)->find($id);

        if (!$entity instanceof WebsiteSettingsButtonsStyles) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request, int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsButtonsStyles::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsButtonsStyles();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsButtonsStyles) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsButtonsStylesData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsButtonsStyles();
        /** @var WebsiteSettingsButtonsStylesData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function deleteAction(Request $request, int $id): JsonResponse
    {
        $locale = $this->getLocale($request);

        $entity = $this->entityManager->getRepository(WebsiteSettingsButtonsStyles::class)->find($id);

        if (!$entity) {
            throw new NotFoundHttpException();
        }

        $references = $this->entityManager->createQueryBuilder()->select('reference')
            ->from('Sulu\Bundle\ReferenceBundle\Domain\Model\Reference', 'reference')
            ->where('reference.resourceKey = :resourceKey')
            ->andWhere('reference.resourceId = :id')
            ->andWhere('reference.referenceContext = :admin')
            ->setParameter('resourceKey', 'website_settings_blocks_colors')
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
        WebsiteSettingsButtonsStyles $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'textColor' => $entity->getTextColor()?->getId(),
            'hoverTextColor' => $entity->getHoverTextColor()?->getId(),
            'borderColor' => $entity->getBorderColor()?->getId(),
            'hoverBorderColor' => $entity->getHoverBorderColor()?->getId(),
            'backgroundColor' => $entity->getBackgroundColor()?->getId(),
            'hoverBackgroundColor' => $entity->getHoverBackgroundColor()?->getId(),
            'borderRadius' => $entity->getBorderRadius() ?? null,
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsButtonsStyles $entity): void
    {
        $entity->setTextColor(
            $data['textColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['textColor']
            ) : null,
        );
        $entity->setHoverTextColor(
            $data['hoverTextColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['hoverTextColor']
            ) : null,
        );
        $entity->setBorderColor(
            $data['borderColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['borderColor']
            ) : null,
        );
        $entity->setBackgroundColor(
            $data['backgroundColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['backgroundColor']
            ) : null,
        );
        $entity->setHoverBackgroundColor(
            $data['hoverBackgroundColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['hoverBackgroundColor']
            ) : null,
        );
        $entity->setHoverBorderColor(
            $data['hoverBorderColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['hoverBorderColor']
            ) : null,
        );
        $entity->setBorderRadius($data['borderRadius'] ?? null);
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
                            'admin',
                        ) . ' ' . $content->getTitle() . ' / ' . $this->translator->trans(
                            'sudcms.website_settings.locale',
                            [],
                            'admin',
                        ) . $this->translator->trans(
                            'sudcms.colon',
                            [],
                            'admin',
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
