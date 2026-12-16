<?php

namespace Tillor\Generated\Orgs\Item\TerrainTypes;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists all terrain types with optional filtering and sorting.
*/
class TerrainTypesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $amenities 
    */
    public ?string $amenities = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var float|null $basePricePerNight 
    */
    public ?float $basePricePerNight = null;
    
    /**
     * @var bool|null $bookableOnline 
    */
    public ?bool $bookableOnline = null;
    
    /**
     * @var string|null $bookingClosureId 
    */
    public ?string $bookingClosureId = null;
    
    /**
     * @var string|null $bookingExtraId 
    */
    public ?string $bookingExtraId = null;
    
    /**
     * @var string|null $bookingPromoCodeId 
    */
    public ?string $bookingPromoCodeId = null;
    
    /**
     * @var string|null $bookingRateId 
    */
    public ?string $bookingRateId = null;
    
    /**
     * @var string|null $color 
    */
    public ?string $color = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $description 
    */
    public ?string $description = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $eventLogId 
    */
    public ?string $eventLogId = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasBookingClosures 
    */
    public ?bool $hasBookingClosures = null;
    
    /**
     * @var bool|null $hasBookingExtras 
    */
    public ?bool $hasBookingExtras = null;
    
    /**
     * @var bool|null $hasBookingPromoCodes 
    */
    public ?bool $hasBookingPromoCodes = null;
    
    /**
     * @var bool|null $hasBookingRates 
    */
    public ?bool $hasBookingRates = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoBookingClosures 
    */
    public ?bool $hasNoBookingClosures = null;
    
    /**
     * @var bool|null $hasNoBookingExtras 
    */
    public ?bool $hasNoBookingExtras = null;
    
    /**
     * @var bool|null $hasNoBookingPromoCodes 
    */
    public ?bool $hasNoBookingPromoCodes = null;
    
    /**
     * @var bool|null $hasNoBookingRates 
    */
    public ?bool $hasNoBookingRates = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoTerrains 
    */
    public ?bool $hasNoTerrains = null;
    
    /**
     * @var bool|null $hasTerrains 
    */
    public ?bool $hasTerrains = null;
    
    /**
     * @var string|null $imageUrls 
    */
    public ?string $imageUrls = null;
    
    /**
     * @var float|null $includedPersons 
    */
    public ?float $includedPersons = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var float|null $maxNights 
    */
    public ?float $maxNights = null;
    
    /**
     * @var float|null $maxPersons 
    */
    public ?float $maxPersons = null;
    
    /**
     * @var float|null $minNights 
    */
    public ?float $minNights = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var float|null $pricePerAdultPerNight 
    */
    public ?float $pricePerAdultPerNight = null;
    
    /**
     * @var float|null $pricePerAnimalPerNight 
    */
    public ?float $pricePerAnimalPerNight = null;
    
    /**
     * @var float|null $pricePerChildPerNight 
    */
    public ?float $pricePerChildPerNight = null;
    
    /**
     * @var string|null $publicDescription 
    */
    public ?string $publicDescription = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var float|null $sortOrder 
    */
    public ?float $sortOrder = null;
    
    /**
     * @var float|null $taxPercentage 
    */
    public ?float $taxPercentage = null;
    
    /**
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new TerrainTypesRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $amenities = null, ?string $auditLogId = null, ?float $basePricePerNight = null, ?bool $bookableOnline = null, ?string $bookingClosureId = null, ?string $bookingExtraId = null, ?string $bookingPromoCodeId = null, ?string $bookingRateId = null, ?string $color = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasBookingClosures = null, ?bool $hasBookingExtras = null, ?bool $hasBookingPromoCodes = null, ?bool $hasBookingRates = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoBookingClosures = null, ?bool $hasNoBookingExtras = null, ?bool $hasNoBookingPromoCodes = null, ?bool $hasNoBookingRates = null, ?bool $hasNoEventLogs = null, ?bool $hasNoTerrains = null, ?bool $hasTerrains = null, ?string $imageUrls = null, ?float $includedPersons = null, ?int $limit = null, ?float $maxNights = null, ?float $maxPersons = null, ?float $minNights = null, ?string $name = null, ?int $page = null, ?float $pricePerAdultPerNight = null, ?float $pricePerAnimalPerNight = null, ?float $pricePerChildPerNight = null, ?string $publicDescription = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?float $sortOrder = null, ?float $taxPercentage = null, ?string $terrainId = null, ?string $updatedAt = null) {
        $this->amenities = $amenities;
        $this->auditLogId = $auditLogId;
        $this->basePricePerNight = $basePricePerNight;
        $this->bookableOnline = $bookableOnline;
        $this->bookingClosureId = $bookingClosureId;
        $this->bookingExtraId = $bookingExtraId;
        $this->bookingPromoCodeId = $bookingPromoCodeId;
        $this->bookingRateId = $bookingRateId;
        $this->color = $color;
        $this->createdAt = $createdAt;
        $this->description = $description;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasBookingClosures = $hasBookingClosures;
        $this->hasBookingExtras = $hasBookingExtras;
        $this->hasBookingPromoCodes = $hasBookingPromoCodes;
        $this->hasBookingRates = $hasBookingRates;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoBookingClosures = $hasNoBookingClosures;
        $this->hasNoBookingExtras = $hasNoBookingExtras;
        $this->hasNoBookingPromoCodes = $hasNoBookingPromoCodes;
        $this->hasNoBookingRates = $hasNoBookingRates;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoTerrains = $hasNoTerrains;
        $this->hasTerrains = $hasTerrains;
        $this->imageUrls = $imageUrls;
        $this->includedPersons = $includedPersons;
        $this->limit = $limit;
        $this->maxNights = $maxNights;
        $this->maxPersons = $maxPersons;
        $this->minNights = $minNights;
        $this->name = $name;
        $this->page = $page;
        $this->pricePerAdultPerNight = $pricePerAdultPerNight;
        $this->pricePerAnimalPerNight = $pricePerAnimalPerNight;
        $this->pricePerChildPerNight = $pricePerChildPerNight;
        $this->publicDescription = $publicDescription;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->sortOrder = $sortOrder;
        $this->taxPercentage = $taxPercentage;
        $this->terrainId = $terrainId;
        $this->updatedAt = $updatedAt;
    }

}
