<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Tags;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TagsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TagsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TagsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TagsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TagsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TagsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TagsRequestBuilderGetQueryParameters.
     * @param bool|null $aiCanApply 
     * @param string|null $auditLogId 
     * @param string|null $color 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoThreads 
     * @param bool|null $hasThreads 
     * @param int|null $limit 
     * @param string|null $name 
     * @param int|null $page 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $threadId 
     * @param string|null $updatedAt 
     * @return TagsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $aiCanApply = null, ?string $auditLogId = null, ?string $color = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoThreads = null, ?bool $hasThreads = null, ?int $limit = null, ?string $name = null, ?int $page = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $threadId = null, ?string $updatedAt = null): TagsRequestBuilderGetQueryParameters {
        return new TagsRequestBuilderGetQueryParameters($aiCanApply, $auditLogId, $color, $createdAt, $escapedInclude, $eventLogId, $hasAuditLogs, $hasEventLogs, $hasNoAuditLogs, $hasNoEventLogs, $hasNoThreads, $hasThreads, $limit, $name, $page, $sortBy, $sortDir, $threadId, $updatedAt);
    }

}
