<?php

namespace Tillor\Generated\Orgs\Item\ControllerGroups;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ControllerGroupsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ControllerGroupsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ControllerGroupsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ControllerGroupsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ControllerGroupsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ControllerGroupsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ControllerGroupsRequestBuilderGetQueryParameters.
     * @param string|null $auditLogId 
     * @param string|null $authorizedNfcTagId 
     * @param string|null $controllerId 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasAuthorizedNfcTags 
     * @param bool|null $hasControllers 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoAuthorizedNfcTags 
     * @param bool|null $hasNoControllers 
     * @param bool|null $hasNoEventLogs 
     * @param int|null $limit 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $updatedAt 
     * @return ControllerGroupsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $authorizedNfcTagId = null, ?string $controllerId = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasAuthorizedNfcTags = null, ?bool $hasControllers = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoAuthorizedNfcTags = null, ?bool $hasNoControllers = null, ?bool $hasNoEventLogs = null, ?int $limit = null, ?string $name = null, ?int $page = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $updatedAt = null): ControllerGroupsRequestBuilderGetQueryParameters {
        return new ControllerGroupsRequestBuilderGetQueryParameters($auditLogId, $authorizedNfcTagId, $controllerId, $createdAt, $escapedInclude, $eventLogId, $hasAuditLogs, $hasAuthorizedNfcTags, $hasControllers, $hasEventLogs, $hasNoAuditLogs, $hasNoAuthorizedNfcTags, $hasNoControllers, $hasNoEventLogs, $limit, $name, $page, $search, $sortBy, $sortDir, $updatedAt);
    }

}
