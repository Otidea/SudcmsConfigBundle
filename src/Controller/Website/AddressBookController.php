<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Website;

use Doctrine\Common\Cache\Cache;
use FOS\RestBundle\Controller\Annotations\Route;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use Otd\SudcmsConfigBundle\Entity\Account;
use Otd\SudcmsConfigBundle\Entity\Contact;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Service\ContactPageService;
use Sulu\Bundle\ContactBundle\Entity\AccountInterface;
use Sulu\Bundle\ContactBundle\Entity\AccountRepository;
use Sulu\Bundle\ContactBundle\Entity\Address;
use Sulu\Bundle\ContactBundle\Entity\ContactInterface;
use Sulu\Bundle\ContactBundle\Entity\ContactRepository;
use Sulu\Bundle\PreviewBundle\Preview\Preview;
use Sulu\Bundle\WebsiteBundle\Resolver\TemplateAttributeResolverInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route(
    path: '/{_locale}',
)]
class AddressBookController extends AbstractController
{
    public function __construct(
        private readonly AccountRepository $accountRepository,
        private readonly Cache $cache,
        private readonly ContactPageService $contactPageService,
        private readonly ContactRepository $contactRepository,
        private readonly TemplateAttributeResolverInterface $templateAttributeResolver,
        private readonly TranslatorInterface $translator
    ) {
    }

    public function indexAction(
        Request $request,
        Account|Contact $contact,
        $attributes = [],
        $preview = false,
        $partial = false
    ): Response|array {
        if (!$contact) {
            throw new NotFoundHttpException();
        }

        $type = $contact instanceof Contact ? 'contact' : 'account';

        $fullName = strtolower(
            trim(
                preg_replace(
                    '/[^a-z0-9]+/i',
                    '-',
                    ($type === 'contact' ? $contact->getFirstName() . ' ' . $contact->getLastName() : $contact->getName(
                    ))
                )
            )
        );

        $datas = $this->show($request, 'admin', $type, $fullName, $contact->getId());

        $parameters = $this->templateAttributeResolver->resolve([
            'contact' => $contact,
            'content' => $datas['content'],
            'uuid' => $datas['uuid'],
            'additional_breadcrumb_datas' => $datas['additional_breadcrumb_datas'],
        ]);

        if ($partial) {
            $response = $this->renderBlock(
                '@OtdSudcmsConfig/pages/address_book_card.html.twig',
                'content',
                $parameters
            );
        } elseif ($preview) {
            $response = $this->renderPreview(
                '@OtdSudcmsConfig/pages/address_book_card.html.twig',
                $parameters
            );
        } else {
            $response = $this->renderView(
                '@OtdSudcmsConfig/pages/address_book_card.html.twig',
                $parameters
            );
        }

        $content = $response instanceof Response ? $response->getContent() : $response;

        return new Response($content);
    }

    protected function renderPreview(string $view, array $parameters = []): string
    {
        $parameters['previewParentTemplate'] = $view;
        $parameters['previewContentReplacer'] = Preview::CONTENT_REPLACER;

        return $this->renderView('@SuluWebsite/Preview/preview.html.twig', $parameters);
    }

    #[Route('/{baseUrl}/{type}/{fullName}/{id}', name: 'otd_sudcmsconfig_website_address_book_card', requirements: [
        'baseUrl' => '.+',
        'type' => 'contact|account',
        'id' => '\d+'
    ])]
    public function show(
        Request $request,
        string $baseUrl,
        string $type,
        string $fullName,
        int $id
    ): Response|array {
        $contactPageBaseUrlAndUuid = $this->contactPageService->getContactPageBaseUrlAndUuid($baseUrl);

        if (!$contactPageBaseUrlAndUuid || !array_key_exists(
                'expectedBaseUrl',
                $contactPageBaseUrlAndUuid
            ) || !$contactPageBaseUrlAndUuid['expectedBaseUrl'] || (trim(
                    $contactPageBaseUrlAndUuid['expectedBaseUrl'],
                    '/'
                ) !== $baseUrl && $baseUrl !== 'admin' && $baseUrl !== 'address_book')) {
            throw $this->createNotFoundException();
        }

        $entity = $type === 'contact' ? $this->getContactDatas($id) : $this->getAccountDatas($id);
        $checkMethod = $type === 'contact' ? 'getFirstName' : 'getName';
        if (!$entity || !method_exists($entity, $checkMethod)) {
            throw $this->createNotFoundException();
        }
        $prepared = $this->prepareContentData($request, $entity, $type);

        $logo = $prepared['logo'];
        $title = $prepared['title'];
        $mainAddress = $prepared['mainAddress'];
        $mainPhone = $prepared['mainPhone'];
        $mainFax = $prepared['mainFax'];
        $mainUrl = $prepared['mainUrl'];
        $translation = $prepared['translation'];
        $account = $prepared['account'];
        $contact = $prepared['contact'];

        // On transforme le titre en minuscules et sans espace
        $titleInUrl = $this->slugify($title);

        // Si le titre ne correspond pas au fullName, on lève une exception 404
        if ($titleInUrl !== $fullName) {
            throw $this->createNotFoundException();
        }

        $content = [
            'type' => $type,
            'title' => $title,
            'title_color' => $this->getColorData($translation?->getTitleColor()),
            'breadcrumb_color' => $this->getColorData($translation?->getBreadcrumbColor()),
            'hero_section_image' => null,
            'mainLogo' => $logo,
            'mainAddress' => $mainAddress,
            'mainPhone' => $mainPhone,
            'mainFax' => $mainFax,
            'mainUrl' => $mainUrl,
            'mainAccountContact' => $type == 'contact' && $account ? $this->mapDataToArray(
                $account,
                'account'
            ) : ($type == 'account' && $contact ? $this->mapDataToArray($contact, 'contact') : null),
            'displayAssociatedAccount' => $translation ? $translation->getDisplayAssociatedAccount() : false,
            'titleAssociatedAccount' => $translation?->getTitleAssociatedAccount(),
            'description' => $translation?->getDescription(),
            'blocks' => $type == 'contact' ? $translation?->getBlocks() : []
        ];

        $extension = [
            'seo' => [
                'title' => $translation?->getSeoTitle(),
                'description' => $translation?->getSeoDescription(),
                'keywords' => $translation?->getSeoKeywords(),
                'canonicalUrl' => $translation && $translation->getSeoCanonicalUrl() ? $translation->getSeoCanonicalUrl(
                ) : $this->generateCanonicalUrl($request, $type == 'contact' ? $contact : $account),
                'noIndex' => $translation?->getSeoNoIndex(),
                'noFollow' => $translation?->getSeoNoFollow(),
            ],
            'excerpt' => [
                'title' => $translation?->getExcerptTitle(),
                'description' => $translation?->getExcerptDescription(),
                'images' => $translation?->getExcerptImages()
            ]
        ];

        $localizations = [];

        $additional_breadcrumb_datas = [
            [
                'title' => $title,
                'url' => '/' . $baseUrl . '/' . $type . '/' . strtolower(
                        trim(preg_replace('/[^a-z0-9]+/i', '-', $title))
                    ) . '/' . $id
            ]
        ];

        if ('admin' === $baseUrl) {
            return [
                'content' => $content,
                'uuid' => $contactPageBaseUrlAndUuid['uuid'],
                'additional_breadcrumb_datas' => $additional_breadcrumb_datas,
                'extension' => $extension,
                'localizations' => $localizations
            ];
        }

        return $this->render('@OtdSudcmsConfig/pages/address_book_card.html.twig', [
            'contact' => $contact,
            'contactId' => $id,
            'type' => $type,
            'content' => $content,
            'uuid' => $contactPageBaseUrlAndUuid['uuid'],
            'additional_breadcrumb_datas' => $additional_breadcrumb_datas,
            'extension' => $extension,
            'localizations' => $localizations
        ]);
    }

    /**
     * Méthode générique pour translittérer
     *
     * @param string $text
     * @return string
     */
    private function slugify(string $text): string
    {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text); // enlève les accents
        $text = preg_replace('/[^a-zA-Z0-9]+/', '-', $text); // remplace tout ce qui n'est pas alphanum
        $text = strtolower(trim($text, '-')); // minuscule et trim des tirets
        return $text;
    }

    private function generateCanonicalUrl(Request $request, ContactInterface|AccountInterface $entity): string
    {
        $baseUrl = 'https://' . $request->getHttpHost() . '/' . $request->getLocale() . '/address_book/';

        $type = $entity instanceof Contact ? 'contact' : 'account';
        $fullName = strtolower(
            trim(
                preg_replace(
                    '/[^a-z0-9]+/i',
                    '-',
                    ($type === 'contact' ? $entity->getFirstName() . ' ' . $entity->getLastName() : $entity->getName())
                )
            )
        );

        return $baseUrl . $type . '/' . $fullName . '/' . $entity->getId();
    }

    private function prepareContentData(
        Request $request,
        ContactInterface|AccountInterface $entity,
        string $type
    ): array {
        $logo = $type === 'contact' ? $entity->getAvatar() : $entity->getLogo();
        $title = $type === 'contact' ? $entity->getFirstName() . ' ' . $entity->getLastName() : $entity->getName();
        $mainAddress = $entity->getMainAddress() ? $this->addressMapDataToArray($entity->getMainAddress()) : null;
        $mainPhone = $entity->getMainPhone();
        $mainFax = $entity->getMainFax();
        $mainUrl = $entity->getMainUrl();
        $translation = $entity->getTranslation($request->getLocale());

        $account = null;
        $contact = null;

        if ($type === 'contact') {
            $contact = $entity;
            foreach ($entity->getAccountContacts() as $accountContact) {
                if ($accountContact->getMain()) {
                    $account = $this->getAccountDatas($accountContact->getAccount()->getId());
                }
            }
        } else {
            $account = $entity;
            $contact = $entity->getMainContact() ? $this->getContactDatas($entity->getMainContact()->getId()) : null;
        }

        if (!empty($mainPhone)) {
            $phoneUtil = PhoneNumberUtil::getInstance();
            try {
                $numberProto = $phoneUtil->parse($mainPhone, $mainAddress['countryCode'] ?? 'FR');
                $mainPhone = $phoneUtil->format($numberProto, PhoneNumberFormat::E164);
            } catch (\Exception $e) {
            }
        }

        return [
            'logo' => $logo,
            'title' => $title,
            'mainAddress' => $mainAddress,
            'mainPhone' => $mainPhone,
            'mainFax' => $mainFax,
            'mainUrl' => $mainUrl,
            'translation' => $translation,
            'account' => $account,
            'contact' => $contact,
        ];
    }

    /**
     * Méthode générique pour récupérer des données en cache ou depuis la base de données.
     *
     * @param int $id id à résoudre
     * @param object $repository Le repository à utiliser (contactRepository ou accountRepository)
     * @param string $cacheKey Le cache key pour stocker les résultats
     *
     * @return mixed|null
     */
    private function getDataFromCacheOrRepository(int $id, object $repository, string $cacheKey): mixed
    {
        if ($this->cache->contains($cacheKey . $id)) {
            return $this->cache->fetch($cacheKey . $id);
        }

        $data = $repository->find($id);
        if (null === $data) {
            return null;
        }

        $this->cache->save($cacheKey . $id, $data);

        return $data;
    }

    /**
     * @param int $id id to resolve
     *
     * @return ContactInterface|null
     */
    private function getContactDatas(int $id): ?ContactInterface
    {
        return $this->getDataFromCacheOrRepository($id, $this->contactRepository, 'contact_');
    }

    /**
     * @param int $id id to resolve
     *
     * @return AccountInterface|null
     */
    private function getAccountDatas(int $id): ?AccountInterface
    {
        return $this->getDataFromCacheOrRepository($id, $this->accountRepository, 'account_');
    }

    private function mapDataToArray(ContactInterface|AccountInterface $data, string $type): array
    {
        $countryCode = $data->getMainAddress() ? $data->getMainAddress()->getCountryCode() : 'FR';

        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['type'] = $type;
        $dataArray['logo'] = $type == 'contact' ? $data->getAvatar() : $data->getLogo();
        $dataArray['name'] = $type == 'contact' ? $data->getFirstName() . ' ' . $data->getLastName() : $data->getName();
        $dataArray['title'] = $type == 'contact' ? $data->getTitle()?->getTitle() : null;
        $dataArray['salutation'] = $type == 'contact' ? $data->getSalutation() : null;
        $dataArray['gender'] = $type == 'contact' ? $data->getGender() : null;
        $dataArray['mainAddress'] = $data->getMainAddress() ? $this->addressMapDataToArray(
            $data->getMainAddress()
        ) : null;
        $dataArray['addresses'] = $type == 'contact' ? $data->getContactAddresses()->toArray(
        ) : $data->getAccountAddresses()->toArray();

        $phoneUtil = PhoneNumberUtil::getInstance();
        $mainPhoneField = $data->getMainPhone();
        
        if (!empty($mainPhoneField)) {
            try {
                $numberProto = $phoneUtil->parse($mainPhoneField, $countryCode);
                $dataArray['mainPhone'] = $phoneUtil->format($numberProto, PhoneNumberFormat::E164);
            } catch (\Exception $e) {
                $dataArray['mainPhone'] = $mainPhoneField;
            }
        } else {
            $dataArray['mainPhone'] = null;
        }
        
        $dataArray['phones'] = $data->getPhones()->toArray();
        $dataArray['mainFax'] = $data->getMainFax();
        $dataArray['faxes'] = $data->getFaxes()->toArray();
        $dataArray['mainUrl'] = $data->getMainUrl();
        $dataArray['urls'] = $data->getUrls()->toArray();
        $dataArray['note'] = $data->getNote();
        $dataArray['socialMediaProfiles'] = $data->getSocialMediaProfiles()->toArray();
        $dataArray['accountContacts'] = $data->getAccountContacts()->toArray();
        $dataArray['countryCode'] = $countryCode;

        return $dataArray;
    }

    private function addressMapDataToArray(Address $address): array
    {
        $addressArray = [];
        $addressArray['id'] = $address->getId();
        $addressArray['name'] = $address->getTitle();
        $addressArray['latitude'] = $address->getLatitude();
        $addressArray['longitude'] = $address->getLongitude();
        $addressArray['note'] = $address->getNote();
        $addressArray['type'] = $this->translator->trans($address->getAddressType()->getName(), [], 'admin');
        $addressArray['primaryAddress'] = $address->getPrimaryAddress();
        $addressArray['deliveryAddress'] = $address->getDeliveryAddress();
        $addressArray['billingAddress'] = $address->getBillingAddress();
        $addressArray['addition'] = $address->getAddition();
        $addressArray['number'] = $address->getNumber();
        $addressArray['street'] = $address->getStreet();
        $addressArray['zip'] = $address->getZip();
        $addressArray['city'] = $address->getCity();
        $addressArray['state'] = $address->getState();
        $addressArray['countryCode'] = $address->getCountryCode();
        $addressArray['postboxNumber'] = $address->getPostboxNumber();
        $addressArray['postboxPostcode'] = $address->getPostboxPostcode();
        $addressArray['postboxCity'] = $address->getPostboxCity();

        return $addressArray;
    }

    private function getColorData(?WebsiteSettingsColors $color): array
    {
        if (!$color) {
            return [];
        }

        return [
            'name' => $color->getName(),
            'hexadecimalColor' => $color->getHexadecimalColor(),
        ];
    }
}
