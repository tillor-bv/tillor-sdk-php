<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists all access methods with filtering, sorting, and pagination
*/
class AccessMethodsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessLogEntryId 
    */
    public ?string $accessLogEntryId = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var bool|null $autoConvertToLpr 
    */
    public ?bool $autoConvertToLpr = null;
    
    /**
     * @var string|null $brand 
    */
    public ?string $brand = null;
    
    /**
     * @var string|null $color 
    */
    public ?string $color = null;
    
    /**
     * @var string|null $comments 
    */
    public ?string $comments = null;
    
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
     * @var bool|null $doNotAutoExtend 
    */
    public ?bool $doNotAutoExtend = null;
    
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
     * @var bool|null $hasAccessLogEntries 
    */
    public ?bool $hasAccessLogEntries = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasLastAccessLogEntry 
    */
    public ?bool $hasLastAccessLogEntry = null;
    
    /**
     * @var bool|null $hasNoAccessLogEntries 
    */
    public ?bool $hasNoAccessLogEntries = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoLastAccessLogEntry 
    */
    public ?bool $hasNoLastAccessLogEntry = null;
    
    /**
     * @var bool|null $hasNoOperations 
    */
    public ?bool $hasNoOperations = null;
    
    /**
     * @var bool|null $hasNoPrintQueueJobs 
    */
    public ?bool $hasNoPrintQueueJobs = null;
    
    /**
     * @var bool|null $hasNoReservation 
    */
    public ?bool $hasNoReservation = null;
    
    /**
     * @var bool|null $hasNoVehiclePresences 
    */
    public ?bool $hasNoVehiclePresences = null;
    
    /**
     * @var bool|null $hasNoWalletPasses 
    */
    public ?bool $hasNoWalletPasses = null;
    
    /**
     * @var bool|null $hasOperations 
    */
    public ?bool $hasOperations = null;
    
    /**
     * @var bool|null $hasPrintQueueJobs 
    */
    public ?bool $hasPrintQueueJobs = null;
    
    /**
     * @var bool|null $hasReservation 
    */
    public ?bool $hasReservation = null;
    
    /**
     * @var bool|null $hasVehiclePresences 
    */
    public ?bool $hasVehiclePresences = null;
    
    /**
     * @var bool|null $hasWalletPasses 
    */
    public ?bool $hasWalletPasses = null;
    
    /**
     * @var string|null $lastAccessLogAt 
    */
    public ?string $lastAccessLogAt = null;
    
    /**
     * @var string|null $lastAccessLogEntryId 
    */
    public ?string $lastAccessLogEntryId = null;
    
    /**
     * @var string|null $lastSyncedAt 
    */
    public ?string $lastSyncedAt = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $model 
    */
    public ?string $model = null;
    
    /**
     * @var string|null $operationId 
    */
    public ?string $operationId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $periodFrom 
    */
    public ?string $periodFrom = null;
    
    /**
     * @var string|null $periodTo 
    */
    public ?string $periodTo = null;
    
    /**
     * @var string|null $printQueueJobId 
    */
    public ?string $printQueueJobId = null;
    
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
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $type 
    */
    public ?string $type = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $value 
    */
    public ?string $value = null;
    
    /**
     * @var string|null $vehiclePresenceId 
    */
    public ?string $vehiclePresenceId = null;
    
    /**
     * @var string|null $walletPassId 
    */
    public ?string $walletPassId = null;
    
    /**
     * Instantiates a new AccessMethodsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accessLogEntryId 
     * @param string|null $auditLogId 
     * @param bool|null $autoConvertToLpr 
     * @param string|null $brand 
     * @param string|null $color 
     * @param string|null $comments 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param string|null $customFields 
     * @param bool|null $doNotAutoExtend 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAccessLogEntries 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasLastAccessLogEntry 
     * @param bool|null $hasNoAccessLogEntries 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoLastAccessLogEntry 
     * @param bool|null $hasNoOperations 
     * @param bool|null $hasNoPrintQueueJobs 
     * @param bool|null $hasNoReservation 
     * @param bool|null $hasNoVehiclePresences 
     * @param bool|null $hasNoWalletPasses 
     * @param bool|null $hasOperations 
     * @param bool|null $hasPrintQueueJobs 
     * @param bool|null $hasReservation 
     * @param bool|null $hasVehiclePresences 
     * @param bool|null $hasWalletPasses 
     * @param string|null $lastAccessLogAt 
     * @param string|null $lastAccessLogEntryId 
     * @param string|null $lastSyncedAt 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $model 
     * @param string|null $operationId 
     * @param int|null $page 
     * @param string|null $periodFrom 
     * @param string|null $periodTo 
     * @param string|null $printQueueJobId 
     * @param string|null $reservationId 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $type 
     * @param string|null $updatedAt 
     * @param string|null $value 
     * @param string|null $vehiclePresenceId 
     * @param string|null $walletPassId 
    */
    public function __construct(?string $accessLogEntryId = null, ?string $auditLogId = null, ?bool $autoConvertToLpr = null, ?string $brand = null, ?string $color = null, ?string $comments = null, ?string $createdAt = null, ?string $customerId = null, ?string $customFields = null, ?bool $doNotAutoExtend = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAccessLogEntries = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasLastAccessLogEntry = null, ?bool $hasNoAccessLogEntries = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoLastAccessLogEntry = null, ?bool $hasNoOperations = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasNoReservation = null, ?bool $hasNoVehiclePresences = null, ?bool $hasNoWalletPasses = null, ?bool $hasOperations = null, ?bool $hasPrintQueueJobs = null, ?bool $hasReservation = null, ?bool $hasVehiclePresences = null, ?bool $hasWalletPasses = null, ?string $lastAccessLogAt = null, ?string $lastAccessLogEntryId = null, ?string $lastSyncedAt = null, ?int $limit = null, ?string $metadata = null, ?string $model = null, ?string $operationId = null, ?int $page = null, ?string $periodFrom = null, ?string $periodTo = null, ?string $printQueueJobId = null, ?string $reservationId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $type = null, ?string $updatedAt = null, ?string $value = null, ?string $vehiclePresenceId = null, ?string $walletPassId = null) {
        $this->accessLogEntryId = $accessLogEntryId;
        $this->auditLogId = $auditLogId;
        $this->autoConvertToLpr = $autoConvertToLpr;
        $this->brand = $brand;
        $this->color = $color;
        $this->comments = $comments;
        $this->createdAt = $createdAt;
        $this->customerId = $customerId;
        $this->customFields = $customFields;
        $this->doNotAutoExtend = $doNotAutoExtend;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAccessLogEntries = $hasAccessLogEntries;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasLastAccessLogEntry = $hasLastAccessLogEntry;
        $this->hasNoAccessLogEntries = $hasNoAccessLogEntries;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoLastAccessLogEntry = $hasNoLastAccessLogEntry;
        $this->hasNoOperations = $hasNoOperations;
        $this->hasNoPrintQueueJobs = $hasNoPrintQueueJobs;
        $this->hasNoReservation = $hasNoReservation;
        $this->hasNoVehiclePresences = $hasNoVehiclePresences;
        $this->hasNoWalletPasses = $hasNoWalletPasses;
        $this->hasOperations = $hasOperations;
        $this->hasPrintQueueJobs = $hasPrintQueueJobs;
        $this->hasReservation = $hasReservation;
        $this->hasVehiclePresences = $hasVehiclePresences;
        $this->hasWalletPasses = $hasWalletPasses;
        $this->lastAccessLogAt = $lastAccessLogAt;
        $this->lastAccessLogEntryId = $lastAccessLogEntryId;
        $this->lastSyncedAt = $lastSyncedAt;
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->model = $model;
        $this->operationId = $operationId;
        $this->page = $page;
        $this->periodFrom = $periodFrom;
        $this->periodTo = $periodTo;
        $this->printQueueJobId = $printQueueJobId;
        $this->reservationId = $reservationId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->type = $type;
        $this->updatedAt = $updatedAt;
        $this->value = $value;
        $this->vehiclePresenceId = $vehiclePresenceId;
        $this->walletPassId = $walletPassId;
    }

}
