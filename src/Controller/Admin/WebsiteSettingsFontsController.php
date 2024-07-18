<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocks;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFonts;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFontsProperties;
use Sulu\Bundle\PageBundle\Document\PageDocument;
use Sulu\Component\DocumentManager\DocumentManager;
use Sulu\Component\DocumentManager\Exception\DocumentManagerException;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Rest\Exception\ReferencingResourcesFoundException;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @RouteResource("website-settings-fonts")
 *
 * @phpstan-type WebsiteSettingsFontsData array{
 *     id: int|null,
 *     googleApiFontFamily: string,
 * }
 */
class WebsiteSettingsFontsController extends AbstractRestController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DoctrineListRepresentationFactory $doctrineListRepresentationFactory,
        private readonly DocumentManager $documentManager,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
        private readonly WebsiteSettingsFontsPropertiesController $websiteSettingsFontsPropertiesController,
        private readonly TranslatorInterface $translator,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function cgetAction(Request $request): Response
    {
        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsFonts::RESOURCE_KEY,
            [],
            ['locale' => $this->getLocale($request)],
        );

        return $this->handleView($this->view($listRepresentation));
    }

    public function getAction(int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsFonts();
        }

        if (!$entity instanceof WebsiteSettingsFonts) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request, int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsFonts();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsFonts) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsFontsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsFonts();
        /** @var WebsiteSettingsFontsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function deleteAction(Request $request, int $id): Response
    {
        $locale = $this->getLocale($request);

        $entity = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($id);

        if (!$entity) {
            throw new NotFoundHttpException();
        }

        if (\count($entity->getProperties()) > 0) {
            foreach ($entity->getProperties() as $property) {
                // Check if the font is used in a block
                $blocks = $this->entityManager->getRepository(WebsiteSettingsBlocks::class)->findRelatedByFont($property->getId());

                // Get all references to the font
                $references = $this->websiteSettingsFontsPropertiesController->getReferences($property->getId(), $blocks);

                if (\count($references) > 0) {
                    $force = $request->query->get('force', false);
                    if ($force) {
                        $this->websiteSettingsFontsPropertiesController->deleteAction($request, $property->getId());
                        $this->entityManager->remove($entity);
                        $this->entityManager->flush();
                    } else {
                        $this->throwReferentialIntegrityException($references, $id, $locale);
                    }
                } else {
                    $this->entityManager->remove($entity);
                    $this->entityManager->flush();
                }
            }
        } else {
            $this->entityManager->remove($entity);
            $this->entityManager->flush();
        }

        return $this->handleView($this->view(null, 204));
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
     * @throws ReferencingResourcesFoundException|DocumentManagerException
     */
    private function throwReferentialIntegrityException(array $references, int $id, string $locale): void
    {
        $items = [];

        foreach ($references as $reference) {
            if (\method_exists($reference, 'getReferenceResourceKey') && 'pages' === $reference->getReferenceResourceKey()) {
                $content = $this->documentManager->find(
                    $reference->getReferenceResourceId(),
                    $locale,
                );

                $items[] = [
                    'id' => $content->getUuid(),
                    'resourceKey' => PageDocument::RESOURCE_KEY,
                    'title' => $this->translator->trans('sudcms.website_settings.reference_page_title', [], 'admin') . ' ' . $content->getTitle() . ' / ' . $this->translator->trans('sudcms.website_settings.locale', [], 'admin') . $this->translator->trans('sudcms.colon', [], 'admin') . ' ' . $reference->getReferenceLocale(),
                ];
            } else {
                $items[] = [
                    'id' => $reference->getId(),
                    'resourceKey' => WebsiteSettingsBlocks::RESOURCE_KEY,
                    'title' => $this->translator->trans('sudcms.website_settings.reference.website_settings_blocks', [], 'admin'),
                ];
            }
        }

        throw new ReferencingResourcesFoundException(
            [
                'id' => $id,
                'resourceKey' => WebsiteSettingsFontsProperties::RESOURCE_KEY,
            ],
            $items,
            \count($items),
        );
    }
}
