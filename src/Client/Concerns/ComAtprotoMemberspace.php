<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\Bluesky\Client\Concerns;

use Illuminate\Http\Client\Response;
use Revolution\AtProto\Lexicon\Contracts\Com\Atproto\Memberspace;

trait ComAtprotoMemberspace
{
    public function listMembers(string $space, ?int $limit = 100, ?string $cursor = null): Response
    {
        return $this->call(
            api: Memberspace::listMembers,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function putMembers(string $space, array $members): Response
    {
        return $this->call(
            api: Memberspace::putMembers,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function removeMembers(string $space, array $dids): Response
    {
        return $this->call(
            api: Memberspace::removeMembers,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }
}
