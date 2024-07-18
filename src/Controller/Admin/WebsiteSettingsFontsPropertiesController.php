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
use Otd\SudcmsConfigBundle\Service\StringUtils;
use Sulu\Bundle\PageBundle\Document\PageDocument;
use Sulu\Component\DocumentManager\DocumentManager;
use Sulu\Component\DocumentManager\Exception\DocumentManagerException;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Rest\Exception\ReferencingResourcesFoundException;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @RouteResource("website-settings-fonts-properties")
 *
 * @phpstan-type WebsiteSettingsFontsPropertiesData array{
 *     id: int|null,
 *     cssClass: string,
 *     fontFamily: string,
 *     fontStyle: string,
 *     fontWeight: int,
 * }
 */
class WebsiteSettingsFontsPropertiesController extends AbstractRestController implements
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
        private readonly StringUtils $stringUtils,
        private readonly TranslatorInterface $translator,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function cgetAction(Request $request): Response
    {
        $fontId = (int) $request->query->get('fontId');

        $filters = $fontId && 0 !== $fontId ? ['font' => $fontId] : [];

        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsFontsProperties::RESOURCE_KEY,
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

        $entity = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsFontsProperties();
        }

        if (!$entity instanceof WebsiteSettingsFontsProperties) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request, int $id): Response
    {
        if (!$id) {
            throw new NotFoundHttpException();
        }

        $entity = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsFontsProperties();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsFontsProperties) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsFontsPropertiesData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        //        $this->saveDataToJson();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        if (!$request->query->has('fontId')) {
            throw new NotFoundHttpException();
        }

        $entity = new WebsiteSettingsFontsProperties();
        /** @var WebsiteSettingsFontsPropertiesData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $entity->setFont($this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($request->query->get('fontId')));
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        //        $this->saveDataToJson();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function deleteAction(Request $request, int $id): Response
    {
        $locale = $this->getLocale($request);

        $entity = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($id);

        if (!$entity) {
            throw new NotFoundHttpException();
        }

        $blocks = $this->entityManager->getRepository(WebsiteSettingsBlocks::class)->findRelatedByFont($id);
        $references = $this->getReferences($id, $blocks);

        if (\count($references) > 0) {
            $force = $request->query->get('force', false);
            if ($force) {
                foreach ($blocks as $block) {
                    $block->setTitleFont(null);
                    $block->setSubTitleFont(null);
                    $block->setParagraphFont(null);
                    $this->entityManager->persist($block);
                }

                $this->entityManager->remove($entity);
                $this->entityManager->flush();
            } else {
                $this->throwReferentialIntegrityException($references, $id, $locale);
            }
        } else {
            $this->entityManager->remove($entity);
            $this->entityManager->flush();
        }

        return $this->handleView($this->view(null, 204));
    }

    public function getReferences(int $id, array $blocks = []): array
    {
        $references = $this->entityManager->createQueryBuilder()->select('reference')
            ->from('Sulu\Bundle\ReferenceBundle\Domain\Model\Reference', 'reference')
            ->where('reference.resourceKey = :resourceKey')
            ->andWhere('reference.resourceId = :id')
            ->andWhere('reference.referenceContext = :admin')
            ->setParameter('resourceKey', WebsiteSettingsFontsProperties::RESOURCE_KEY)
            ->setParameter('id', $id)
            ->setParameter('admin', 'admin')
            ->getQuery()
            ->getResult();

        return \array_merge($references, $blocks);
    }

    public function getDataForEntity(
        WebsiteSettingsFontsProperties $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'cssClass' => $entity->getCssClass(),
            'fontFamily' => $entity->getFontFamily(),
            'fontStyle' => $entity->getFontStyle(),
            'fontWeight' => $entity->getFontWeight(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsFontsProperties $entity): void
    {
        $entity->setCssClass($this->stringUtils->toLowercaseNoAccents($data['cssClass']));
        $entity->setFontFamily($data['fontFamily']);
        $entity->setFontStyle($data['fontStyle']);
        $entity->setFontWeight($data['fontWeight']);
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

    // Sauvegarde de toutes les données de la table dans un fichier JSON
    private function saveDataToJson(): void
    {
        $websiteSettingsColors = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->findAll();
        $data = [];
        foreach ($websiteSettingsColors as $websiteSettingsColor) {
            $data[] = [
                'name' => $websiteSettingsColor->getName(),
                'hex' => $websiteSettingsColor->getHexadecimalColor(),
            ];
        }

        $filesystem = new Filesystem();
        $filesystem->dumpFile(
            $this->params->get('kernel.project_dir') . '/assets/website/settings/website_settings_colors.json',
            \json_encode($data, \JSON_PRETTY_PRINT),
        );

        $output = \shell_exec('cd ' . $this->params->get('kernel.project_dir') . ' && npm run build 2>&1');
        $filesystem->dumpFile(
            $this->params->get('kernel.project_dir') . '/logs.txt',
            $output,
        );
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
