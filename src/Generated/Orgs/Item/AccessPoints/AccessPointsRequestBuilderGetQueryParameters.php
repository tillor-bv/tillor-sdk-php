<?php

namespace Tillor\Generated\Orgs\Item\AccessPoints;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists all access points with filtering, sorting, and pagination
*/
class AccessPointsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessControllerLinkId 
    */
    public ?string $accessControllerLinkId = null;
    
    /**
     * @var string|null $accessLogEntryId 
    */
    public ?string $accessLogEntryId = null;
    
    /**
     * @var string|null $actuatorType 
    */
    public ?string $actuatorType = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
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
     * @var bool|null $hasAccessControllerLinks 
    */
    public ?bool $hasAccessControllerLinks = null;
    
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
     * @var bool|null $hasNoAccessControllerLinks 
    */
    public ?bool $hasNoAccessControllerLinks = null;
    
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
     * @var bool|null $hasNoStateEvents 
    */
    public ?bool $hasNoStateEvents = null;
    
    /**
     * @var bool|null $hasNoVehiclePresences 
    */
    public ?bool $hasNoVehiclePresences = null;
    
    /**
     * @var bool|null $hasStateEvents 
    */
    public ?bool $hasStateEvents = null;
    
    /**
     * @var bool|null $hasVehiclePresences 
    */
    public ?bool $hasVehiclePresences = null;
    
    /**
     * @var bool|null $isActive 
    */
    public ?bool $isActive = null;
    
    /**
     * @var string|null $lastLprHeartbeatAt 
    */
    public ?string $lastLprHeartbeatAt = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $physicalState 
    */
    public ?string $physicalState = null;
    
    /**
     * @var string|null $physicalStateChangedAt 
    */
    public ?string $physicalStateChangedAt = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $stateEventId 
    */
    public ?string $stateEventId = null;
    
    /**
     * @var string|null $type 
    */
    public ?string $type = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $vehiclePresenceId 
    */
    public ?string $vehiclePresenceId = null;
    
    /**
     * Instantiates a new AccessPointsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accessControllerLinkId 
     * @param string|null $accessLogEntryId 
     * @param string|null $actuatorType 
     * @param string|null $auditLogId 
     * @param string|null $createdAt 
     * @param string|null $description 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAccessControllerLinks 
     * @param bool|null $hasAccessLogEntries 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAccessControllerLinks 
     * @param bool|null $hasNoAccessLogEntries 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoStateEvents 
     * @param bool|null $hasNoVehiclePresences 
     * @param bool|null $hasStateEvents 
     * @param bool|null $hasVehiclePresences 
     * @param bool|null $isActive 
     * @param string|null $lastLprHeartbeatAt 
     * @param int|null $limit 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $physicalState 
     * @param string|null $physicalStateChangedAt 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $stateEventId 
     * @param string|null $type 
     * @param string|null $updatedAt 
     * @param string|null $vehiclePresenceId 
    */
    public function __construct(?string $accessControllerLinkId = null, ?string $accessLogEntryId = null, ?string $actuatorType = null, ?string $auditLogId = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAccessControllerLinks = null, ?bool $hasAccessLogEntries = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAccessControllerLinks = null, ?bool $hasNoAccessLogEntries = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoStateEvents = null, ?bool $hasNoVehiclePresences = null, ?bool $hasStateEvents = null, ?bool $hasVehiclePresences = null, ?bool $isActive = null, ?string $lastLprHeartbeatAt = null, ?int $limit = null, ?string $name = null, ?int $page = null, ?string $physicalState = null, ?string $physicalStateChangedAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $stateEventId = null, ?string $type = null, ?string $updatedAt = null, ?string $vehiclePresenceId = null) {
        $this->accessControllerLinkId = $accessControllerLinkId;
        $this->accessLogEntryId = $accessLogEntryId;
        $this->actuatorType = $actuatorType;
        $this->auditLogId = $auditLogId;
        $this->createdAt = $createdAt;
        $this->description = $description;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAccessControllerLinks = $hasAccessControllerLinks;
        $this->hasAccessLogEntries = $hasAccessLogEntries;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoAccessControllerLinks = $hasNoAccessControllerLinks;
        $this->hasNoAccessLogEntries = $hasNoAccessLogEntries;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoStateEvents = $hasNoStateEvents;
        $this->hasNoVehiclePresences = $hasNoVehiclePresences;
        $this->hasStateEvents = $hasStateEvents;
        $this->hasVehiclePresences = $hasVehiclePresences;
        $this->isActive = $isActive;
        $this->lastLprHeartbeatAt = $lastLprHeartbeatAt;
        $this->limit = $limit;
        $this->name = $name;
        $this->page = $page;
        $this->physicalState = $physicalState;
        $this->physicalStateChangedAt = $physicalStateChangedAt;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->stateEventId = $stateEventId;
        $this->type = $type;
        $this->updatedAt = $updatedAt;
        $this->vehiclePresenceId = $vehiclePresenceId;
    }

}
