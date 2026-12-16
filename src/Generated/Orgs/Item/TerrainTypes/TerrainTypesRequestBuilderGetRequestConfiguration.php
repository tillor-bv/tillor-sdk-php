<?php

namespace Tillor\Generated\Orgs\Item\TerrainTypes;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TerrainTypesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TerrainTypesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TerrainTypesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TerrainTypesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TerrainTypesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TerrainTypesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TerrainTypesRequestBuilderGetQueryParameters.
     * @param string|null $amenities 
     * @param string|null $auditLogId 
     * @param float|null $basePricePerNight 
     * @param bool|null $bookableOnline 
     * @param string|null $bookingClosureId 
     * @param string|null $bookingExtraId 
     * @param string|null $bookingPromoCodeId 
     * @param string|null $bookingRateId 
     * @param string|null $color 
     * @param string|null $createdAt 
     * @param string|null $description 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasBookingClosures 
     * @param bool|null $hasBookingExtras 
     * @param bool|null $hasBookingPromoCodes 
     * @param bool|null $hasBookingRates 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoBookingClosures 
     * @param bool|null $hasNoBookingExtras 
     * @param bool|null $hasNoBookingPromoCodes 
     * @param bool|null $hasNoBookingRates 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoTerrains 
     * @param bool|null $hasTerrains 
     * @param string|null $imageUrls 
     * @param float|null $includedPersons 
     * @param int|null $limit 
     * @param float|null $maxNights 
     * @param float|null $maxPersons 
     * @param float|null $minNights 
     * @param string|null $name 
     * @param int|null $page 
     * @param float|null $pricePerAdultPerNight 
     * @param float|null $pricePerAnimalPerNight 
     * @param float|null $pricePerChildPerNight 
     * @param string|null $publicDescription 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param float|null $sortOrder 
     * @param float|null $taxPercentage 
     * @param string|null $terrainId 
     * @param string|null $updatedAt 
     * @return TerrainTypesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $amenities = null, ?string $auditLogId = null, ?float $basePricePerNight = null, ?bool $bookableOnline = null, ?string $bookingClosureId = null, ?string $bookingExtraId = null, ?string $bookingPromoCodeId = null, ?string $bookingRateId = null, ?string $color = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasBookingClosures = null, ?bool $hasBookingExtras = null, ?bool $hasBookingPromoCodes = null, ?bool $hasBookingRates = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoBookingClosures = null, ?bool $hasNoBookingExtras = null, ?bool $hasNoBookingPromoCodes = null, ?bool $hasNoBookingRates = null, ?bool $hasNoEventLogs = null, ?bool $hasNoTerrains = null, ?bool $hasTerrains = null, ?string $imageUrls = null, ?float $includedPersons = null, ?int $limit = null, ?float $maxNights = null, ?float $maxPersons = null, ?float $minNights = null, ?string $name = null, ?int $page = null, ?float $pricePerAdultPerNight = null, ?float $pricePerAnimalPerNight = null, ?float $pricePerChildPerNight = null, ?string $publicDescription = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?float $sortOrder = null, ?float $taxPercentage = null, ?string $terrainId = null, ?string $updatedAt = null): TerrainTypesRequestBuilderGetQueryParameters {
        return new TerrainTypesRequestBuilderGetQueryParameters($amenities, $auditLogId, $basePricePerNight, $bookableOnline, $bookingClosureId, $bookingExtraId, $bookingPromoCodeId, $bookingRateId, $color, $createdAt, $description, $escapedInclude, $eventLogId, $hasAuditLogs, $hasBookingClosures, $hasBookingExtras, $hasBookingPromoCodes, $hasBookingRates, $hasEventLogs, $hasNoAuditLogs, $hasNoBookingClosures, $hasNoBookingExtras, $hasNoBookingPromoCodes, $hasNoBookingRates, $hasNoEventLogs, $hasNoTerrains, $hasTerrains, $imageUrls, $includedPersons, $limit, $maxNights, $maxPersons, $minNights, $name, $page, $pricePerAdultPerNight, $pricePerAnimalPerNight, $pricePerChildPerNight, $publicDescription, $search, $sortBy, $sortDir, $sortOrder, $taxPercentage, $terrainId, $updatedAt);
    }

}
