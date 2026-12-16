<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AccessMethodsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AccessMethodsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AccessMethodsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AccessMethodsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AccessMethodsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AccessMethodsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AccessMethodsRequestBuilderGetQueryParameters.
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
     * @return AccessMethodsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessLogEntryId = null, ?string $auditLogId = null, ?bool $autoConvertToLpr = null, ?string $brand = null, ?string $color = null, ?string $comments = null, ?string $createdAt = null, ?string $customerId = null, ?string $customFields = null, ?bool $doNotAutoExtend = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAccessLogEntries = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasLastAccessLogEntry = null, ?bool $hasNoAccessLogEntries = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoLastAccessLogEntry = null, ?bool $hasNoOperations = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasNoReservation = null, ?bool $hasNoVehiclePresences = null, ?bool $hasNoWalletPasses = null, ?bool $hasOperations = null, ?bool $hasPrintQueueJobs = null, ?bool $hasReservation = null, ?bool $hasVehiclePresences = null, ?bool $hasWalletPasses = null, ?string $lastAccessLogAt = null, ?string $lastAccessLogEntryId = null, ?string $lastSyncedAt = null, ?int $limit = null, ?string $metadata = null, ?string $model = null, ?string $operationId = null, ?int $page = null, ?string $periodFrom = null, ?string $periodTo = null, ?string $printQueueJobId = null, ?string $reservationId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $type = null, ?string $updatedAt = null, ?string $value = null, ?string $vehiclePresenceId = null, ?string $walletPassId = null): AccessMethodsRequestBuilderGetQueryParameters {
        return new AccessMethodsRequestBuilderGetQueryParameters($accessLogEntryId, $auditLogId, $autoConvertToLpr, $brand, $color, $comments, $createdAt, $customerId, $customFields, $doNotAutoExtend, $escapedInclude, $eventLogId, $hasAccessLogEntries, $hasAuditLogs, $hasEventLogs, $hasLastAccessLogEntry, $hasNoAccessLogEntries, $hasNoAuditLogs, $hasNoEventLogs, $hasNoLastAccessLogEntry, $hasNoOperations, $hasNoPrintQueueJobs, $hasNoReservation, $hasNoVehiclePresences, $hasNoWalletPasses, $hasOperations, $hasPrintQueueJobs, $hasReservation, $hasVehiclePresences, $hasWalletPasses, $lastAccessLogAt, $lastAccessLogEntryId, $lastSyncedAt, $limit, $metadata, $model, $operationId, $page, $periodFrom, $periodTo, $printQueueJobId, $reservationId, $search, $sortBy, $sortDir, $status, $type, $updatedAt, $value, $vehiclePresenceId, $walletPassId);
    }

}
