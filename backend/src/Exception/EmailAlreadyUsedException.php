<?php

declare(strict_types=1);

namespace App\Exception;

final class EmailAlreadyUsedException extends DomainException
{
    /** 409 EMAIL_ALREADY_USED: a login with this email exists. */
    public function __construct(string $email)
    {
        parent::__construct(sprintf('The email %s is already in use.', $email), 409, 'EMAIL_ALREADY_USED');
    }
}
