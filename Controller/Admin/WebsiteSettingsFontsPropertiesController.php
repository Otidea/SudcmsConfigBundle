<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin\WebsiteSettings;

use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsFonts;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsFontsProperties;
use Doctrine\ORM\EntityManagerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @phpstan-type WebsiteSettingsFontsPropertiesData array{
 *     id: int|null,
 *     cssClass: string,
 *     fontFamily: string,
 *     fontStyle: string,
 *     fontWeight: int,
 * }
 */
class WebsiteSettingsFontsPropertiesController extends AbstractController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DoctrineListRepresentationFactory $doctrineListRepresentationFactory,
        private readonly ParameterBagInterface $params,
    ) {
    }

    #[Route(path: '/admin/api/website-settings/fonts/{fontId}/properties', name: 'app.get_website_settings_fonts_properties_list', methods: ['GET'])]
    public function getList(Request $request, int $fontId = 0): Response
    {
        $filters = $fontId && 0 !== $fontId ? ['font' => $fontId] : [];

        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsFontsProperties::RESOURCE_KEY,
            $filters,
            ['locale' => $this->getLocale($request)],
        );

        return $this->json($listRepresentation->toArray());
    }

    #[Route(path: '/admin/api/website-settings/fonts/{fontId}/properties/{id}', name: 'app.get_website_settings_fonts_properties', methods: ['GET'])]
    public function get(int $id, int $fontId = 0): Response
    {
        $websiteSettingsFonts = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($id);

        if (!$websiteSettingsFonts) {
            $websiteSettingsFonts = new WebsiteSettingsFontsProperties();
        }

        if (!$websiteSettingsFonts instanceof WebsiteSettingsFontsProperties) {
            throw new NotFoundHttpException();
        }

        return $this->json($this->getDataForEntity($websiteSettingsFonts));
    }

    #[Route(path: '/admin/api/website-settings/fonts/{fontId}/properties/{id}', name: 'app.put_website_settings_fonts_properties', methods: ['PUT'])]
    public function put(Request $request, int $fontId, int $id): Response
    {
        $websiteSettingsFonts = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($id);

        if (!$websiteSettingsFonts) {
            $websiteSettingsFonts = new WebsiteSettingsFontsProperties();
            $this->entityManager->persist($websiteSettingsFonts);
        }

        if (!$websiteSettingsFonts instanceof WebsiteSettingsFontsProperties) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsFontsPropertiesData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettingsFonts);
        $this->entityManager->flush();

        //        $this->saveDataToJson();

        return $this->json($this->getDataForEntity($websiteSettingsFonts));
    }

    #[Route(path: '/admin/api/website-settings/fonts/{fontId}/properties', name: 'app.post_website_settings_fonts_properties', methods: ['POST'])]
    public function post(Request $request, int $fontId): Response
    {
        $websiteSettingsFonts = new WebsiteSettingsFontsProperties();
        /** @var WebsiteSettingsFontsPropertiesData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettingsFonts);
        $websiteSettingsFonts->setFont($this->entityManager->getRepository(WebsiteSettingsFonts::class)->find($fontId));
        $this->entityManager->persist($websiteSettingsFonts);
        $this->entityManager->flush();

        //        $this->saveDataToJson();

        return $this->json($this->getDataForEntity($websiteSettingsFonts), 201);
    }

    #[Route(path: '/admin/api/website-settings/fonts/{fontId}/properties/{id}', name: 'app.delete_website_settings_fonts_properties', methods: ['DELETE'])]
    public function delete(int $fontId, int $id): Response
    {
        $websiteSettingsFonts = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find($id);

        if (!$websiteSettingsFonts) {
            throw new NotFoundHttpException();
        }

        $this->entityManager->remove($websiteSettingsFonts);
        $this->entityManager->flush();

        return new Response(null, 204);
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
        $entity->setCssClass($this->to_lowercase_no_accents($data['cssClass']));
        $entity->setFontFamily($data['fontFamily']);
        $entity->setFontStyle($data['fontStyle']);
        $entity->setFontWeight($data['fontWeight']);
    }

    public function getSecurityContext(): string
    {
        return WebsiteSettingsFontsProperties::SECURITY_CONTEXT;
    }

    public function getLocale(Request $request): ?string
    {
        return $request->query->get('locale');
    }

    private function remove_accents($str): string
    {
        $unwanted_array = [
            'À' => 'A',
            'Á' => 'A',
            'Â' => 'A',
            'Ã' => 'A',
            'Ä' => 'A',
            'Å' => 'A',
            'Æ' => 'AE',
            'Ç' => 'C',
            'È' => 'E',
            'É' => 'E',
            'Ê' => 'E',
            'Ë' => 'E',
            'Ì' => 'I',
            'Í' => 'I',
            'Î' => 'I',
            'Ï' => 'I',
            'Ð' => 'D',
            'Ñ' => 'N',
            'Ò' => 'O',
            'Ó' => 'O',
            'Ô' => 'O',
            'Õ' => 'O',
            'Ö' => 'O',
            'Ø' => 'O',
            'Ù' => 'U',
            'Ú' => 'U',
            'Û' => 'U',
            'Ü' => 'U',
            'Ý' => 'Y',
            'Þ' => 'Th',
            'ß' => 'ss',
            'à' => 'a',
            'á' => 'a',
            'â' => 'a',
            'ã' => 'a',
            'ä' => 'a',
            'å' => 'a',
            'æ' => 'ae',
            'ç' => 'c',
            'è' => 'e',
            'é' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'ì' => 'i',
            'í' => 'i',
            'î' => 'i',
            'ï' => 'i',
            'ð' => 'd',
            'ñ' => 'n',
            'ò' => 'o',
            'ó' => 'o',
            'ô' => 'o',
            'õ' => 'o',
            'ö' => 'o',
            'ø' => 'o',
            'ù' => 'u',
            'ú' => 'u',
            'û' => 'u',
            'ü' => 'u',
            'ý' => 'y',
            'þ' => 'th',
            'ÿ' => 'y',
        ];

        return \strtr($str, $unwanted_array);
    }

    private function to_lowercase_no_accents($str): string
    {
        // Convertir en minuscules
        $str = \mb_strtolower($str, 'UTF-8');
        // Enlever les accents
        $str = $this->remove_accents($str);
        // Remplacer les espaces par des underscores
        $str = \str_replace(' ', '_', $str);
        // Enlever les caractères non-alphabétiques (à l'exception des underscores)
        $str = \preg_replace('/[^a-z0-9_-]/', '', $str);

        // Trim les underscores en début et en fin
        return \trim($str, '_');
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
