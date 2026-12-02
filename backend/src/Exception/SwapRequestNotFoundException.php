<?php

declare(strict_types=1);

namespace App\Exception;

final class SwapRequestNotFoundException extends DomainException
{
    /** 404 SWAP_REQUEST_NOT_FOUND: no swap request has this id. */
    public function __construct(int $id)
    {
        parent::__construct(sprintf('Swap request %d was not found.', $id), 404, 'SWAP_REQUEST_NOT_FOUND');
    }
}
