<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsButtonsStyles;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFontsProperties;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneral;
use Sulu\Bundle\MediaBundle\Entity\MediaInterface;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Component\Security\SecuredControllerInterface;
use Sulu\Component\Rest\AbstractRestController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-general")
 *
 * @phpstan-type WebsiteSettingsGeneralData array{
 *     id: int|null,
 *     serverNode: bool,
 *     breadcrumb: bool,
 *     backgroundColor: int,
 *     secondBackgroundColor: int,
 *     textColor: int,
 *     secondTextColor: int,
 *     linkColor: int,
 *     secondLinkColor: int,
 *     defaultTitleColor: int,
 *     defaultBreadcrumbColor: int,
 *     defaultButtonStyle: int,
 *     defaultPopupTitleColor: int,
 *     defaultPopupTextColor: int,
 *     defaultPopupBackgroundColor: int,
 *     defaultPopupBorderColor: int,
 *     defaultPopupSeparatorColor: int,
 *     defaultPopupIconColor: int,
 *     defaultPopupAcceptButtonStyle: int,
 *     defaultPopupCancelButtonStyle: int,
 *     h1Font: int,
 *     h2Font: int,
 *     h3Font: int,
 *     h4Font: int,
 *     h5Font: int,
 *     h6Font: int,
 *     paragraphFont: int,
 *     linkFont: int,
 *     listFont: int,
 *     spanFont: int,
 *     defaultImage: string,
 *     fancyBoxDuration: int,
 *     fancyBoxShowProgress: bool,
 *     fancyboxShowDots: bool,
 * }
 */
class WebsiteSettingsGeneralController extends AbstractRestController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MediaManagerInterface $mediaManager,
        private readonly ViewHandlerInterface $viewHandler,
        private readonly ?TokenStorageInterface $tokenStorage,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function getAction(): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneral::class)->findOneBY([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneral();
        }

        if (!$entity instanceof WebsiteSettingsGeneral) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsGeneral::class)->findOneBy([]);

        if (!$entity) {
            $entity = new WebsiteSettingsGeneral();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsGeneral) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsGeneralData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsGeneral();
        /** @var WebsiteSettingsGeneralData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function getDataForEntity(
        WebsiteSettingsGeneral $entity,
    ): array {
        $defaultImage = $entity->getDefaultImage();

        return [
            'id' => $entity->getId(),
            'serverNode' => $entity->getServerNode(),
            'breadcrumb' => $entity->getBreadcrumb(),
            'backgroundColor' => $entity->getBackgroundColor()?->getId(),
            'secondBackgroundColor' => $entity->getSecondBackgroundColor()?->getId(),
            'textColor' => $entity->getTextColor()?->getId(),
            'secondTextColor' => $entity->getSecondTextColor()?->getId(),
            'linkColor' => $entity->getLinkColor()?->getId(),
            'secondLinkColor' => $entity->getSecondLinkColor()?->getId(),
            'defaultTitleColor' => $entity->getDefaultTitleColor()?->getId(),
            'defaultBreadcrumbColor' => $entity->getDefaultBreadcrumbColor()?->getId(),
            'defaultButtonStyle' => $entity->getDefaultButtonStyle()?->getId(),
            'h1Font' => $entity->getH1Font()?->getId(),
            'h2Font' => $entity->getH2Font()?->getId(),
            'h3Font' => $entity->getH3Font()?->getId(),
            'h4Font' => $entity->getH4Font()?->getId(),
            'h5Font' => $entity->getH5Font()?->getId(),
            'h6Font' => $entity->getH6Font()?->getId(),
            'paragraphFont' => $entity->getParagraphFont()?->getId(),
            'linkFont' => $entity->getLinkFont()?->getId(),
            'listFont' => $entity->getListFont()?->getId(),
            'spanFont' => $entity->getSpanFont()?->getId(),
            'defaultImage' => $defaultImage instanceof MediaInterface
                ? ['id' => $defaultImage->getId()]
                : null,
            'fancyboxDuration' => $entity->getFancyboxDuration(),
            'fancyboxShowProgress' => $entity->getFancyboxShowProgress(),
            'fancyboxShowDots' => $entity->getFancyboxShowDots(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsGeneral $entity): void
    {
        $defaultImageId = $data['defaultImage']['id'] ?? null;

        $entity->setServerNode($data['serverNode'] ?? false);
        $entity->setBreadcrumb($data['breadcrumb'] ?? true);
        $entity->setBackgroundColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['backgroundColor'])
        );
        $entity->setSecondBackgroundColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['secondBackgroundColor'])
        );
        $entity->setTextColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['textColor'])
        );
        $entity->setLinkColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['linkColor'])
        );
        $entity->setSecondLinkColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['secondLinkColor'])
        );
        $entity->setSecondTextColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['secondTextColor'])
        );
        $entity->setDefaultTitleColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['defaultTitleColor'])
        );
        $entity->setDefaultBreadcrumbColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['defaultBreadcrumbColor'])
        );
        $entity->setDefaultButtonStyle(
            $this->entityManager->getRepository(WebsiteSettingsButtonsStyles::class)->find($data['defaultButtonStyle'])
        );
        $entity->setDefaultPopupTitleColor(
            $data['popupTitleColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['popupTitleColor']
            ) : null
        );
        $entity->setDefaultPopupTextColor(
            $data['popupTextColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['popupTextColor']
            ) : null
        );
        $entity->setDefaultPopupBackgroundColor(
            $data['popupBackgroundColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['popupBackgroundColor']
            ) : null
        );
        $entity->setDefaultPopupBorderColor(
            $data['popupBorderColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['popupBorderColor']
            ) : null
        );
        $entity->setDefaultPopupSeparatorColor(
            $data['popupSeparatorColor'] ? $this->entityManager->getRepository(websiteSettingsColors::class)->find(
                $data['popupSeparatorColor']
            ) : null
        );
        $entity->setDefaultPopupIconColor(
            $data['popupIconColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['popupIconColor']
            ) : null
        );
        $entity->setDefaultPopupAcceptButtonStyle(
            $data['popupAcceptButtonStyle'] ? $this->entityManager->getRepository(
                WebsiteSettingsButtonsStyles::class
            )->find(
                $data['popupAcceptButtonStyle']
            ) : null
        );
        $entity->setDefaultPopupCancelButtonStyle(
            $data['popupCancelButtonStyle'] ? $this->entityManager->getRepository(
                WebsiteSettingsButtonsStyles::class
            )->find(
                $data['popupCancelButtonStyle']
            ) : null
        );
        $entity->setH1Font(
            $data['h1Font'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['h1Font']
            ) : null
        );
        $entity->setH2Font(
            $data['h2Font'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['h2Font']
            ) : null
        );
        $entity->setH3Font(
            $data['h3Font'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['h3Font']
            ) : null
        );
        $entity->setH4Font(
            $data['h4Font'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['h4Font']
            ) : null
        );
        $entity->setH5Font(
            $data['h5Font'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['h5Font']
            ) : null
        );
        $entity->setH6Font(
            $data['h6Font'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['h6Font']
            ) : null
        );
        $entity->setParagraphFont(
            $data['paragraphFont'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['paragraphFont']
            ) : null
        );
        $entity->setLinkFont(
            $data['linkFont'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['linkFont']
            ) : null
        );
        $entity->setListFont(
            $data['listFont'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['listFont']
            ) : null
        );
        $entity->setSpanFont(
            $data['spanFont'] ? $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
                $data['spanFont']
            ) : null
        );
        $entity->setDefaultImage($defaultImageId ? $this->mediaManager->getEntityById($defaultImageId) : null);
        $entity->setFancyboxDuration($data['fancyboxDuration'] ?? 1);
        $entity->setFancyboxShowProgress($data['fancyboxShowProgress'] ?? false);
        $entity->setFancyboxShowDots($data['fancyboxShowDots'] ?? false);
    }

    public function getSecurityContext(): string
    {
        return WebsiteSettingsAdmin::SECURITY_CONTEXT;
    }

    public function getLocale(Request $request): ?string
    {
        return $request->query->get('locale');
    }
}
