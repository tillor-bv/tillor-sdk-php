<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists occupations with pagination, filtering, sorting, and includes. Supports filtering by customer, terrain, reservation, and paidUntil date range.
*/
class OccupationsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $customFields 
    */
    public ?string $customFields = null;
    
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
     * @var string|null $extendProductId 
    */
    public ?string $extendProductId = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasExtendProduct 
    */
    public ?bool $hasExtendProduct = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoExtendProduct 
    */
    public ?bool $hasNoExtendProduct = null;
    
    /**
     * @var bool|null $hasNoReservation 
    */
    public ?bool $hasNoReservation = null;
    
    /**
     * @var bool|null $hasReservation 
    */
    public ?bool $hasReservation = null;
    
    /**
     * @var string|null $invoicedUntil 
    */
    public ?string $invoicedUntil = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $occupationType 
    */
    public ?string $occupationType = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paidUntil 
    */
    public ?string $paidUntil = null;
    
    /**
     * @var float|null $price 
    */
    public ?float $price = null;
    
    /**
     * @var string|null $rentPeriod 
    */
    public ?string $rentPeriod = null;
    
    /**
     * @var string|null $reservationId 
    */
    public ?string $reservationId = null;
    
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
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new OccupationsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $auditLogId = null, ?string $createdAt = null, ?string $customerId = null, ?string $customFields = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $extendProductId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasExtendProduct = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoExtendProduct = null, ?bool $hasNoReservation = null, ?bool $hasReservation = null, ?string $invoicedUntil = null, ?int $limit = null, ?string $occupationType = null, ?int $page = null, ?string $paidUntil = null, ?float $price = null, ?string $rentPeriod = null, ?string $reservationId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $terrainId = null, ?string $updatedAt = null) {
        $this->auditLogId = $auditLogId;
        $this->createdAt = $createdAt;
        $this->customerId = $customerId;
        $this->customFields = $customFields;
        $this->description = $description;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->extendProductId = $extendProductId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasExtendProduct = $hasExtendProduct;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoExtendProduct = $hasNoExtendProduct;
        $this->hasNoReservation = $hasNoReservation;
        $this->hasReservation = $hasReservation;
        $this->invoicedUntil = $invoicedUntil;
        $this->limit = $limit;
        $this->occupationType = $occupationType;
        $this->page = $page;
        $this->paidUntil = $paidUntil;
        $this->price = $price;
        $this->rentPeriod = $rentPeriod;
        $this->reservationId = $reservationId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->terrainId = $terrainId;
        $this->updatedAt = $updatedAt;
    }

}
