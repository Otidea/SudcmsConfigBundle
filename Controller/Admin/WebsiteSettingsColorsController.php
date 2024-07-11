<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Admin\WebsiteSettings;

use Otd\SudcmsConfigBundle\Common\DoctrineListRepresentationFactory;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsGeneral;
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
 * @phpstan-type WebsiteSettingsColorsData array{
 *     id: int|null,
 *     name: string,
 *     color: string,
 * }
 */
class WebsiteSettingsColorsController extends AbstractController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DoctrineListRepresentationFactory $doctrineListRepresentationFactory,
        private readonly ParameterBagInterface $params,
    ) {
    }

    #[Route(path: '/admin/api/website-settings/colors', name: 'app.get_website_settings_colors_list', methods: ['GET'])]
    public function getList(Request $request): Response
    {
        $listRepresentation = $this->doctrineListRepresentationFactory->createDoctrineListRepresentation(
            WebsiteSettingsColors::RESOURCE_KEY,
            [],
            ['locale' => $this->getLocale($request)],
        );

        return $this->json($listRepresentation->toArray());
    }

    #[Route(path: '/admin/api/website-settings/colors/{id}', name: 'app.get_website_settings_colors', methods: ['GET'])]
    public function get(int $id): Response
    {
        $websiteSettingsColors = $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($id);

        if (!$websiteSettingsColors) {
            $websiteSettingsColors = new WebsiteSettingsColors();
        }

        if (!$websiteSettingsColors instanceof WebsiteSettingsColors) {
            throw new NotFoundHttpException();
        }

        return $this->json($this->getDataForEntity($websiteSettingsColors));
    }

    #[Route(path: '/admin/api/website-settings/colors/{id}', name: 'app.put_website_settings_colors', methods: ['PUT'])]
    public function put(Request $request, int $id): Response
    {
        $websiteSettingsColors = $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($id);

        if (!$websiteSettingsColors) {
            $websiteSettingsColors = new WebsiteSettingsColors();
            $this->entityManager->persist($websiteSettingsColors);
        }

        if (!$websiteSettingsColors instanceof WebsiteSettingsColors) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsColorsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettingsColors);
        $this->entityManager->flush();

        $this->saveDataToJson();

        return $this->json($this->getDataForEntity($websiteSettingsColors));
    }

    #[Route(path: '/admin/api/website-settings/colors', name: 'app.post_website_settings_colors', methods: ['POST'])]
    public function post(Request $request): Response
    {
        $websiteSettingsColors = new WebsiteSettingsColors();
        /** @var WebsiteSettingsColorsData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $websiteSettingsColors);
        $this->entityManager->persist($websiteSettingsColors);
        $this->entityManager->flush();

        $this->saveDataToJson();

        return $this->json($this->getDataForEntity($websiteSettingsColors), 201);
    }

    #[Route(path: '/admin/api/website-settings/colors/{id}', name: 'app.delete_website_settings_colors', methods: ['DELETE'])]
    public function delete(int $id): Response
    {
        $websiteSettingsColors = $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($id);

        if (!$websiteSettingsColors) {
            throw new NotFoundHttpException();
        }

        $this->entityManager->remove($websiteSettingsColors);
        $this->entityManager->flush();

        return new Response(null, 204);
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
        $entity->setName($this->to_lowercase_no_accents($data['name']));
        $entity->setHexadecimalColor($data['hexadecimalColor'] ?? null);
    }

    public function getSecurityContext(): string
    {
        return WebsiteSettingsColors::SECURITY_CONTEXT;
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
}
