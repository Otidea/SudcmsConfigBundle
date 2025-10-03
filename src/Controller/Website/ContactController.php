<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Website;

use AltchaOrg\Altcha\Altcha;
use AltchaOrg\Altcha\ChallengeOptions;
use Otd\SudcmsConfigBundle\Form\ContactType;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Sulu\Bundle\SnippetBundle\Twig\SnippetAreaTwigExtension;
use Sulu\Component\Content\Compat\StructureInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class ContactController extends ContentController
{
    private $form = null;

    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly SnippetAreaTwigExtension $snippetAreaTwigExtension,
        private readonly TranslatorInterface $translator,
    ) {
    }

    protected function getAttributes($attributes, ?StructureInterface $structure = null, $preview = false): array
    {
        $form = $this->createForm(ContactType::class);
        $this->form = $form;

        $attributes['form'] = $form->createView();

        return parent::getAttributes($attributes, $structure, $preview);
    }

    /**
     * @throws NotFoundExceptionInterface
     * @throws ContainerExceptionInterface
     */
    public function indexAction(StructureInterface $structure, $preview = false, $partial = false)
    {
        $response = $this->renderStructure(
            $structure,
            [],
            $preview,
            $partial,
        );

        $request = $this->container->get('request_stack')->getCurrentRequest();
        $altchaTokenString = $request->request->get('altcha');
        $altcha = new Altcha($_ENV['ALTCHA_SECRET_KEY']);

        $this->form->handleRequest($request);

        if ($this->form->isSubmitted()) {
            if (!$altchaTokenString) {
                $this->addFlash('error', $this->translator->trans('sudcms.message_sent_captcha_error'));

                return $this->redirect($request->getUri());
            }

            $payload = \json_decode($altchaTokenString, true);
            if (!$payload) {
                $this->addFlash('error', $this->translator->trans('sudcms.message_sent_captcha_error'));

                return $this->redirect($request->getUri());
            }

            $issuedAt = $request->getSession()->get('altcha_issued_at');
            if (!$issuedAt || (\time() - $issuedAt) > 120) { // ex 120s tolérance
                $this->addFlash('error', $this->translator->trans('sudcms.message_sent_captcha_error'));

                return $this->redirect($request->getUri());
            }

            if (!$altcha->verifySolution($payload, true)) {
                $this->addFlash('error', $this->translator->trans('sudcms.message_sent_captcha_error'));

                return $this->redirect($request->getUri());
            }

            if ($this->form->isValid()) {
                $fields = $this->form->getData();
                $translatedFields = [];

                foreach ($fields as $key => $value) {
                    $translatedFields[$key] = [
                        'label' => $this->translator->trans('sudcms.' . $key),
                        'value' => $value,
                    ];
                }

                $company = $this->snippetAreaTwigExtension->loadByArea('company_settings');

                if ($company && '' !== $company['content']['email'] && \filter_var(
                        $company['content']['email'],
                        \FILTER_VALIDATE_EMAIL,
                    )) {
                    $from = $company['content']['email'];
                    $domain = \substr(\strrchr($from, '@'), 1);
                    $from = 'no-reply@' . $domain;

                    $email = (new Email())
                        ->from($_ENV['SULU_ADMIN_EMAIL'] ?? $from)
                        ->to($company['content']['email'])
                        ->subject($this->translator->trans('sudcms.mail_contact_subject'))
                        ->html(
                            $this->renderView(
                                '@OtdSudcmsConfig/mails/basic_mail.html.twig',
                                [
                                    'fields' => $translatedFields,
                                ],
                            ),
                        );

                    try {
                        $this->mailer->send($email);
                        $this->addFlash(
                            'success',
                            $this->translator->trans('sudcms.message_sent'),
                        );
                    } catch (\Exception|TransportExceptionInterface $e) {
                        $this->addFlash(
                            'error',
                            $this->translator->trans('sudcms.message_sent_error'),
                        );
                    }
                } else {
                    $this->addFlash(
                        'error',
                        $this->translator->trans('sudcms.message_sent_error'),
                    );
                }
            } else {
                $tokenField = $this->form->get('_token');
                if ($tokenField && $tokenField->getErrors(true)->count() > 0) {
                    $this->addFlash('error', $this->translator->trans('sudcms.message_sent_csrf_error'));
                } else {
                    $this->addFlash(
                        'error',
                        $this->translator->trans('sudcms.message_sent_error'),
                    );
                }
            }

            return $this->redirect($request->getUri());
        }

        return $response;
    }

    #[Route('/altcha-challenge', name: 'altcha_challenge')]
    public function challenge(Request $request): JsonResponse
    {
        // origine attendue (dynamique — scheme + host + éventuellement port)
        $expectedOrigin = $request->getSchemeAndHttpHost(); // ex: "http://127.0.0.1:8000" ou "https://example.com"

        $origin = $request->headers->get('Origin');   // header standard pour fetch/cors
        $referer = $request->headers->get('Referer'); // fallback si Origin absent

        // helper pour comparer host+scheme ou seulement host
        $isSameOrigin = function (?string $header) use ($expectedOrigin): bool {
            if (!$header) {
                return false;
            }
            // parse et compare scheme + host + port si présent
            $p = \parse_url($header);
            if (false === $p || !isset($p['host'])) {
                return false;
            }

            $headerScheme = $p['scheme'] ?? $expectedOrigin; // fallback
            $headerHost = $p['host'];
            $headerPort = isset($p['port']) ? ':' . $p['port'] : '';

            // reconstruire base pour comparer
            $headerBase = $headerScheme . '://' . $headerHost . $headerPort;

            return \rtrim($headerBase, '/') === \rtrim($expectedOrigin, '/');
        };

        // autorisation si origin ou referer correspond au host dynamique
        if (!$isSameOrigin($origin) && !$isSameOrigin($referer)) {
            // Option: autoriser localhost/dev by checking host part only
            // Vous pouvez logger ici pour audit
            return $this->json(['error' => 'Unauthorized origin'], 403);
        }

        // enregistrer la date d'émission dans la session (pour vérifier ensuite)
        $session = $request->getSession();
        $session->set('altcha_issued_at', \time());

        // Générer le challenge
        $altcha = new Altcha($_ENV['ALTCHA_SECRET_KEY']);
        $options = new ChallengeOptions(
            maxNumber: 50000,
            expires: (new \DateTimeImmutable())->add(new \DateInterval('PT30S')), // 30s
        );
        $challenge = $altcha->createChallenge($options);

        return $this->json([
            'algorithm' => $challenge->algorithm,
            'challenge' => $challenge->challenge,
            'salt' => $challenge->salt,
            'signature' => $challenge->signature,
        ]);
    }
}
