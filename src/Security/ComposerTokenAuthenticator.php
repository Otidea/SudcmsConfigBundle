<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Security;

use Doctrine\ORM\EntityManagerInterface;
use Sulu\Bundle\SecurityBundle\Entity\User;
use Sulu\Bundle\SecurityBundle\System\SystemStoreInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;

class ComposerTokenAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly SystemStoreInterface $systemStore,
    ) {
        $this->systemStore->setSystem('Sulu');
    }

    public function supports(Request $request): ?bool
    {
        return $request->headers->has('Username') && $request->headers->has('Password');
    }

    public function authenticate(Request $request): Passport
    {
        $userName = $request->headers->get('Username');
        $password = $request->headers->get('Password');

        if (null === $password) {
            // The token header was empty, authentication fails with HTTP Status
            // Code 401 "Unauthorized"
            throw new CustomUserMessageAuthenticationException('No user API Key provided');
        }

        if (null === $userName) {
            throw new CustomUserMessageAuthenticationException('No user name provided');
        }

        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => $userName]);

        if (null === $user) {
            throw new CustomUserMessageAuthenticationException('User not found');
        }

        // accepté si l'utilisateur et le mdp sont ok
        return new Passport(new UserBadge($userName), new PasswordCredentials($password));
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        $data = [
            // you may want to customize or obfuscate the message first
            'message' => \strtr($exception->getMessageKey(), $exception->getMessageData()),

            // or to translate this message
            // $this->translator->trans($exception->getMessageKey(), $exception->getMessageData())
        ];

        return new JsonResponse($data, Response::HTTP_UNAUTHORIZED);
    }
}
