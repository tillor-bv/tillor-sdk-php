<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists access log entries with filtering, sorting, and pagination
*/
class AccessLogsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessMethodId 
    */
    public ?string $accessMethodId = null;
    
    /**
     * @var string|null $accessMethodStatus 
    */
    public ?string $accessMethodStatus = null;
    
    /**
     * @var string|null $accessMethodType 
    */
    public ?string $accessMethodType = null;
    
    /**
     * @var string|null $accessPointId 
    */
    public ?string $accessPointId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $externalUuid 
    */
    public ?string $externalUuid = null;
    
    /**
     * @var bool|null $hasAccessMethod 
    */
    public ?bool $hasAccessMethod = null;
    
    /**
     * @var bool|null $hasAccessPoint 
    */
    public ?bool $hasAccessPoint = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasMatchedByEntries 
    */
    public ?bool $hasMatchedByEntries = null;
    
    /**
     * @var bool|null $hasMatchedLprEntry 
    */
    public ?bool $hasMatchedLprEntry = null;
    
    /**
     * @var bool|null $hasNoAccessMethod 
    */
    public ?bool $hasNoAccessMethod = null;
    
    /**
     * @var bool|null $hasNoAccessPoint 
    */
    public ?bool $hasNoAccessPoint = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoMatchedByEntries 
    */
    public ?bool $hasNoMatchedByEntries = null;
    
    /**
     * @var bool|null $hasNoMatchedLprEntry 
    */
    public ?bool $hasNoMatchedLprEntry = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $matchedByEntryId 
    */
    public ?string $matchedByEntryId = null;
    
    /**
     * @var string|null $matchedLprEntryId 
    */
    public ?string $matchedLprEntryId = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $secondReading 
    */
    public ?string $secondReading = null;
    
    /**
     * @var string|null $secondReadingAt 
    */
    public ?string $secondReadingAt = null;
    
    /**
     * @var string|null $secondReadingOutcome 
    */
    public ?string $secondReadingOutcome = null;
    
    /**
     * @var string|null $secondReadingPlate 
    */
    public ?string $secondReadingPlate = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $value 
    */
    public ?string $value = null;
    
    /**
     * Instantiates a new AccessLogsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accessMethodId 
     * @param string|null $accessMethodStatus 
     * @param string|null $accessMethodType 
     * @param string|null $accessPointId 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $externalUuid 
     * @param bool|null $hasAccessMethod 
     * @param bool|null $hasAccessPoint 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasMatchedByEntries 
     * @param bool|null $hasMatchedLprEntry 
     * @param bool|null $hasNoAccessMethod 
     * @param bool|null $hasNoAccessPoint 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoMatchedByEntries 
     * @param bool|null $hasNoMatchedLprEntry 
     * @param int|null $limit 
     * @param string|null $matchedByEntryId 
     * @param string|null $matchedLprEntryId 
     * @param string|null $metadata 
     * @param int|null $page 
     * @param string|null $search 
     * @param string|null $secondReading 
     * @param string|null $secondReadingAt 
     * @param string|null $secondReadingOutcome 
     * @param string|null $secondReadingPlate 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $updatedAt 
     * @param string|null $value 
    */
    public function __construct(?string $accessMethodId = null, ?string $accessMethodStatus = null, ?string $accessMethodType = null, ?string $accessPointId = null, ?string $createdAt = null, ?string $customerId = null, ?array $escapedInclude = null, ?string $externalUuid = null, ?bool $hasAccessMethod = null, ?bool $hasAccessPoint = null, ?bool $hasCustomer = null, ?bool $hasMatchedByEntries = null, ?bool $hasMatchedLprEntry = null, ?bool $hasNoAccessMethod = null, ?bool $hasNoAccessPoint = null, ?bool $hasNoCustomer = null, ?bool $hasNoMatchedByEntries = null, ?bool $hasNoMatchedLprEntry = null, ?int $limit = null, ?string $matchedByEntryId = null, ?string $matchedLprEntryId = null, ?string $metadata = null, ?int $page = null, ?string $search = null, ?string $secondReading = null, ?string $secondReadingAt = null, ?string $secondReadingOutcome = null, ?string $secondReadingPlate = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null, ?string $value = null) {
        $this->accessMethodId = $accessMethodId;
        $this->accessMethodStatus = $accessMethodStatus;
        $this->accessMethodType = $accessMethodType;
        $this->accessPointId = $accessPointId;
        $this->createdAt = $createdAt;
        $this->customerId = $customerId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->externalUuid = $externalUuid;
        $this->hasAccessMethod = $hasAccessMethod;
        $this->hasAccessPoint = $hasAccessPoint;
        $this->hasCustomer = $hasCustomer;
        $this->hasMatchedByEntries = $hasMatchedByEntries;
        $this->hasMatchedLprEntry = $hasMatchedLprEntry;
        $this->hasNoAccessMethod = $hasNoAccessMethod;
        $this->hasNoAccessPoint = $hasNoAccessPoint;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoMatchedByEntries = $hasNoMatchedByEntries;
        $this->hasNoMatchedLprEntry = $hasNoMatchedLprEntry;
        $this->limit = $limit;
        $this->matchedByEntryId = $matchedByEntryId;
        $this->matchedLprEntryId = $matchedLprEntryId;
        $this->metadata = $metadata;
        $this->page = $page;
        $this->search = $search;
        $this->secondReading = $secondReading;
        $this->secondReadingAt = $secondReadingAt;
        $this->secondReadingOutcome = $secondReadingOutcome;
        $this->secondReadingPlate = $secondReadingPlate;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->updatedAt = $updatedAt;
        $this->value = $value;
    }

}
