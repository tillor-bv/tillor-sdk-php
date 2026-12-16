<?php

namespace Tillor\Generated\Orgs\Item\AccessControllers;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AccessControllersRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AccessControllersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AccessControllersRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AccessControllersRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AccessControllersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AccessControllersRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AccessControllersRequestBuilderGetQueryParameters.
     * @param string|null $accessPointLinkId 
     * @param string|null $auditLogId 
     * @param string|null $controllerType 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAccessPointLinks 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAccessPointLinks 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoOperations 
     * @param bool|null $hasOperations 
     * @param bool|null $isActive 
     * @param int|null $limit 
     * @param string|null $name 
     * @param string|null $operationId 
     * @param int|null $page 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $updatedAt 
     * @return AccessControllersRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessPointLinkId = null, ?string $auditLogId = null, ?string $controllerType = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAccessPointLinks = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAccessPointLinks = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoOperations = null, ?bool $hasOperations = null, ?bool $isActive = null, ?int $limit = null, ?string $name = null, ?string $operationId = null, ?int $page = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $updatedAt = null): AccessControllersRequestBuilderGetQueryParameters {
        return new AccessControllersRequestBuilderGetQueryParameters($accessPointLinkId, $auditLogId, $controllerType, $createdAt, $escapedInclude, $eventLogId, $hasAccessPointLinks, $hasAuditLogs, $hasEventLogs, $hasNoAccessPointLinks, $hasNoAuditLogs, $hasNoEventLogs, $hasNoOperations, $hasOperations, $isActive, $limit, $name, $operationId, $page, $sortBy, $sortDir, $updatedAt);
    }

}
