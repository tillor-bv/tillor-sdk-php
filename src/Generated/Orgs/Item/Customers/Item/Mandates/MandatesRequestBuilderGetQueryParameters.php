<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Mandates;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists mandates with pagination, filtering, and sorting. Scoped to the customer in the path.
*/
class MandatesRequestBuilderGetQueryParameters 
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
     * @var string|null $currency 
    */
    public ?string $currency = null;
    
    /**
     * @var string|null $customerInvoicingSettingId 
    */
    public ?string $customerInvoicingSettingId = null;
    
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
     * @var string|null $expiresAt 
    */
    public ?string $expiresAt = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasCustomerInvoicingSettings 
    */
    public ?bool $hasCustomerInvoicingSettings = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasInvoices 
    */
    public ?bool $hasInvoices = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoCustomerInvoicingSettings 
    */
    public ?bool $hasNoCustomerInvoicingSettings = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoInvoices 
    */
    public ?bool $hasNoInvoices = null;
    
    /**
     * @var bool|null $hasNoPayments 
    */
    public ?bool $hasNoPayments = null;
    
    /**
     * @var bool|null $hasNoSetupPayment 
    */
    public ?bool $hasNoSetupPayment = null;
    
    /**
     * @var bool|null $hasPayments 
    */
    public ?bool $hasPayments = null;
    
    /**
     * @var bool|null $hasSetupPayment 
    */
    public ?bool $hasSetupPayment = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var string|null $lastUsedAt 
    */
    public ?string $lastUsedAt = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $mandateId 
    */
    public ?string $mandateId = null;
    
    /**
     * @var float|null $maximumAmount 
    */
    public ?float $maximumAmount = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paymentId 
    */
    public ?string $paymentId = null;
    
    /**
     * @var string|null $paymentMethod 
    */
    public ?string $paymentMethod = null;
    
    /**
     * @var string|null $provider 
    */
    public ?string $provider = null;
    
    /**
     * @var string|null $providerInfo 
    */
    public ?string $providerInfo = null;
    
    /**
     * @var string|null $setupPaymentId 
    */
    public ?string $setupPaymentId = null;
    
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
     * Instantiates a new MandatesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $auditLogId 
     * @param string|null $createdAt 
     * @param string|null $currency 
     * @param string|null $customerInvoicingSettingId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $expiresAt 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasCustomerInvoicingSettings 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasInvoices 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoCustomerInvoicingSettings 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoInvoices 
     * @param bool|null $hasNoPayments 
     * @param bool|null $hasNoSetupPayment 
     * @param bool|null $hasPayments 
     * @param bool|null $hasSetupPayment 
     * @param string|null $invoiceId 
     * @param string|null $lastUsedAt 
     * @param int|null $limit 
     * @param string|null $mandateId 
     * @param float|null $maximumAmount 
     * @param int|null $page 
     * @param string|null $paymentId 
     * @param string|null $paymentMethod 
     * @param string|null $provider 
     * @param string|null $providerInfo 
     * @param string|null $setupPaymentId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $auditLogId = null, ?string $createdAt = null, ?string $currency = null, ?string $customerInvoicingSettingId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $expiresAt = null, ?bool $hasAuditLogs = null, ?bool $hasCustomerInvoicingSettings = null, ?bool $hasEventLogs = null, ?bool $hasInvoices = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoCustomerInvoicingSettings = null, ?bool $hasNoEventLogs = null, ?bool $hasNoInvoices = null, ?bool $hasNoPayments = null, ?bool $hasNoSetupPayment = null, ?bool $hasPayments = null, ?bool $hasSetupPayment = null, ?string $invoiceId = null, ?string $lastUsedAt = null, ?int $limit = null, ?string $mandateId = null, ?float $maximumAmount = null, ?int $page = null, ?string $paymentId = null, ?string $paymentMethod = null, ?string $provider = null, ?string $providerInfo = null, ?string $setupPaymentId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null) {
        $this->auditLogId = $auditLogId;
        $this->createdAt = $createdAt;
        $this->currency = $currency;
        $this->customerInvoicingSettingId = $customerInvoicingSettingId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->expiresAt = $expiresAt;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasCustomerInvoicingSettings = $hasCustomerInvoicingSettings;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasInvoices = $hasInvoices;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoCustomerInvoicingSettings = $hasNoCustomerInvoicingSettings;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoInvoices = $hasNoInvoices;
        $this->hasNoPayments = $hasNoPayments;
        $this->hasNoSetupPayment = $hasNoSetupPayment;
        $this->hasPayments = $hasPayments;
        $this->hasSetupPayment = $hasSetupPayment;
        $this->invoiceId = $invoiceId;
        $this->lastUsedAt = $lastUsedAt;
        $this->limit = $limit;
        $this->mandateId = $mandateId;
        $this->maximumAmount = $maximumAmount;
        $this->page = $page;
        $this->paymentId = $paymentId;
        $this->paymentMethod = $paymentMethod;
        $this->provider = $provider;
        $this->providerInfo = $providerInfo;
        $this->setupPaymentId = $setupPaymentId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->updatedAt = $updatedAt;
    }

}
