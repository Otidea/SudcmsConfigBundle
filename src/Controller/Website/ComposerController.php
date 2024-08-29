<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Website;

use FOS\RestBundle\Controller\Annotations\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class ComposerController extends AbstractController
{
    #[Route('/composer', name: 'otd_sudcmsconfig_website_composer_getdata', methods: ['GET'])]
    public function getData(): JsonResponse
    {
        $composerLock = \json_decode(\file_get_contents($this->getParameter('kernel.project_dir') . '/composer.json'), true);
        $packages = $composerLock['require'] ?? [];

        $result = [];
        foreach ($packages as $name => $version) {
            $packageName = $this->formatPackageName($name);
            $result[] = [
                'name' => $packageName,
                'package' => $name,
                'installedVersion' => $version,
            ];
        }

        return new JsonResponse($result);
    }

    private function formatPackageName(string $packageName): string
    {
        // Remplace les barres obliques par des espaces
        $formattedName = \str_replace('/', ' ', $packageName);

        // Capitalise chaque mot
        return \ucwords($formattedName);
    }
}
