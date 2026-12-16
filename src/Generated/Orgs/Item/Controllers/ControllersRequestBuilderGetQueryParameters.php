<?php

namespace Tillor\Generated\Orgs\Item\Controllers;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists controllers with pagination, filtering, and sorting.
*/
class ControllersRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $commandManifest 
    */
    public ?string $commandManifest = null;
    
    /**
     * @var string|null $controllerGroupId 
    */
    public ?string $controllerGroupId = null;
    
    /**
     * @var string|null $controllerSettingsId 
    */
    public ?string $controllerSettingsId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $efuseId 
    */
    public ?string $efuseId = null;
    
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
     * @var bool|null $hasControllerGroup 
    */
    public ?bool $hasControllerGroup = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasNfcTagTransactions 
    */
    public ?bool $hasNfcTagTransactions = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoControllerGroup 
    */
    public ?bool $hasNoControllerGroup = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoNfcTagTransactions 
    */
    public ?bool $hasNoNfcTagTransactions = null;
    
    /**
     * @var bool|null $hasNoPaymentPoint 
    */
    public ?bool $hasNoPaymentPoint = null;
    
    /**
     * @var bool|null $hasNoTariffPlan 
    */
    public ?bool $hasNoTariffPlan = null;
    
    /**
     * @var bool|null $hasPaymentPoint 
    */
    public ?bool $hasPaymentPoint = null;
    
    /**
     * @var bool|null $hasTariffPlan 
    */
    public ?bool $hasTariffPlan = null;
    
    /**
     * @var string|null $lastSeenAt 
    */
    public ?string $lastSeenAt = null;
    
    /**
     * @var string|null $lastSyncAt 
    */
    public ?string $lastSyncAt = null;
    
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
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var string|null $nfcTagTransactionId 
    */
    public ?string $nfcTagTransactionId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paymentPointId 
    */
    public ?string $paymentPointId = null;
    
    /**
     * @var string|null $publicKeyPem 
    */
    public ?string $publicKeyPem = null;
    
    /**
     * @var string|null $shortCode 
    */
    public ?string $shortCode = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $tariffPlanId 
    */
    public ?string $tariffPlanId = null;
    
    /**
     * @var string|null $type 
    */
    public ?string $type = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $version 
    */
    public ?string $version = null;
    
    /**
     * Instantiates a new ControllersRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $auditLogId = null, ?string $commandManifest = null, ?string $controllerGroupId = null, ?string $controllerSettingsId = null, ?string $createdAt = null, ?string $efuseId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasControllerGroup = null, ?bool $hasEventLogs = null, ?bool $hasNfcTagTransactions = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoControllerGroup = null, ?bool $hasNoEventLogs = null, ?bool $hasNoNfcTagTransactions = null, ?bool $hasNoPaymentPoint = null, ?bool $hasNoTariffPlan = null, ?bool $hasPaymentPoint = null, ?bool $hasTariffPlan = null, ?string $lastSeenAt = null, ?string $lastSyncAt = null, ?int $limit = null, ?string $metadata = null, ?string $model = null, ?string $name = null, ?string $nfcTagTransactionId = null, ?int $page = null, ?string $paymentPointId = null, ?string $publicKeyPem = null, ?string $shortCode = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $tariffPlanId = null, ?string $type = null, ?string $updatedAt = null, ?string $version = null) {
        $this->auditLogId = $auditLogId;
        $this->commandManifest = $commandManifest;
        $this->controllerGroupId = $controllerGroupId;
        $this->controllerSettingsId = $controllerSettingsId;
        $this->createdAt = $createdAt;
        $this->efuseId = $efuseId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasControllerGroup = $hasControllerGroup;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNfcTagTransactions = $hasNfcTagTransactions;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoControllerGroup = $hasNoControllerGroup;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoNfcTagTransactions = $hasNoNfcTagTransactions;
        $this->hasNoPaymentPoint = $hasNoPaymentPoint;
        $this->hasNoTariffPlan = $hasNoTariffPlan;
        $this->hasPaymentPoint = $hasPaymentPoint;
        $this->hasTariffPlan = $hasTariffPlan;
        $this->lastSeenAt = $lastSeenAt;
        $this->lastSyncAt = $lastSyncAt;
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->model = $model;
        $this->name = $name;
        $this->nfcTagTransactionId = $nfcTagTransactionId;
        $this->page = $page;
        $this->paymentPointId = $paymentPointId;
        $this->publicKeyPem = $publicKeyPem;
        $this->shortCode = $shortCode;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->tariffPlanId = $tariffPlanId;
        $this->type = $type;
        $this->updatedAt = $updatedAt;
        $this->version = $version;
    }

}
