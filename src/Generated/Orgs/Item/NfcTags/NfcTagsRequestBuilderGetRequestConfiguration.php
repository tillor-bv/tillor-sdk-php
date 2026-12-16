<?php

namespace Tillor\Generated\Orgs\Item\NfcTags;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class NfcTagsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var NfcTagsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?NfcTagsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new NfcTagsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param NfcTagsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?NfcTagsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new NfcTagsRequestBuilderGetQueryParameters.
     * @param string|null $activatedFrom 
     * @param string|null $activatedUntil 
     * @param string|null $auditLogId 
     * @param string|null $authorizedGroupId 
     * @param float|null $balance 
     * @param string|null $blockedAt 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param string|null $displayName 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasAuthorizedGroups 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoAuthorizedGroups 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoPhysicalCheckReceipts 
     * @param bool|null $hasNoTransactions 
     * @param bool|null $hasNoWalletPasses 
     * @param bool|null $hasPhysicalCheckReceipts 
     * @param bool|null $hasTransactions 
     * @param bool|null $hasWalletPasses 
     * @param int|null $limit 
     * @param string|null $ndefUrl 
     * @param string|null $ndefUrlSeenAt 
     * @param int|null $page 
     * @param float|null $physicalBalance 
     * @param bool|null $physicalChecked 
     * @param string|null $physicalCheckedAt 
     * @param string|null $physicalCheckReceiptId 
     * @param bool|null $physicalUnchecked 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $transactionId 
     * @param string|null $type 
     * @param string|null $uid 
     * @param string|null $updatedAt 
     * @param string|null $walletPassId 
     * @return NfcTagsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $activatedFrom = null, ?string $activatedUntil = null, ?string $auditLogId = null, ?string $authorizedGroupId = null, ?float $balance = null, ?string $blockedAt = null, ?string $createdAt = null, ?string $customerId = null, ?string $displayName = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasAuthorizedGroups = null, ?bool $hasCustomer = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoAuthorizedGroups = null, ?bool $hasNoCustomer = null, ?bool $hasNoEventLogs = null, ?bool $hasNoPhysicalCheckReceipts = null, ?bool $hasNoTransactions = null, ?bool $hasNoWalletPasses = null, ?bool $hasPhysicalCheckReceipts = null, ?bool $hasTransactions = null, ?bool $hasWalletPasses = null, ?int $limit = null, ?string $ndefUrl = null, ?string $ndefUrlSeenAt = null, ?int $page = null, ?float $physicalBalance = null, ?bool $physicalChecked = null, ?string $physicalCheckedAt = null, ?string $physicalCheckReceiptId = null, ?bool $physicalUnchecked = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $transactionId = null, ?string $type = null, ?string $uid = null, ?string $updatedAt = null, ?string $walletPassId = null): NfcTagsRequestBuilderGetQueryParameters {
        return new NfcTagsRequestBuilderGetQueryParameters($activatedFrom, $activatedUntil, $auditLogId, $authorizedGroupId, $balance, $blockedAt, $createdAt, $customerId, $displayName, $escapedInclude, $eventLogId, $hasAuditLogs, $hasAuthorizedGroups, $hasCustomer, $hasEventLogs, $hasNoAuditLogs, $hasNoAuthorizedGroups, $hasNoCustomer, $hasNoEventLogs, $hasNoPhysicalCheckReceipts, $hasNoTransactions, $hasNoWalletPasses, $hasPhysicalCheckReceipts, $hasTransactions, $hasWalletPasses, $limit, $ndefUrl, $ndefUrlSeenAt, $page, $physicalBalance, $physicalChecked, $physicalCheckedAt, $physicalCheckReceiptId, $physicalUnchecked, $search, $sortBy, $sortDir, $status, $transactionId, $type, $uid, $updatedAt, $walletPassId);
    }

}
