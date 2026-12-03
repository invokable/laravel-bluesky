<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\Bluesky\Client\Concerns;

use Illuminate\Http\Client\Response;
use Revolution\AtProto\Lexicon\Contracts\Com\Atproto\Space;

trait ComAtprotoSpace
{
    public function applyWrites(string $space, string $repo, array $writes, ?bool $validate = null): Response
    {
        return $this->call(
            api: Space::applyWrites,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function authorizeSpaceSync(string $space, string $credentialKey, ?string $delegationToken = null, ?string $clientAttestation = null, ?array $notify = null): Response
    {
        return $this->call(
            api: Space::authorizeSpaceSync,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function clearRecords(string $space, string $repo): Response
    {
        return $this->call(
            api: Space::clearRecords,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function confirmRegistration(string $space, string $token, string $challenge): Response
    {
        return $this->call(
            api: Space::confirmRegistration,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function createRecord(string $space, string $repo, string $collection, mixed $record, ?string $rkey = null, ?bool $validate = null): Response
    {
        return $this->call(
            api: Space::createRecord,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function createSpace(string $spaceType, array $policy, ?string $skey = null): Response
    {
        return $this->call(
            api: Space::createSpace,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function deleteRecord(string $space, string $repo, string $collection, string $rkey): Response
    {
        return $this->call(
            api: Space::deleteRecord,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function deleteSpace(string $space): Response
    {
        return $this->call(
            api: Space::deleteSpace,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function exportSpaceMeta(string $space): Response
    {
        return $this->call(
            api: Space::exportSpaceMeta,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getBlob(string $space, string $repo, string $cid): Response
    {
        return $this->call(
            api: Space::getBlob,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getDelegationToken(string $space): Response
    {
        return $this->call(
            api: Space::getDelegationToken,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getLatestCommit(string $space, string $repo): Response
    {
        return $this->call(
            api: Space::getLatestCommit,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getRecord(string $space, string $repo, string $collection, string $rkey): Response
    {
        return $this->call(
            api: Space::getRecord,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getRepo(string $space, string $repo): Response
    {
        return $this->call(
            api: Space::getRepo,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSpace(string $space): Response
    {
        return $this->call(
            api: Space::getSpace,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function importRepo(): Response
    {
        return $this->call(
            api: Space::importRepo,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function importSpaceMeta(): Response
    {
        return $this->call(
            api: Space::importSpaceMeta,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function listBlobs(string $space, string $repo, ?int $limit = 500, ?string $cursor = null): Response
    {
        return $this->call(
            api: Space::listBlobs,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function listRecords(string $space, string $repo, ?string $collection = null, ?int $limit = 50, ?string $cursor = null, ?bool $excludeValues = null): Response
    {
        return $this->call(
            api: Space::listRecords,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function listRepoOps(string $space, string $repo, ?string $since = null, ?int $limit = 100, ?string $cursor = null, ?bool $excludeValues = null): Response
    {
        return $this->call(
            api: Space::listRepoOps,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function listSpaces(?string $spaceDid = null, ?string $spaceType = null, ?int $limit = 50, ?string $cursor = null): Response
    {
        return $this->call(
            api: Space::listSpaces,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function listWriters(string $space, ?int $limit = 100, ?string $cursor = null): Response
    {
        return $this->call(
            api: Space::listWriters,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function notifyCredentialsRevoked(string $space, array $credentials): Response
    {
        return $this->call(
            api: Space::notifyCredentialsRevoked,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function notifyRepoUpdate(string $space, string $repo, string $repoRev, $data): Response
    {
        return $this->call(
            api: Space::notifyRepoUpdate,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function notifySpaceUpdate(string $space, string $token, array $update): Response
    {
        return $this->call(
            api: Space::notifySpaceUpdate,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function putRecord(string $space, string $repo, string $collection, string $rkey, mixed $record, ?bool $validate = null): Response
    {
        return $this->call(
            api: Space::putRecord,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function removeWriter(string $space, string $repo): Response
    {
        return $this->call(
            api: Space::removeWriter,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function updateSpace(string $space, array $policy): Response
    {
        return $this->call(
            api: Space::updateSpace,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }
}
