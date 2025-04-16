<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Otd\SudcmsConfigBundle\Entity\Contact;
use Otd\SudcmsConfigBundle\Entity\ContactTranslation;
use Sulu\Bundle\ContactBundle\Admin\ContactAdmin;
use Sulu\Bundle\ContactBundle\Entity\ContactInterface;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("contact-excerpt")
 *
 * @phpstan-type ContactExcerptData array{
 *     id: int|null,
 *     excerptTitle: string|null,
 *     excerptDescription: string|null,
 *     excerptImages: array|null,
 * }
 */
class ContactExcerptController extends AbstractRestController implements ClassResourceInterface,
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

        $contactExcerpt = $contact?->getTranslation($locale);

        if (!$contactExcerpt) {
            $contactExcerpt = $contact?->createTranslation($locale);
        }

        if (!$contactExcerpt) {
            throw new NotFoundHttpException();
        }

        return $this->handleView($this->view($this->getDataForEntity($contactExcerpt)));
    }

    public function putAction(Request $request, int $id): Response
    {
        $locale = $this->getLocale($request);

        /** @var Contact|null $contact */
        $contact = $this->entityManager->getRepository(ContactInterface::class)->find($id);

        $contactExcerpt = $contact->getTranslation($locale);

        if (!$contactExcerpt) {
            $contactExcerpt = $contact->createTranslation($locale);
        }

        if (!$contactExcerpt) {
            throw new NotFoundHttpException();
        }

        /** @var ContactExcerptData $data */
        $data = $request->toArray();
        $this->mapDataToEntity($data, $contactExcerpt);
        $this->entityManager->flush();

        return $this->handleView($this->view($this->getDataForEntity($contactExcerpt)));
    }

    /**
     * @return ContactExcerptData
     */
    protected function getDataForEntity(ContactTranslation $entity): array
    {
        return [
            'id' => $entity->getContact()->getId(),
            'ext' => [
                'excerpt' => [
                    'title' => $entity->getExcerptTitle(),
                    'description' => $entity->getExcerptDescription(),
                    'images' => $entity->getExcerptImages()
                ],
            ],
        ];
    }

    /**
     * @param ContactExcerptData $data
     */
    protected function mapDataToEntity(array $data, ContactTranslation $entity): void
    {
        $entity->setExcerptTitle($data['ext']['excerpt']['title']);
        $entity->setExcerptDescription($data['ext']['excerpt']['description']);
        $entity->setExcerptImages($data['ext']['excerpt']['images']);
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
