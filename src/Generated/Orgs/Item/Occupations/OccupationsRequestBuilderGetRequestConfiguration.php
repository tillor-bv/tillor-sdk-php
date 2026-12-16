<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class OccupationsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var OccupationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?OccupationsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new OccupationsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param OccupationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?OccupationsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new OccupationsRequestBuilderGetQueryParameters.
     * @param string|null $auditLogId 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param string|null $customFields 
     * @param string|null $description 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $extendProductId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasExtendProduct 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoExtendProduct 
     * @param bool|null $hasNoReservation 
     * @param bool|null $hasReservation 
     * @param string|null $invoicedUntil 
     * @param int|null $limit 
     * @param string|null $occupationType 
     * @param int|null $page 
     * @param string|null $paidUntil 
     * @param float|null $price 
     * @param string|null $rentPeriod 
     * @param string|null $reservationId 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $terrainId 
     * @param string|null $updatedAt 
     * @return OccupationsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $createdAt = null, ?string $customerId = null, ?string $customFields = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $extendProductId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasExtendProduct = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoExtendProduct = null, ?bool $hasNoReservation = null, ?bool $hasReservation = null, ?string $invoicedUntil = null, ?int $limit = null, ?string $occupationType = null, ?int $page = null, ?string $paidUntil = null, ?float $price = null, ?string $rentPeriod = null, ?string $reservationId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $terrainId = null, ?string $updatedAt = null): OccupationsRequestBuilderGetQueryParameters {
        return new OccupationsRequestBuilderGetQueryParameters($auditLogId, $createdAt, $customerId, $customFields, $description, $escapedInclude, $eventLogId, $extendProductId, $hasAuditLogs, $hasEventLogs, $hasExtendProduct, $hasNoAuditLogs, $hasNoEventLogs, $hasNoExtendProduct, $hasNoReservation, $hasReservation, $invoicedUntil, $limit, $occupationType, $page, $paidUntil, $price, $rentPeriod, $reservationId, $search, $sortBy, $sortDir, $terrainId, $updatedAt);
    }

}
