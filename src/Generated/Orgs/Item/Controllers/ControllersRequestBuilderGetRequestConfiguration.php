<?php

namespace Tillor\Generated\Orgs\Item\Controllers;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ControllersRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ControllersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ControllersRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ControllersRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ControllersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ControllersRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ControllersRequestBuilderGetQueryParameters.
     * @param string|null $auditLogId 
     * @param string|null $commandManifest 
     * @param string|null $controllerGroupId 
     * @param string|null $controllerSettingsId 
     * @param string|null $createdAt 
     * @param string|null $efuseId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasControllerGroup 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNfcTagTransactions 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoControllerGroup 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoNfcTagTransactions 
     * @param bool|null $hasNoPaymentPoint 
     * @param bool|null $hasNoTariffPlan 
     * @param bool|null $hasPaymentPoint 
     * @param bool|null $hasTariffPlan 
     * @param string|null $lastSeenAt 
     * @param string|null $lastSyncAt 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $model 
     * @param string|null $name 
     * @param string|null $nfcTagTransactionId 
     * @param int|null $page 
     * @param string|null $paymentPointId 
     * @param string|null $publicKeyPem 
     * @param string|null $shortCode 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $tariffPlanId 
     * @param string|null $type 
     * @param string|null $updatedAt 
     * @param string|null $version 
     * @return ControllersRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $commandManifest = null, ?string $controllerGroupId = null, ?string $controllerSettingsId = null, ?string $createdAt = null, ?string $efuseId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasControllerGroup = null, ?bool $hasEventLogs = null, ?bool $hasNfcTagTransactions = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoControllerGroup = null, ?bool $hasNoEventLogs = null, ?bool $hasNoNfcTagTransactions = null, ?bool $hasNoPaymentPoint = null, ?bool $hasNoTariffPlan = null, ?bool $hasPaymentPoint = null, ?bool $hasTariffPlan = null, ?string $lastSeenAt = null, ?string $lastSyncAt = null, ?int $limit = null, ?string $metadata = null, ?string $model = null, ?string $name = null, ?string $nfcTagTransactionId = null, ?int $page = null, ?string $paymentPointId = null, ?string $publicKeyPem = null, ?string $shortCode = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $tariffPlanId = null, ?string $type = null, ?string $updatedAt = null, ?string $version = null): ControllersRequestBuilderGetQueryParameters {
        return new ControllersRequestBuilderGetQueryParameters($auditLogId, $commandManifest, $controllerGroupId, $controllerSettingsId, $createdAt, $efuseId, $escapedInclude, $eventLogId, $hasAuditLogs, $hasControllerGroup, $hasEventLogs, $hasNfcTagTransactions, $hasNoAuditLogs, $hasNoControllerGroup, $hasNoEventLogs, $hasNoNfcTagTransactions, $hasNoPaymentPoint, $hasNoTariffPlan, $hasPaymentPoint, $hasTariffPlan, $lastSeenAt, $lastSyncAt, $limit, $metadata, $model, $name, $nfcTagTransactionId, $page, $paymentPointId, $publicKeyPem, $shortCode, $sortBy, $sortDir, $tariffPlanId, $type, $updatedAt, $version);
    }

}
