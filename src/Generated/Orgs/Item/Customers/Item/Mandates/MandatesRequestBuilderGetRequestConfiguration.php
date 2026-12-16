<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Mandates;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MandatesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MandatesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MandatesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MandatesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MandatesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MandatesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MandatesRequestBuilderGetQueryParameters.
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
     * @return MandatesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $createdAt = null, ?string $currency = null, ?string $customerInvoicingSettingId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $expiresAt = null, ?bool $hasAuditLogs = null, ?bool $hasCustomerInvoicingSettings = null, ?bool $hasEventLogs = null, ?bool $hasInvoices = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoCustomerInvoicingSettings = null, ?bool $hasNoEventLogs = null, ?bool $hasNoInvoices = null, ?bool $hasNoPayments = null, ?bool $hasNoSetupPayment = null, ?bool $hasPayments = null, ?bool $hasSetupPayment = null, ?string $invoiceId = null, ?string $lastUsedAt = null, ?int $limit = null, ?string $mandateId = null, ?float $maximumAmount = null, ?int $page = null, ?string $paymentId = null, ?string $paymentMethod = null, ?string $provider = null, ?string $providerInfo = null, ?string $setupPaymentId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null): MandatesRequestBuilderGetQueryParameters {
        return new MandatesRequestBuilderGetQueryParameters($auditLogId, $createdAt, $currency, $customerInvoicingSettingId, $escapedInclude, $eventLogId, $expiresAt, $hasAuditLogs, $hasCustomerInvoicingSettings, $hasEventLogs, $hasInvoices, $hasNoAuditLogs, $hasNoCustomerInvoicingSettings, $hasNoEventLogs, $hasNoInvoices, $hasNoPayments, $hasNoSetupPayment, $hasPayments, $hasSetupPayment, $invoiceId, $lastUsedAt, $limit, $mandateId, $maximumAmount, $page, $paymentId, $paymentMethod, $provider, $providerInfo, $setupPaymentId, $sortBy, $sortDir, $status, $updatedAt);
    }

}
