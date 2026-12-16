<?php

namespace Tillor\Generated\Orgs\Item\ControllerPaymentPoints;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ControllerPaymentPointsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ControllerPaymentPointsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ControllerPaymentPointsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ControllerPaymentPointsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ControllerPaymentPointsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ControllerPaymentPointsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ControllerPaymentPointsRequestBuilderGetQueryParameters.
     * @param string|null $auditLogId 
     * @param string|null $controllerId 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasControllers 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoControllers 
     * @param bool|null $hasNoEventLogs 
     * @param int|null $limit 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $search 
     * @param string|null $shortCode 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $updatedAt 
     * @return ControllerPaymentPointsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $controllerId = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasControllers = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoControllers = null, ?bool $hasNoEventLogs = null, ?int $limit = null, ?string $name = null, ?int $page = null, ?string $search = null, ?string $shortCode = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $updatedAt = null): ControllerPaymentPointsRequestBuilderGetQueryParameters {
        return new ControllerPaymentPointsRequestBuilderGetQueryParameters($auditLogId, $controllerId, $createdAt, $escapedInclude, $eventLogId, $hasAuditLogs, $hasControllers, $hasEventLogs, $hasNoAuditLogs, $hasNoControllers, $hasNoEventLogs, $limit, $name, $page, $search, $shortCode, $sortBy, $sortDir, $updatedAt);
    }

}
