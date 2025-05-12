<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettingsAdmin;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsMenu;
use Sulu\Bundle\MediaBundle\Entity\MediaInterface;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("website-settings-menu")
 *
 * @phpstan-type WebsiteSettingsMenuData array{
 *     id: int|null,
 *     animationMenu: string,
 *     typeMenu: string,
 *     activateClickParentPageMenu: bool,
 *     nbChildInMenu: int,
 *     navbarBackgroundColor: int,
 *     backgroundColor: int,
 *     secondBackgroundColor: int,
 *     thirdBackgroundColor: int,
 *     dividerColor: int,
 *     displayLogoDesktop: bool,
 *     displayLogoMobile: bool,
 *     displayName: bool,
 *     textColor: int,
 *     secondTextColor: int,
 *     thirdTextColor: int,
 *     textBackgroundHoverColor: int,
 *     secondTextBackgroundHoverColor: int,
 *     thirdTextBackgroundHoverColor: int,
 *     textHoverColor: int,
 *     secondTextHoverColor: int,
 *     thirdTextHoverColor: int,
 *     burgerOpenColor: int,
 *     burgerCloseColor: int,
 *     socialMediaColor: int,
 *     socialMediaHoverColor: int,
 *     socialMediaBackgroundColor: int,
 *     displaySocialMediaInNavbar: bool,
 *     image: array{id: int}|null,
 * }
 */
class WebsiteSettingsMenuController extends AbstractRestController implements
    ClassResourceInterface,
    SecuredControllerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MediaManagerInterface $mediaManager,
        private readonly ?TokenStorageInterface $tokenStorage,
        private readonly ViewHandlerInterface $viewHandler,
    ) {
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function getAction(): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsMenu::class)->findOneBY([]);

        if (!$entity) {
            $entity = new WebsiteSettingsMenu();
        }

        if (!$entity instanceof WebsiteSettingsMenu) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function putAction(Request $request): Response
    {
        $entity = $this->entityManager->getRepository(WebsiteSettingsMenu::class)->findOneBy([]);

        if (!$entity) {
            $entity = new WebsiteSettingsMenu();
            $this->entityManager->persist($entity);
        }

        if (!$entity instanceof WebsiteSettingsMenu) {
            throw new NotFoundHttpException();
        }

        /** @var WebsiteSettingsMenuData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity)));
    }

    public function postAction(Request $request): Response
    {
        $entity = new WebsiteSettingsMenu();
        /** @var WebsiteSettingsMenuData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $entity);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($entity), 201));
    }

    public function getDataForEntity(
        WebsiteSettingsMenu $entity,
    ): array {
        $image = $entity->getImage();

        return [
            'id' => $entity->getId(),
            'animationMenu' => $entity->getAnimationMenu(),
            'typeMenu' => $entity->getTypeMenu(),
            'activateClickParentPageMenu' => $entity->getActivateClickParentPageMenu(),
            'nbChildInMenu' => $entity->getNbChildInMenu(),
            'navbarBackgroundColor' => $entity->getNavbarBackgroundColor()?->getId(),
            'backgroundColor' => $entity->getBackgroundColor()?->getId(),
            'secondBackgroundColor' => $entity->getSecondBackgroundColor()?->getId(),
            'thirdBackgroundColor' => $entity->getThirdBackgroundColor()?->getId(),
            'dividerColor' => $entity->getDividerColor()?->getId(),
            'displayLogoDesktop' => $entity->getDisplayLogoDesktop(),
            'displayLogoMobile' => $entity->getDisplayLogoMobile(),
            'displayName' => $entity->getDisplayName(),
            'textColor' => $entity->getTextColor()?->getId(),
            'secondTextColor' => $entity->getSecondTextColor()?->getId(),
            'thirdTextColor' => $entity->getThirdTextColor()?->getId(),
            'textBackgroundHoverColor' => $entity->getTextBackgroundHoverColor()?->getId(),
            'secondTextBackgroundHoverColor' => $entity->getSecondTextBackgroundHoverColor()?->getId(),
            'thirdTextBackgroundHoverColor' => $entity->getThirdTextBackgroundHoverColor()?->getId(),
            'textHoverColor' => $entity->getTextHoverColor()?->getId(),
            'secondTextHoverColor' => $entity->getSecondTextHoverColor()?->getId(),
            'thirdTextHoverColor' => $entity->getThirdTextHoverColor()?->getId(),
            'burgerOpenColor' => $entity->getBurgerOpenColor()?->getId(),
            'burgerCloseColor' => $entity->getBurgerCloseColor()?->getId(),
            'socialMediaColor' => $entity->getSocialMediaColor()?->getId(),
            'socialMediaHoverColor' => $entity->getSocialMediaHoverColor()?->getId(),
            'socialMediaBackgroundColor' => $entity->getSocialMediaBackgroundColor()?->getId(),
            'displaySocialMediaInNavbar' => $entity->getDisplaySocialMediaInNavbar(),
            'image' => $image instanceof MediaInterface
                ? ['id' => $image->getId()]
                : null,
        ];
    }

    /**
     * @param array<mixed> $data
     */
    public function mapDataToEntity(array $data, WebsiteSettingsMenu $entity): void
    {
        $imageId = $data['image']['id'] ?? null;

        $entity->setAnimationMenu($data['animationMenu'] ?? null);
        $entity->setTypeMenu($data['typeMenu'] ?? null);
        $entity->setActivateClickParentPageMenu($data['activateClickParentPageMenu'] ?? null);
        $entity->setNbChildInMenu($data['nbChildInMenu'] ?? null);
        $entity->setNavbarBackgroundColor(
            $data['navbarBackgroundColor'] ? $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['navbarBackgroundColor']
            ) : null
        );
        $entity->setBackgroundColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['backgroundColor'])
        );
        $entity->setSecondBackgroundColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['secondBackgroundColor'])
        );
        $entity->setThirdBackgroundColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['thirdBackgroundColor'])
        );
        $entity->setDividerColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['dividerColor'])
        );
        $entity->setDisplayLogoDesktop($data['displayLogoDesktop'] ?? null);
        $entity->setDisplayLogoMobile($data['displayLogoMobile'] ?? null);
        $entity->setDisplayName($data['displayName'] ?? null);
        $entity->setTextColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['textColor'])
        );
        $entity->setSecondTextColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['secondTextColor'])
        );
        $entity->setThirdTextColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['thirdTextColor'])
        );
        $entity->setTextBackgroundHoverColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['textBackgroundHoverColor'])
        );
        $entity->setSecondTextBackgroundHoverColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['secondTextBackgroundHoverColor']
            )
        );
        $entity->setThirdTextBackgroundHoverColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
                $data['thirdTextBackgroundHoverColor']
            )
        );
        $entity->setTextHoverColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['textHoverColor'])
        );
        $entity->setSecondTextHoverColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['secondTextHoverColor'])
        );
        $entity->setThirdTextHoverColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['thirdTextHoverColor'])
        );
        $entity->setBurgerOpenColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['burgerOpenColor'])
        );
        $entity->setBurgerCloseColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['burgerCloseColor'])
        );
        $entity->setSocialMediaColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['socialMediaColor'])
        );
        $entity->setSocialMediaHoverColor(
            $this->entityManager->getRepository(WebsiteSettingsColors::class)->find($data['socialMediaHoverColor'])
        );
        $entity->setSocialMediaBackgroundColor(
            $data['socialMediaBackgroundColor'] ? $this->entityManager->getRepository(
                WebsiteSettingsColors::class
            )->find($data['socialMediaBackgroundColor']) : null
        );
        $entity->setDisplaySocialMediaInNavbar($data['displaySocialMediaInNavbar'] ?? true);
        $entity->setImage($imageId ? $this->mediaManager->getEntityById($imageId) : null);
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
