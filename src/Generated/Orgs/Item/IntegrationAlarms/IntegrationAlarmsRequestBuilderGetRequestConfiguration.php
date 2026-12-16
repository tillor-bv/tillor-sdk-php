<?php

namespace Tillor\Generated\Orgs\Item\IntegrationAlarms;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class IntegrationAlarmsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var IntegrationAlarmsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?IntegrationAlarmsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new IntegrationAlarmsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param IntegrationAlarmsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?IntegrationAlarmsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new IntegrationAlarmsRequestBuilderGetQueryParameters.
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $externalId 
     * @param bool|null $hasIcyController 
     * @param bool|null $hasMeter 
     * @param bool|null $hasNoIcyController 
     * @param bool|null $hasNoMeter 
     * @param string|null $icyControllerId 
     * @param int|null $limit 
     * @param string|null $message 
     * @param string|null $metadata 
     * @param string|null $meterId 
     * @param int|null $page 
     * @param string|null $resolvedAt 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $startedAt 
     * @param string|null $updatedAt 
     * @return IntegrationAlarmsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $createdAt = null, ?array $escapedInclude = null, ?string $externalId = null, ?bool $hasIcyController = null, ?bool $hasMeter = null, ?bool $hasNoIcyController = null, ?bool $hasNoMeter = null, ?string $icyControllerId = null, ?int $limit = null, ?string $message = null, ?string $metadata = null, ?string $meterId = null, ?int $page = null, ?string $resolvedAt = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $startedAt = null, ?string $updatedAt = null): IntegrationAlarmsRequestBuilderGetQueryParameters {
        return new IntegrationAlarmsRequestBuilderGetQueryParameters($createdAt, $escapedInclude, $externalId, $hasIcyController, $hasMeter, $hasNoIcyController, $hasNoMeter, $icyControllerId, $limit, $message, $metadata, $meterId, $page, $resolvedAt, $search, $sortBy, $sortDir, $startedAt, $updatedAt);
    }

}
