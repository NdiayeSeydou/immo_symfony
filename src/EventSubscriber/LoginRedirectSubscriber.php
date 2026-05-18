<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Entity\User;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

final class LoginRedirectSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly UrlGeneratorInterface $urlGenerator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LoginSuccessEvent::class => 'onLoginSuccess',
        ];
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        if ($event->getFirewallName() !== 'main') {
            return;
        }

        $user = $event->getUser();
        if (!$user instanceof User) {
            return;
        }

        $response = match (true) {
            $user->isAdmin() => new RedirectResponse($this->urlGenerator->generate('app_admin_dashboard')),
            $user->isMember() => new RedirectResponse($this->urlGenerator->generate('app_member_dashboard')),
            $user->isClient() => new RedirectResponse($this->urlGenerator->generate('app_client_dashboard')),
            default => new RedirectResponse($this->urlGenerator->generate('app_home')),
        };

        $event->setResponse($response);
    }
}
