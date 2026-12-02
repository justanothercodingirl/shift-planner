<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Entity\User;
use App\Repository\EmployeeRepository;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Events;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Adds the id and the name of the login's Employee to the token, so the browser
 * knows which availability URLs are "its own" and whom to greet in the header.
 * Both are only used to build URLs and for display: the server still decides who
 * may do what (AvailabilityVoter). A login without an Employee has null for both.
 */
#[AsEventListener(event: Events::JWT_CREATED)]
final class JwtCreatedListener
{
    public function __construct(private readonly EmployeeRepository $employees)
    {
    }

    /**
     * Adds employeeId and name to the login token (both null for a login without an employee profile).
     */
    public function __invoke(JWTCreatedEvent $event): void
    {
        $user = $event->getUser();
        $employee = $user instanceof User ? $this->employees->findOneByUser($user) : null;

        $event->setData([
            ...$event->getData(),
            'employeeId' => $employee?->getId(),
            'name' => $employee?->getName(),
        ]);
    }
}
