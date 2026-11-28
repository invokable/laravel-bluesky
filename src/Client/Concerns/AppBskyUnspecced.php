<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\Bluesky\Client\Concerns;

use Illuminate\Http\Client\Response;
use Revolution\AtProto\Lexicon\Contracts\App\Bsky\Unspecced;

trait AppBskyUnspecced
{
    public function getOnboardingSuggestedStarterPacks(?int $limit = 10): Response
    {
        return $this->call(
            api: Unspecced::getOnboardingSuggestedStarterPacks,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getOnboardingSuggestedStarterPacksSkeleton(?string $viewer = null, ?int $limit = 10): Response
    {
        return $this->call(
            api: Unspecced::getOnboardingSuggestedStarterPacksSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedFeeds(?int $limit = 10): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedFeeds,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedFeedsSkeleton(?string $viewer = null, ?int $limit = 10): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedFeedsSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedStarterPacks(?int $limit = 10): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedStarterPacks,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedStarterPacksSkeleton(?string $viewer = null, ?int $limit = 10): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedStarterPacksSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getAgeAssuranceState(): Response
    {
        return $this->call(
            api: Unspecced::getAgeAssuranceState,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getAtmosphereApps(?string $category = null): Response
    {
        return $this->call(
            api: Unspecced::getAtmosphereApps,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getAtmosphereExploreArticleRecommendations(?string $viewer = null, ?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getAtmosphereExploreArticleRecommendations,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getAtmosphereExploreTab(?array $langs = null): Response
    {
        return $this->call(
            api: Unspecced::getAtmosphereExploreTab,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getAtmosphereTimeline(?string $cursor = null): Response
    {
        return $this->call(
            api: Unspecced::getAtmosphereTimeline,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getAtmosphereTimelineV2(?string $cursor = null): Response
    {
        return $this->call(
            api: Unspecced::getAtmosphereTimelineV2,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getConfig(): Response
    {
        return $this->call(
            api: Unspecced::getConfig,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getOnboardingSuggestedUsersSkeleton(?string $viewer = null, ?string $category = null, ?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getOnboardingSuggestedUsersSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getPopularFeedGenerators(?int $limit = 50, ?string $cursor = null, ?string $query = null): Response
    {
        return $this->call(
            api: Unspecced::getPopularFeedGenerators,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getPostThreadOtherV2(string $anchor): Response
    {
        return $this->call(
            api: Unspecced::getPostThreadOtherV2,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getPostThreadV2(string $anchor, ?bool $above = null, ?int $below = 6, ?int $branchingFactor = 10, ?string $sort = 'oldest'): Response
    {
        return $this->call(
            api: Unspecced::getPostThreadV2,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedOnboardingUsers(?string $category = null, ?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedOnboardingUsers,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedUsers(?string $category = null, ?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedUsers,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedUsersForDiscover(?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedUsersForDiscover,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedUsersForDiscoverSkeleton(?string $viewer = null, ?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedUsersForDiscoverSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedUsersForExplore(?string $category = null, ?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedUsersForExplore,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedUsersForExploreSkeleton(?string $viewer = null, ?string $category = null, ?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedUsersForExploreSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedUsersForSeeMore(?string $category = null, ?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedUsersForSeeMore,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedUsersForSeeMoreSkeleton(?string $viewer = null, ?string $category = null, ?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedUsersForSeeMoreSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestedUsersSkeleton(?string $viewer = null, ?string $category = null, ?int $limit = 25): Response
    {
        return $this->call(
            api: Unspecced::getSuggestedUsersSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getSuggestionsSkeleton(?string $viewer = null, ?int $limit = 50, ?string $cursor = null, ?string $relativeToDid = null): Response
    {
        return $this->call(
            api: Unspecced::getSuggestionsSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getTaggedSuggestions(): Response
    {
        return $this->call(
            api: Unspecced::getTaggedSuggestions,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getTrendingTopics(?string $viewer = null, ?int $limit = 10): Response
    {
        return $this->call(
            api: Unspecced::getTrendingTopics,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getTrends(?int $limit = 10): Response
    {
        return $this->call(
            api: Unspecced::getTrends,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function getTrendsSkeleton(?string $viewer = null, ?int $limit = 10): Response
    {
        return $this->call(
            api: Unspecced::getTrendsSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function initAgeAssurance(string $email, string $language, string $countryCode): Response
    {
        return $this->call(
            api: Unspecced::initAgeAssurance,
            method: self::POST,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function searchActorsSkeleton(string $q, ?string $viewer = null, ?bool $typeahead = null, ?int $limit = 25, ?string $cursor = null): Response
    {
        return $this->call(
            api: Unspecced::searchActorsSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function searchPostsSkeleton(string $q, ?string $sort = 'latest', ?string $since = null, ?string $until = null, ?string $mentions = null, ?string $author = null, ?string $lang = null, ?string $domain = null, ?string $url = null, ?array $tag = null, ?string $viewer = null, ?int $limit = 25, ?string $cursor = null): Response
    {
        return $this->call(
            api: Unspecced::searchPostsSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }

    public function searchStarterPacksSkeleton(string $q, ?string $viewer = null, ?int $limit = 25, ?string $cursor = null): Response
    {
        return $this->call(
            api: Unspecced::searchStarterPacksSkeleton,
            method: self::GET,
            params: compact($this->params(__METHOD__)),
        );
    }
}
