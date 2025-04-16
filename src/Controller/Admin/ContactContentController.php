<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Entity\Contact;
use Otd\SudcmsConfigBundle\Entity\ContactTranslation;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksStyles;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Sulu\Bundle\ContactBundle\Admin\ContactAdmin;
use Sulu\Bundle\ContactBundle\Entity\ContactInterface;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("contact-content")
 *
 * @phpstan-type ContactContentData array{
 *     id: int|null,
 *     titleColor: int|null,
 *     breadcrumbColor: int|null,
 *     displayAssociatedAccount: bool,
 *     titleAssociatedAccount: string|null,
 *     description: string|null,
 *     blocks: array|null,
 * }
 */
class ContactContentController extends AbstractRestController implements ClassResourceInterface,
                                                                         SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function getAction(Request $request, int $id): Response
    {
        $locale = $this->getLocale($request);

        /** @var Contact|null $contact */
        $contact = $this->entityManager->getRepository(ContactInterface::class)->find($id);

        $contactContent = $contact?->getTranslation($locale);

        if (!$contactContent) {
            $contactContent = $contact?->createTranslation($locale);
        }

        if (!$contactContent) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($contactContent)));
    }

    public function putAction(Request $request, int $id): Response
    {
        $locale = $this->getLocale($request);

        /** @var Contact|null $contact */
        $contact = $this->entityManager->getRepository(ContactInterface::class)->find($id);

        $contactContent = $contact->getTranslation($locale);

        if (!$contactContent) {
            $contactContent = $contact->createTranslation($locale);
        }

        if (!$contactContent) {
            throw new NotFoundHttpException();
        }

        /** @var ContactContentData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $contactContent);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($contactContent)));
    }

    /**
     * @return ContactContentData
     */
    protected function getDataForEntity(ContactTranslation $entity): array
    {
        $blocks = $entity->getBlocks();

        foreach ($blocks as $key => $block) {
            $blocks[$key]['block_color'] = $block['block_color']['id'];
            $blocks[$key]['block_style_' . $block['type']] = $block['block_style_' . $block['type']]['id'];
        }

        return [
            'id' => $entity->getContact()->getId(),
            'title_color' => $entity->getTitleColor()?->getId(),
            'breadcrumb_color' => $entity->getBreadcrumbColor()?->getId(),
            'display_associated_account' => $entity->getDisplayAssociatedAccount(),
            'title_associated_account' => $entity->getTitleAssociatedAccount(),
            'description' => $entity->getDescription(),
            'blocks' => $blocks,
        ];
    }

    /**
     * @param ContactContentData $data
     */
    protected function mapDataToEntity(array $data, ContactTranslation $entity): void
    {
        $entity->setTitleColor(
            $data['title_color'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['title_color']
            ) : null
        );
        $entity->setBreadcrumbColor(
            $data['breadcrumb_color'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['breadcrumb_color']
            ) : null
        );
        $entity->setDisplayAssociatedAccount($data['display_associated_account']);
        $entity->setTitleAssociatedAccount($data['title_associated_account'] ?? null);
        $entity->setDescription($data['description']);

        $blocks = $data['blocks'];

        // Récupérer tous les block_color_id en une seule requête
        $blockColorIds = array_column($data['blocks'], 'block_color');
        $blockColors = $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)
            ->findBy(['id' => $blockColorIds]);

        // Récupérer tous les block_style_id en une seule requête
        $blockStyleIds = [];
        foreach ($data['blocks'] as $block) {
            $blockStyleIds[] = is_array(
                $block['block_style_' . $block['type']]
            ) ? $block['block_style_' . $block['type']]['id'] : $block['block_style_' . $block['type']];
        }
        $blockStyles = $this->entityManager->getRepository(WebsiteSettingsBlocksStyles::class)
            ->findBy(['id' => $blockStyleIds]);

        // Créer des tableaux indexés par l'ID pour une association rapide
        $blockColorsById = [];
        foreach ($blockColors as $blockColor) {
            $blockColorsById[$blockColor->getId()] = $blockColor;
        }

        $blockStylesById = [];
        foreach ($blockStyles as $blockStyle) {
            $blockStylesById[$blockStyle->getId()] = $blockStyle;
        }

        // Remplir les blocs avec les données des couleurs et styles
        foreach ($data['blocks'] as $key => $block) {
            // Associer la couleur du bloc
            $blockColor = is_array(
                $block['block_color']
            ) ? $blockColorsById[$block['block_color']['id']] : $blockColorsById[$block['block_color']] ?? null;
            if ($blockColor) {
                $blocks[$key]['block_color'] = [
                    'id' => $blockColor->getId(),
                    'titleColor' => [
                        'name' => $blockColor->getTitleColor()->getName(),
                        'hexadecimalColor' => $blockColor->getTitleColor()->getHexadecimalColor(),
                    ],
                    'subtitleColor' => [
                        'name' => $blockColor->getSubtitleColor()->getName(),
                        'hexadecimalColor' => $blockColor->getSubtitleColor()->getHexadecimalColor(),
                    ],
                    'paragraphColor' => [
                        'name' => $blockColor->getParagraphColor()->getName(),
                        'hexadecimalColor' => $blockColor->getParagraphColor()->getHexadecimalColor(),
                    ],
                    'backgroundParagraphColor' => [
                        'name' => $blockColor->getBackgroundParagraphColor()->getName(),
                        'hexadecimalColor' => $blockColor->getBackgroundParagraphColor()->getHexadecimalColor(),
                    ],
                    'hrColor' => [
                        'name' => $blockColor->getHrColor()->getName(),
                        'hexadecimalColor' => $blockColor->getHrColor()->getHexadecimalColor(),
                    ],
                    'backgroundColor' => [
                        'name' => $blockColor->getBackgroundColor()->getName(),
                        'hexadecimalColor' => $blockColor->getBackgroundColor()->getHexadecimalColor(),
                    ],
                    'listColor' => [
                        'name' => $blockColor->getListColor()->getName(),
                        'hexadecimalColor' => $blockColor->getListColor()->getHexadecimalColor(),
                    ],
                    'linkColor' => [
                        'name' => $blockColor->getLinkColor()->getName(),
                        'hexadecimalColor' => $blockColor->getLinkColor()->getHexadecimalColor(),
                    ],
                ];
            }

            // Associer le style du bloc
            $blockStyle = is_array(
                $block['block_style_' . $block['type']]
            ) ? $blockStylesById[$block['block_style_' . $block['type']]['id']] : $blockStylesById[$block['block_style_' . $block['type']]] ?? null;
            if ($blockStyle) {
                $blocks[$key]['block_style_' . $block['type']] = [
                    'id' => $blockStyle->getId(),
                    'blockType' => $blockStyle->getBlockType(),
                    'twigFile' => $blockStyle->getTwigFile(),
                    'animation' => $blockStyle->getAnimation()
                ];
            }

            // Récupérer les ID des images
            if (isset($block['image']['ids'])) {
                $blocks[$key]['image'] = [];
                foreach ($block['image'] as $image) {
                    if ($image) {
                        $blocks[$key]['image'] = $image;
                    }
                }

                if (!isset($block['show_images_name'])) {
                    $blocks[$key]['show_images_name'] = false;
                }
            } elseif (isset($block['image'])) {
                $blocks[$key]['image'] = $block['image'];
            }

            // Récupérer les ID des images des Chiffres clés
            if (isset($block['key_figures'])) {
                $blocks[$key]['key_figures'] = $block['key_figures'];
                foreach ($block['key_figures'] as $keyFig => $key_figure) {
                    if (isset($key_figure['image']['id'])) {
                        $blocks[$key]['key_figures'][$keyFig]['image'] = [];
                        foreach ($key_figure['image'] as $image) {
                            if ($image) {
                                $blocks[$key]['key_figures'][$keyFig]['image'] = $image;
                            }
                        }
                    } elseif (isset($key_figure['image'])) {
                        $blocks[$key]['key_figures'][$keyFig]['image'] = $key_figure['image'];
                    }
                }
            }

            $blocks[$key]['type'] = $block['type'];
        }

        $entity->setBlocks($blocks);
    }

    public function getSecurityContext(): string
    {
        return ContactAdmin::CONTACT_SECURITY_CONTEXT;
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
}
