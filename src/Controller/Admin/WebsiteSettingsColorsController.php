<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsButtonsStyles;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneral;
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
 * @RouteResource("website-settings-colors")
 *
 * @phpstan-type WebsiteSettingsColorsData array{
 *     id: int|null,
 *     name: string,
 *     color: string,
 * }
 */
class WebsiteSettingsColorsController extends AbstractRestController implements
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
        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsColors::RESOURCE_KEY,
            [],
            ['locale' => $this->getLocale($request)],
        );

        return $this->handleView($this->view($listRepresentation));
    }

    public function getAction(int $id): Response
    {
        $view = $this->responseGetById(
            $id,
            function ($id) {
                return $this->getDataForEntity(
                    $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($id)
                );
            },
        );

        return $this->handleView($view);
    }

    public function putAction(Request $request, int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsColors();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsColors) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsColorsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        $this->saveDataToJson();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsColors();
        /** @var WebsiteSettingsColorsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        $this->saveDataToJson();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function deleteAction(Request $request, int $id): Response
    {
        $locale = $this->getLocale($request);

        $entity = $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($id);

        if (!$entity) {
            throw new NotFoundHttpException();
        }

        $references = $this->entityManager->createQueryBuilder()->select('reference')
            ->from('Sulu\Bundle\ReferenceBundle\Domain\Model\Reference', 'reference')
            ->where('reference.resourceKey = :resourceKey')
            ->andWhere('reference.resourceId = :id')
            ->andWhere('reference.referenceContext = :admin')
            ->setParameter('resourceKey', WebsiteSettingsColors::RESOURCE_KEY)
            ->setParameter('id', $id)
            ->setParameter('admin', 'admin')
            ->getQuery()
            ->getResult();

        $references = \array_merge(
            $references,
            $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)->findAllRelatedBlocksByColor($id)
        );
        $references = \array_merge(
            $references,
            $this->entityManager->getRepository(WebsiteSettingsButtonsStyles::class)->findAllRelatedButtonsByColor($id)
        );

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

        return $this->handleView($this->view(null, 204));
    }

    public function getDataForEntity(
        WebsiteSettingsColors $entity,
    ): array {
        return [
            'id' => $entity->getId(),
            'name' => $entity->getName(),
            'hexadecimalColor' => $entity->getHexadecimalColor(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsColors $entity): void
    {
        $entity->setName($this->stringUtils->toLowercaseNoAccents($data['name']));
        $entity->setHexadecimalColor($data['hexadecimalColor'] ?? null);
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

    // Sauvegarde de toutes les données de la table dans un fichier JSON et compilation du projet si le serveur possède NODE
    private function saveDataToJson(): void
    {
        $websiteSettingsGeneral = $this->entityManager->getRepository(WebsiteSettingsGeneral::class)->findOneBy([]);

        $websiteSettingsColors = $this->entityManager->getRepository(WebsiteSettingsColors::class)->findAll();

        $data = [];
        foreach ($websiteSettingsColors as $websiteSettingsColor) {
            $data[] = [
                'name' => $websiteSettingsColor->getName(),
            ];
        }

        $filesystem = new Filesystem();
        $filesystem->dumpFile(
            $this->params->get('kernel.project_dir') . '/assets/website/settings/website_settings_colors.json',
            \json_encode($data, \JSON_PRETTY_PRINT),
        );

        if ($websiteSettingsGeneral && true === $websiteSettingsGeneral->getServerNode()) {
            $output = \shell_exec('cd ' . $this->params->get('kernel.project_dir') . ' && npm run build 2>&1');
            $filesystem->dumpFile(
                $this->params->get('kernel.project_dir') . '/build_logs.txt',
                $output,
            );
        }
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
            if (\method_exists(
                    $reference,
                    'getReferenceResourceKey'
                ) && 'pages' === $reference->getReferenceResourceKey()) {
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
            } else {
                $items[] = [
                    'id' => $reference->getId(),
                    'resourceKey' => WebsiteSettingsBlocksColors::RESOURCE_KEY,
                    'title' => $this->translator->trans(
                        'sudcms.website_settings.reference.website_settings_blocks_colors', [],
                        'admin'
                    ),
                ];
            }
        }

        throw new ReferencingResourcesFoundException(
            [
                'id' => $id,
                'resourceKey' => WebsiteSettingsColors::RESOURCE_KEY,
            ],
            $items,
            \count($items),
        );
    }
}
