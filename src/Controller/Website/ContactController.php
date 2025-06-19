<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Website;

use AltchaOrg\Altcha\Altcha;
use AltchaOrg\Altcha\ChallengeOptions;
use Exception;
use Otd\SudcmsConfigBundle\Form\ContactType;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Sulu\Bundle\SnippetBundle\Twig\SnippetAreaTwigExtension;
use Sulu\Component\Content\Compat\StructureInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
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
            $partial
        );

        $request = $this->container->get('request_stack')->getCurrentRequest();
        $altchaToken = $request->request->get('altcha');
        $altcha = new Altcha($_ENV['ALTCHA_SECRET_KEY']);

        $this->form->handleRequest($request);

        if ($this->form->isSubmitted()) {
            if (!$altcha->verifySolution($altchaToken, true)) {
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

                if ($company and $company['content']['email'] != "" and filter_var(
                        $company['content']['email'],
                        FILTER_VALIDATE_EMAIL
                    )) {
                    $from = $company['content']['email'];
                    $domain = substr(strrchr($from, "@"), 1);
                    $from = 'no-reply@' . $domain;

                    $email = (new Email())
                        ->from($_ENV['SULU_ADMIN_EMAIL'] ?? $from)
                        ->to($company['content']['email'])
                        ->subject($this->translator->trans('sudcms.mail_contact_subject'))
                        ->html(
                            $this->renderView(
                                '@OtdSudcmsConfig/mails/basic_mail.html.twig',
                                [
                                    'fields' => $translatedFields
                                ]
                            )
                        );

                    try {
                        $this->mailer->send($email);
                        $this->addFlash(
                            'success',
                            $this->translator->trans('sudcms.message_sent')
                        );
                    } catch (Exception|TransportExceptionInterface $e) {
                        $this->addFlash(
                            'error',
                            $this->translator->trans('sudcms.message_sent_error')
                        );
                    }
                } else {
                    $this->addFlash(
                        'error',
                        $this->translator->trans('sudcms.message_sent_error')
                    );
                }
            } else {
                $tokenField = $this->form->get('_token');
                if ($tokenField && $tokenField->getErrors(true)->count() > 0) {
                    $this->addFlash('error', $this->translator->trans('sudcms.message_sent_csrf_error'));
                } else {
                    $this->addFlash(
                        'error',
                        $this->translator->trans('sudcms.message_sent_error')
                    );
                }
            }

            return $this->redirect($request->getUri());
        }

        return $response;
    }

    #[Route('/altcha-challenge', name: 'altcha_challenge')]
    public function challenge(): JsonResponse
    {
        $altcha = new Altcha($_ENV['ALTCHA_SECRET_KEY']);
        $options = new ChallengeOptions(
            maxNumber: 50000,
            expires: (new \DateTimeImmutable())->add(new \DateInterval('PT10S')),
        );
        $challenge = $altcha->createChallenge($options);

        // Pour le JS : expose la data en JSON
        return $this->json([
            'algorithm' => $challenge->algorithm,
            'challenge' => $challenge->challenge,
            'salt' => $challenge->salt,
            'signature' => $challenge->signature,
        ]);
    }
}
