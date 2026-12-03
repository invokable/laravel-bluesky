<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\Bluesky\Client\Concerns;

use Illuminate\Http\Client\Response;
use Revolution\AtProto\Lexicon\Contracts\Com\Atproto\Managedspace;

trait ComAtprotoManagedspace
{
    public function checkAccess(string $space, ?string $repo = null, ?string $clientId = null): Response
    {
        return $this->call(
            api: Managedspace::checkAccess,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }
}
