<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Twig;

use Doctrine\Common\Cache\Cache;
use Doctrine\ORM\EntityManagerInterface;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocks;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFonts;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFontsProperties;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneral;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralCard;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralForm;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralPagination;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralPopup;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralSearchSystem;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsMenu;
use Sulu\Bundle\ContactBundle\Entity\AccountInterface;
use Sulu\Bundle\ContactBundle\Entity\AccountRepository;
use Sulu\Bundle\MediaBundle\Twig\MediaTwigExtension;
use Sulu\Bundle\WebsiteBundle\Twig\Content\ContentTwigExtensionInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;
use Twig\TwigFunction;

class WebsiteSettingsExtension extends AbstractExtension implements GlobalsInterface
{
    public function __construct(
        private readonly Cache $cache,
        private readonly AccountRepository $accountRepository,
        private readonly ContentTwigExtensionInterface $contentTwigExtension,
        private readonly EntityManagerInterface $entityManager,
        private readonly MediaTwigExtension $mediaTwigExtension,
        private readonly RequestStack $requestStack,
    ) {
    }

    public function getGlobals(): array
    {
        return [
            'website_settings' => $this->websiteSettings(),
        ];
    }

    public function getFunctions()
    {
        return [
            new TwigFunction('file_exist', [$this, 'twigFileExist']),
            new TwigFunction('group_params', [$this, 'groupParams']),
            new TwigFunction('get_linked_page', [$this, 'getLinkedPage']),
            new TwigFunction('get_current_url', [$this, 'getCurrentUrl']),
            new TwigFunction('sudcms_resolve_account', [$this, 'resolveAccountFunction']),
        ];
    }

    /**
     * Function to get website settings.
     */
    public function websiteSettings(): array
    {
        $menu = $this->entityManager->getRepository(WebsiteSettingsMenu::class)->findOneBy([]);
        $blocks = $this->entityManager->getRepository(WebsiteSettingsBlocks::class)->findOneBy([]);
        $colors = $this->entityManager->getRepository(WebsiteSettingsColors::class)->findAll();
        $general = $this->entityManager->getRepository(WebsiteSettingsGeneral::class)->findOneBy([]);
        $generalCard = $this->entityManager->getRepository(WebsiteSettingsGeneralCard::class)->findOneBy([]);
        $generalForm = $this->entityManager->getRepository(WebsiteSettingsGeneralForm::class)->findOneBy([]);
        $generalPagination = $this->entityManager->getRepository(WebsiteSettingsGeneralPagination::class)->findOneBy([]
        );
        $generalPopup = $this->entityManager->getRepository(WebsiteSettingsGeneralPopup::class)->findOneBy([]);
        $generalSearchSystem = $this->entityManager->getRepository(
            WebsiteSettingsGeneralSearchSystem::class
        )->findOneBy([]);
        $googleFonts = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->findAll();
        $fonts = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->findAll();
        $defaultStyleColors = $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)->findOneBy([]);


        if ($general) {
            $general->setCard($generalCard);
            $general->setForm($generalForm);
            $general->setPagination($generalPagination);
            $general->setPopup($generalPopup);
            $general->setSearchSystem($generalSearchSystem);
        }

        return [
            'menu' => $menu ?? new WebsiteSettingsMenu(),
            'blocks' => [
                'shape' => $blocks->getShape() ?? 'square',
                'radius' => $blocks->getRadius() ?? '',
                'titleFont' => $blocks->getTitleFont(),
                'titleAlign' => $blocks->getTitleAlign() ?? 'text-left',
                'subTitleFont' => $blocks->getSubTitleFont(),
                'listStyleUlLevel1' => $blocks->getListStyleUlLevel1() ?? 'disc',
                'listStyleUlLevel2' => $blocks->getListStyleUlLevel2() ?? 'disc',
                'listStyleUlLevel3' => $blocks->getListStyleUlLevel3() ?? 'disc',
                'listStyleOlLevel1' => $blocks->getListStyleOlLevel1() ?? 'lower-latin',
                'listStyleOlLevel2' => $blocks->getListStyleOlLevel2() ?? 'lower-latin',
                'listStyleOlLevel3' => $blocks->getListStyleOlLevel3() ?? 'lower-latin',
                'paragraphFont' => $blocks->getParagraphFont(),
            ],
            'colors' => $colors,
            'defaultStyleColors' => $defaultStyleColors,
            'general' => $general,
            'googleFonts' => $googleFonts,
            'fonts' => $fonts,
            'isRounded' => 'rounded' === $blocks->getShape(),
        ];
    }

    /**
     * Function to check if a twig file exists.
     *
     * @param string $file
     */
    public function twigFileExist(string $file): bool
    {
        return \file_exists(__DIR__ . '/../../templates/blocks/' . $file . '.html.twig');
    }

    /**
     * Function to group params by parent/child.
     */
    public function groupParams(array $data): array
    {
        return $this->transformKeys($data);
    }

    /**
     * Function to transform keys.
     */
    private function transformKeys(array $data): array
    {
        $result = [];

        foreach ($data as $key => $value) {
            // Si la valeur est un tableau, on applique la transformation récursivement
            if (\is_array($value)) {
                $value = $this->transformKeys($value);
            }

            // Vérifier que la clé est une chaîne et qu'elle contient un slash
            if (\is_string($key) && \str_contains($key, '_')) {
                $this->setNestedValue($result, \explode('_', $key), $value);
            } else {
                // Si la clé est un entier ou n'a pas de slash, on l'assigne directement
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * Function to set nested value.
     *
     * @param mixed $value
     */
    private function setNestedValue(array &$array, array $keys, mixed $value): void
    {
        $key = \array_shift($keys);

        if (empty($keys)) {
            // On est au dernier niveau de clé, on peut assigner la valeur
            $array[$key] = $value;
        } else {
            // Si le sous-tableau n'existe pas, on le crée
            if (!isset($array[$key]) || !\is_array($array[$key])) {
                $array[$key] = [];
            }

            // Appel récursif pour créer les sous-niveaux
            $this->setNestedValue($array[$key], $keys, $value);
        }
    }

    /**
     * Function to get linked pages.
     */
    public function getLinkedPage(
        array $page,
        string $locale,
        ?array $view = null,
        ?int $keyBlock = null,
        ?int $index = null
    ): array {
        $page['title'] = null;
        $page['url'] = null;
        $page['image'] = null;

        $general = $this->entityManager->getRepository(WebsiteSettingsGeneral::class)->findOneBy([]);

        if ($page['type'] == "linked_page") {
            $page = $this->contentTwigExtension->load($page['linked_page'], [
                'title' => 'title',
                'url' => 'url',
                'image' => 'hero_section_image',
            ])['content'];
            $page['target'] = null;
            $page['rel'] = null;
        } elseif ($page['type'] == "external_link" && $keyBlock !== null && $view !== null && $index !== null) {
            $page = [
                'title' => ($view['blocks'][$keyBlock]['links'][$index]['external_link']['title'] ?? $page['external_link']),
                'url' => $page['external_link'],
                'image' => $general->getDefaultImage(),
                'target' => $view['blocks'][$keyBlock]['links'][$index]['external_link']['target'] ?? null,
                'rel' => $view['blocks'][$keyBlock]['links'][$index]['external_link']['rel'] ?? null,
            ];
        }

        if (array_key_exists('image', $page) && $page['image']) {
            $page['image'] = $this->mediaTwigExtension->resolveMediaFunction($page['image'], $locale);
        } else {
            $page['image'] = $general->getDefaultImage();
        }

        return $page;
    }

    /**
     * Function to get current url.
     */
    public function getCurrentUrl(): string
    {
        return $this->requestStack->getCurrentRequest()->getUri();
    }

    /**
     * @param int $id id to resolve
     *
     * @return AccountInterface|null
     */
    public function resolveAccountFunction(int $id): ?AccountInterface
    {
        if ($this->cache->contains($id)) {
            return $this->cache->fetch($id);
        }

        $account = $this->accountRepository->find($id);
        if (null === $account) {
            return null;
        }

        $this->cache->save($id, $account);

        return $account;
    }
}
