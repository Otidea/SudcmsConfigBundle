<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Website;

use FOS\RestBundle\Controller\Annotations\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class ComposerController extends AbstractController
{

    #[Route('/composer', name: 'otd_sudcmsconfig_website_composer_getdata', methods: ['GET'])]
    public function getData(): JsonResponse
    {
        // Lire le fichier composer.json
        $composerJsonPath = $this->getParameter('kernel.project_dir') . '/composer.json';
        $composerJson = \json_decode(\file_get_contents($composerJsonPath), true);
        $requiredPackages = \array_keys($composerJson['require'] ?? []);

        // Lire le fichier composer.lock
        $composerLockPath = $this->getParameter('kernel.project_dir') . '/composer.lock';
        $composerLock = \json_decode(\file_get_contents($composerLockPath), true);
        $packages = $composerLock['packages'] ?? [];

        $result = [];
        foreach ($packages as $package) {
            // Filtrer les packages en ne prenant que ceux présents dans 'require' du composer.json
            if (\in_array($package['name'], $requiredPackages, true)) {
                $packageName = $this->formatPackageName($package['name']);
                $result[] = [
                    'name' => $packageName,
                    'package' => $package['name'],
                    'installedVersion' => $package['version'],
                ];
            }
        }

        return new JsonResponse($result, 200, [
            'Access-Control-Allow-Origin' => '*', // Autorise toutes les origines
            'Access-Control-Allow-Methods' => 'GET', // Méthodes autorisées
            'Access-Control-Allow-Headers' => 'Content-Type', // En-têtes autorisés
        ]);
    }

    private function formatPackageName(string $packageName): string
    {
        // Remplace les barres obliques par des espaces
        $formattedName = \str_replace('/', ' ', $packageName);

        // Capitalise chaque mot
        return \ucwords($formattedName);
    }
}
