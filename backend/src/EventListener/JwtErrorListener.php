<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Http\ErrorResponseFactory;
use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationFailureEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Events;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * The firewall answers authentication failures before the normal exception
 * listener runs, so the JWT bundle's failure events get their own listener.
 * All four events share one base class, which is why one method body is enough.
 */
final class JwtErrorListener
{
    public function __construct(private readonly ErrorResponseFactory $errors)
    {
    }

    /** Wrong email or password: 401 INVALID_CREDENTIALS. */
    #[AsEventListener(event: Events::AUTHENTICATION_FAILURE)]
    public function onAuthenticationFailure(AuthenticationFailureEvent $event): void
    {
        $this->respond($event, 'INVALID_CREDENTIALS', 'Invalid email or password.');
    }

    /** No token was sent: 401 UNAUTHENTICATED. */
    #[AsEventListener(event: Events::JWT_NOT_FOUND)]
    public function onJwtNotFound(AuthenticationFailureEvent $event): void
    {
        $this->respond($event, 'UNAUTHENTICATED', 'Authentication is required.');
    }

    /** The token is not valid: 401 INVALID_TOKEN. */
    #[AsEventListener(event: Events::JWT_INVALID)]
    public function onJwtInvalid(AuthenticationFailureEvent $event): void
    {
        $this->respond($event, 'INVALID_TOKEN', 'The token is not valid.');
    }

    /** The token has expired: 401 TOKEN_EXPIRED. */
    #[AsEventListener(event: Events::JWT_EXPIRED)]
    public function onJwtExpired(AuthenticationFailureEvent $event): void
    {
        $this->respond($event, 'TOKEN_EXPIRED', 'The token has expired. Please log in again.');
    }

    /** Puts the shared JSON error with status 401 on the event. */
    private function respond(AuthenticationFailureEvent $event, string $code, string $message): void
    {
        $event->setResponse($this->errors->create(401, $code, $message));
    }
}
