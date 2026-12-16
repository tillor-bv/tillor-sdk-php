<?php

namespace Tillor\Generated\Orgs\Item\Automations;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AutomationsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AutomationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AutomationsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AutomationsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AutomationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AutomationsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AutomationsRequestBuilderGetQueryParameters.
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
     * @return AutomationsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $createdAt = null, ?string $createdById = null, ?string $description = null, ?bool $enabled = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoRuns = null, ?bool $hasNoTaskActions = null, ?bool $hasNoWebhookDeliveries = null, ?bool $hasRuns = null, ?bool $hasTaskActions = null, ?bool $hasWebhookDeliveries = null, ?int $limit = null, ?string $name = null, ?int $page = null, ?string $runId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $taskActionId = null, ?string $triggerEventKey = null, ?string $triggerEventKeys = null, ?string $updatedAt = null, ?string $webhookDeliveryId = null): AutomationsRequestBuilderGetQueryParameters {
        return new AutomationsRequestBuilderGetQueryParameters($auditLogId, $createdAt, $createdById, $description, $enabled, $escapedInclude, $eventLogId, $hasAuditLogs, $hasEventLogs, $hasNoAuditLogs, $hasNoEventLogs, $hasNoRuns, $hasNoTaskActions, $hasNoWebhookDeliveries, $hasRuns, $hasTaskActions, $hasWebhookDeliveries, $limit, $name, $page, $runId, $sortBy, $sortDir, $taskActionId, $triggerEventKey, $triggerEventKeys, $updatedAt, $webhookDeliveryId);
    }

}
