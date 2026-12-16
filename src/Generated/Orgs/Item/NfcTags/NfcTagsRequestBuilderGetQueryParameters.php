<?php

namespace Tillor\Generated\Orgs\Item\NfcTags;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists NFC tags with pagination, filtering, and sorting. Use include for relations.
*/
class NfcTagsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $activatedFrom 
    */
    public ?string $activatedFrom = null;
    
    /**
     * @var string|null $activatedUntil 
    */
    public ?string $activatedUntil = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $authorizedGroupId 
    */
    public ?string $authorizedGroupId = null;
    
    /**
     * @var float|null $balance 
    */
    public ?float $balance = null;
    
    /**
     * @var string|null $blockedAt 
    */
    public ?string $blockedAt = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $displayName 
    */
    public ?string $displayName = null;
    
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
     * @var bool|null $hasAuthorizedGroups 
    */
    public ?bool $hasAuthorizedGroups = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoAuthorizedGroups 
    */
    public ?bool $hasNoAuthorizedGroups = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoPhysicalCheckReceipts 
    */
    public ?bool $hasNoPhysicalCheckReceipts = null;
    
    /**
     * @var bool|null $hasNoTransactions 
    */
    public ?bool $hasNoTransactions = null;
    
    /**
     * @var bool|null $hasNoWalletPasses 
    */
    public ?bool $hasNoWalletPasses = null;
    
    /**
     * @var bool|null $hasPhysicalCheckReceipts 
    */
    public ?bool $hasPhysicalCheckReceipts = null;
    
    /**
     * @var bool|null $hasTransactions 
    */
    public ?bool $hasTransactions = null;
    
    /**
     * @var bool|null $hasWalletPasses 
    */
    public ?bool $hasWalletPasses = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $ndefUrl 
    */
    public ?string $ndefUrl = null;
    
    /**
     * @var string|null $ndefUrlSeenAt 
    */
    public ?string $ndefUrlSeenAt = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var float|null $physicalBalance 
    */
    public ?float $physicalBalance = null;
    
    /**
     * @var bool|null $physicalChecked 
    */
    public ?bool $physicalChecked = null;
    
    /**
     * @var string|null $physicalCheckedAt 
    */
    public ?string $physicalCheckedAt = null;
    
    /**
     * @var string|null $physicalCheckReceiptId 
    */
    public ?string $physicalCheckReceiptId = null;
    
    /**
     * @var bool|null $physicalUnchecked 
    */
    public ?bool $physicalUnchecked = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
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
     * @var string|null $transactionId 
    */
    public ?string $transactionId = null;
    
    /**
     * @var string|null $type 
    */
    public ?string $type = null;
    
    /**
     * @var string|null $uid 
    */
    public ?string $uid = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $walletPassId 
    */
    public ?string $walletPassId = null;
    
    /**
     * Instantiates a new NfcTagsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $activatedFrom = null, ?string $activatedUntil = null, ?string $auditLogId = null, ?string $authorizedGroupId = null, ?float $balance = null, ?string $blockedAt = null, ?string $createdAt = null, ?string $customerId = null, ?string $displayName = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasAuthorizedGroups = null, ?bool $hasCustomer = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoAuthorizedGroups = null, ?bool $hasNoCustomer = null, ?bool $hasNoEventLogs = null, ?bool $hasNoPhysicalCheckReceipts = null, ?bool $hasNoTransactions = null, ?bool $hasNoWalletPasses = null, ?bool $hasPhysicalCheckReceipts = null, ?bool $hasTransactions = null, ?bool $hasWalletPasses = null, ?int $limit = null, ?string $ndefUrl = null, ?string $ndefUrlSeenAt = null, ?int $page = null, ?float $physicalBalance = null, ?bool $physicalChecked = null, ?string $physicalCheckedAt = null, ?string $physicalCheckReceiptId = null, ?bool $physicalUnchecked = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $transactionId = null, ?string $type = null, ?string $uid = null, ?string $updatedAt = null, ?string $walletPassId = null) {
        $this->activatedFrom = $activatedFrom;
        $this->activatedUntil = $activatedUntil;
        $this->auditLogId = $auditLogId;
        $this->authorizedGroupId = $authorizedGroupId;
        $this->balance = $balance;
        $this->blockedAt = $blockedAt;
        $this->createdAt = $createdAt;
        $this->customerId = $customerId;
        $this->displayName = $displayName;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasAuthorizedGroups = $hasAuthorizedGroups;
        $this->hasCustomer = $hasCustomer;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoAuthorizedGroups = $hasNoAuthorizedGroups;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoPhysicalCheckReceipts = $hasNoPhysicalCheckReceipts;
        $this->hasNoTransactions = $hasNoTransactions;
        $this->hasNoWalletPasses = $hasNoWalletPasses;
        $this->hasPhysicalCheckReceipts = $hasPhysicalCheckReceipts;
        $this->hasTransactions = $hasTransactions;
        $this->hasWalletPasses = $hasWalletPasses;
        $this->limit = $limit;
        $this->ndefUrl = $ndefUrl;
        $this->ndefUrlSeenAt = $ndefUrlSeenAt;
        $this->page = $page;
        $this->physicalBalance = $physicalBalance;
        $this->physicalChecked = $physicalChecked;
        $this->physicalCheckedAt = $physicalCheckedAt;
        $this->physicalCheckReceiptId = $physicalCheckReceiptId;
        $this->physicalUnchecked = $physicalUnchecked;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->transactionId = $transactionId;
        $this->type = $type;
        $this->uid = $uid;
        $this->updatedAt = $updatedAt;
        $this->walletPassId = $walletPassId;
    }

}
