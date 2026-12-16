<?php

namespace Tillor\Generated\Orgs\Item\AccessPoints;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AccessPointsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AccessPointsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AccessPointsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AccessPointsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AccessPointsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AccessPointsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AccessPointsRequestBuilderGetQueryParameters.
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
     * @return AccessPointsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessControllerLinkId = null, ?string $accessLogEntryId = null, ?string $actuatorType = null, ?string $auditLogId = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAccessControllerLinks = null, ?bool $hasAccessLogEntries = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAccessControllerLinks = null, ?bool $hasNoAccessLogEntries = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoStateEvents = null, ?bool $hasNoVehiclePresences = null, ?bool $hasStateEvents = null, ?bool $hasVehiclePresences = null, ?bool $isActive = null, ?string $lastLprHeartbeatAt = null, ?int $limit = null, ?string $name = null, ?int $page = null, ?string $physicalState = null, ?string $physicalStateChangedAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $stateEventId = null, ?string $type = null, ?string $updatedAt = null, ?string $vehiclePresenceId = null): AccessPointsRequestBuilderGetQueryParameters {
        return new AccessPointsRequestBuilderGetQueryParameters($accessControllerLinkId, $accessLogEntryId, $actuatorType, $auditLogId, $createdAt, $description, $escapedInclude, $eventLogId, $hasAccessControllerLinks, $hasAccessLogEntries, $hasAuditLogs, $hasEventLogs, $hasNoAccessControllerLinks, $hasNoAccessLogEntries, $hasNoAuditLogs, $hasNoEventLogs, $hasNoStateEvents, $hasNoVehiclePresences, $hasStateEvents, $hasVehiclePresences, $isActive, $lastLprHeartbeatAt, $limit, $name, $page, $physicalState, $physicalStateChangedAt, $sortBy, $sortDir, $stateEventId, $type, $updatedAt, $vehiclePresenceId);
    }

}
