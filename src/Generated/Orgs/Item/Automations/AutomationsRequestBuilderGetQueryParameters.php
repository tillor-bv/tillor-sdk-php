<?php

namespace Tillor\Generated\Orgs\Item\Automations;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists the organization's automations. Needs automations:read (viewing) or automations:write (changing).
*/
class AutomationsRequestBuilderGetQueryParameters 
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
     * @var string|null $createdById 
    */
    public ?string $createdById = null;
    
    /**
     * @var string|null $description 
    */
    public ?string $description = null;
    
    /**
     * @var bool|null $enabled 
    */
    public ?bool $enabled = null;
    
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
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoRuns 
    */
    public ?bool $hasNoRuns = null;
    
    /**
     * @var bool|null $hasNoTaskActions 
    */
    public ?bool $hasNoTaskActions = null;
    
    /**
     * @var bool|null $hasNoWebhookDeliveries 
    */
    public ?bool $hasNoWebhookDeliveries = null;
    
    /**
     * @var bool|null $hasRuns 
    */
    public ?bool $hasRuns = null;
    
    /**
     * @var bool|null $hasTaskActions 
    */
    public ?bool $hasTaskActions = null;
    
    /**
     * @var bool|null $hasWebhookDeliveries 
    */
    public ?bool $hasWebhookDeliveries = null;
    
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
     * @var string|null $runId 
    */
    public ?string $runId = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $taskActionId 
    */
    public ?string $taskActionId = null;
    
    /**
     * @var string|null $triggerEventKey 
    */
    public ?string $triggerEventKey = null;
    
    /**
     * @var string|null $triggerEventKeys 
    */
    public ?string $triggerEventKeys = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $webhookDeliveryId 
    */
    public ?string $webhookDeliveryId = null;
    
    /**
     * Instantiates a new AutomationsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $auditLogId 
     * @param string|null $createdAt 
     * @param string|null $createdById 
     * @param string|null $description 
     * @param bool|null $enabled 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoRuns 
     * @param bool|null $hasNoTaskActions 
     * @param bool|null $hasNoWebhookDeliveries 
     * @param bool|null $hasRuns 
     * @param bool|null $hasTaskActions 
     * @param bool|null $hasWebhookDeliveries 
     * @param int|null $limit 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $runId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $taskActionId 
     * @param string|null $triggerEventKey 
     * @param string|null $triggerEventKeys 
     * @param string|null $updatedAt 
     * @param string|null $webhookDeliveryId 
    */
    public function __construct(?string $auditLogId = null, ?string $createdAt = null, ?string $createdById = null, ?string $description = null, ?bool $enabled = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoRuns = null, ?bool $hasNoTaskActions = null, ?bool $hasNoWebhookDeliveries = null, ?bool $hasRuns = null, ?bool $hasTaskActions = null, ?bool $hasWebhookDeliveries = null, ?int $limit = null, ?string $name = null, ?int $page = null, ?string $runId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $taskActionId = null, ?string $triggerEventKey = null, ?string $triggerEventKeys = null, ?string $updatedAt = null, ?string $webhookDeliveryId = null) {
        $this->auditLogId = $auditLogId;
        $this->createdAt = $createdAt;
        $this->createdById = $createdById;
        $this->description = $description;
        $this->enabled = $enabled;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoRuns = $hasNoRuns;
        $this->hasNoTaskActions = $hasNoTaskActions;
        $this->hasNoWebhookDeliveries = $hasNoWebhookDeliveries;
        $this->hasRuns = $hasRuns;
        $this->hasTaskActions = $hasTaskActions;
        $this->hasWebhookDeliveries = $hasWebhookDeliveries;
        $this->limit = $limit;
        $this->name = $name;
        $this->page = $page;
        $this->runId = $runId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->taskActionId = $taskActionId;
        $this->triggerEventKey = $triggerEventKey;
        $this->triggerEventKeys = $triggerEventKeys;
        $this->updatedAt = $updatedAt;
        $this->webhookDeliveryId = $webhookDeliveryId;
    }

}
