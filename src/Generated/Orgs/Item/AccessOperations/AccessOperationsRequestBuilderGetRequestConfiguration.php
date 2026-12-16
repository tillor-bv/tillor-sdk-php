<?php

namespace Tillor\Generated\Orgs\Item\AccessOperations;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AccessOperationsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AccessOperationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AccessOperationsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AccessOperationsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AccessOperationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AccessOperationsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AccessOperationsRequestBuilderGetQueryParameters.
     * @param string|null $accessControllerId 
     * @param string|null $accessMethodId 
     * @param string|null $action 
     * @param string|null $claimedAt 
     * @param string|null $commands 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $executedAt 
     * @param bool|null $hasAccessController 
     * @param bool|null $hasAccessMethod 
     * @param bool|null $hasNoAccessController 
     * @param bool|null $hasNoAccessMethod 
     * @param bool|null $hasNoTargetCustomer 
     * @param bool|null $hasNoTriggeredBy 
     * @param bool|null $hasTargetCustomer 
     * @param bool|null $hasTriggeredBy 
     * @param int|null $limit 
     * @param int|null $page 
     * @param string|null $responses 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $targetAccessMethodType 
     * @param string|null $targetAccessMethodValue 
     * @param string|null $targetCustomerId 
     * @param string|null $targetPeriodFrom 
     * @param string|null $targetPeriodTo 
     * @param string|null $triggeredById 
     * @param string|null $updatedAt 
     * @return AccessOperationsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessControllerId = null, ?string $accessMethodId = null, ?string $action = null, ?string $claimedAt = null, ?string $commands = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $executedAt = null, ?bool $hasAccessController = null, ?bool $hasAccessMethod = null, ?bool $hasNoAccessController = null, ?bool $hasNoAccessMethod = null, ?bool $hasNoTargetCustomer = null, ?bool $hasNoTriggeredBy = null, ?bool $hasTargetCustomer = null, ?bool $hasTriggeredBy = null, ?int $limit = null, ?int $page = null, ?string $responses = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $targetAccessMethodType = null, ?string $targetAccessMethodValue = null, ?string $targetCustomerId = null, ?string $targetPeriodFrom = null, ?string $targetPeriodTo = null, ?string $triggeredById = null, ?string $updatedAt = null): AccessOperationsRequestBuilderGetQueryParameters {
        return new AccessOperationsRequestBuilderGetQueryParameters($accessControllerId, $accessMethodId, $action, $claimedAt, $commands, $createdAt, $escapedInclude, $executedAt, $hasAccessController, $hasAccessMethod, $hasNoAccessController, $hasNoAccessMethod, $hasNoTargetCustomer, $hasNoTriggeredBy, $hasTargetCustomer, $hasTriggeredBy, $limit, $page, $responses, $search, $sortBy, $sortDir, $status, $targetAccessMethodType, $targetAccessMethodValue, $targetCustomerId, $targetPeriodFrom, $targetPeriodTo, $triggeredById, $updatedAt);
    }

}
