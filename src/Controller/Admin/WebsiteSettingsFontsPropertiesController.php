<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFonts;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFontsProperties;
use Otd\SudcmsConfigBundle\Service\StringUtils;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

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
        private readonly ParameterBagInterface $params,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
        private readonly StringUtils $stringUtils,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function cgetAction(Request $request, int $fontId = 0): Response
    {
        $filters = $fontId && 0 !== $fontId ? ['font' => $fontId] : [];

        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsFontsProperties::RESOURCE_KEY,
            $filters,
            ['locale' => $this->getLocale($request)],
        );

        return $this->handleView($this->view($listRepresentation));
    }

    public function getAction(int $id, int $fontId = 0): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($id);

        if (!$entity) {
            $entity = new WebsiteSettingsFontsProperties();
        }

        if (!$entity instanceof WebsiteSettingsFontsProperties) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request, int $fontId, int $id): Response
    {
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

    public function postAction(Request $request, int $fontId): Response
    {
        $entity = new WebsiteSettingsFontsProperties();
        /** @var WebsiteSettingsFontsPropertiesData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $entity->setFont($this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($fontId));
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        //        $this->saveDataToJson();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function deleteAction(int $fontId, int $id): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($id);

        if (!$entity) {
            throw new NotFoundHttpException();
        }

        $this->entityManager->remove($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view(null, 204));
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
        return $request->query->get('locale');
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
}
