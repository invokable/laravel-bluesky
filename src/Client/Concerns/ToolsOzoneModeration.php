<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\Bluesky\Client\Concerns;

use Illuminate\Http\Client\Response;
use Revolution\AtProto\Lexicon\Contracts\Tools\Ozone\Moderation;

trait ToolsOzoneModeration
{
    public function cancelScheduledActions(array $subjects, ?string $comment = null): Response
    {
        return $this->call(
            api: Moderation::cancelScheduledActions,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function emitEvent(array $event, array $subject, string $createdBy, ?array $subjectBlobCids = null, ?array $modTool = null, ?string $externalId = null, ?array $reportAction = null): Response
    {
        return $this->call(
            api: Moderation::emitEvent,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function emitEvents(array $event, array $subjects, string $createdBy, ?array $modTool = null): Response
    {
        return $this->call(
            api: Moderation::emitEvents,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getAccountPreferences(string $did): Response
    {
        return $this->call(
            api: Moderation::getAccountPreferences,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getAccountTimeline(string $did): Response
    {
        return $this->call(
            api: Moderation::getAccountTimeline,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getEvent(int $id): Response
    {
        return $this->call(
            api: Moderation::getEvent,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getRecord(string $uri, ?string $cid = null): Response
    {
        return $this->call(
            api: Moderation::getRecord,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getRecords(array $uris): Response
    {
        return $this->call(
            api: Moderation::getRecords,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getRepo(string $did): Response
    {
        return $this->call(
            api: Moderation::getRepo,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getReporterStats(array $dids): Response
    {
        return $this->call(
            api: Moderation::getReporterStats,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getRepos(array $dids): Response
    {
        return $this->call(
            api: Moderation::getRepos,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSubjects(array $subjects): Response
    {
        return $this->call(
            api: Moderation::getSubjects,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function listScheduledActions(array $statuses, ?string $startsAfter = null, ?string $endsBefore = null, ?array $subjects = null, ?int $limit = 50, ?string $cursor = null): Response
    {
        return $this->call(
            api: Moderation::listScheduledActions,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function queryEvents(?array $types = null, ?string $createdBy = null, ?string $sortDirection = 'desc', ?string $createdAfter = null, ?string $createdBefore = null, ?string $subject = null, ?array $collections = null, ?string $subjectType = null, ?bool $includeAllUserRecords = null, ?int $limit = 50, ?bool $hasComment = null, ?string $comment = null, ?array $addedLabels = null, ?array $removedLabels = null, ?array $addedTags = null, ?array $removedTags = null, ?array $reportTypes = null, ?array $policies = null, ?array $modTool = null, ?string $batchId = null, ?string $ageAssuranceState = null, ?bool $withStrike = null, ?string $cursor = null): Response
    {
        return $this->call(
            api: Moderation::queryEvents,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function queryStatuses(?int $queueCount = null, ?int $queueIndex = null, ?string $queueSeed = null, ?bool $includeAllUserRecords = null, ?string $subject = null, ?string $comment = null, ?string $reportedAfter = null, ?string $reportedBefore = null, ?string $reviewedAfter = null, ?string $hostingDeletedAfter = null, ?string $hostingDeletedBefore = null, ?string $hostingUpdatedAfter = null, ?string $hostingUpdatedBefore = null, ?array $hostingStatuses = null, ?string $reviewedBefore = null, ?bool $includeMuted = null, ?bool $onlyMuted = null, ?string $reviewState = null, ?array $ignoreSubjects = null, ?string $lastReviewedBy = null, ?string $sortField = 'lastReportedAt', ?string $sortDirection = 'desc', ?bool $takendown = null, ?bool $appealed = null, ?int $limit = 50, ?array $tags = null, ?array $excludeTags = null, ?string $cursor = null, ?array $collections = null, ?string $subjectType = null, ?int $minPriorityScore = null, ?int $minStrikeCount = null, ?string $ageAssuranceState = null): Response
    {
        return $this->call(
            api: Moderation::queryStatuses,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function scheduleAction(array $action, array $subjects, string $createdBy, array $scheduling, ?array $modTool = null): Response
    {
        return $this->call(
            api: Moderation::scheduleAction,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function searchRepos(?string $q = null, ?int $limit = 50, ?string $cursor = null): Response
    {
        return $this->call(
            api: Moderation::searchRepos,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }
}
