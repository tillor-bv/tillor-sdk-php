<?php

namespace Tillor\Generated\Orgs\Item\NfcTagTransactions;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists NFC tag transactions with pagination, filtering, and sorting. Use include parameter to include relations like nfcTag, controller.
*/
class NfcTagTransactionsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $actorId 
    */
    public ?string $actorId = null;
    
    /**
     * @var string|null $actorType 
    */
    public ?string $actorType = null;
    
    /**
     * @var float|null $amount 
    */
    public ?float $amount = null;
    
    /**
     * @var string|null $cancelReason 
    */
    public ?string $cancelReason = null;
    
    /**
     * @var float|null $cardBalanceAfter 
    */
    public ?float $cardBalanceAfter = null;
    
    /**
     * @var float|null $cardBalanceBefore 
    */
    public ?float $cardBalanceBefore = null;
    
    /**
     * @var string|null $confirmedAt 
    */
    public ?string $confirmedAt = null;
    
    /**
     * @var string|null $controllerId 
    */
    public ?string $controllerId = null;
    
    /**
     * @var float|null $controllerSequence 
    */
    public ?float $controllerSequence = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $description 
    */
    public ?string $description = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $expiresAt 
    */
    public ?string $expiresAt = null;
    
    /**
     * @var bool|null $hasController 
    */
    public ?bool $hasController = null;
    
    /**
     * @var bool|null $hasNoController 
    */
    public ?bool $hasNoController = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $medium 
    */
    public ?string $medium = null;
    
    /**
     * @var string|null $nfcTagId 
    */
    public ?string $nfcTagId = null;
    
    /**
     * @var string|null $occurredAt 
    */
    public ?string $occurredAt = null;
    
    /**
     * @var string|null $origin 
    */
    public ?string $origin = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var float|null $projectedBalance 
    */
    public ?float $projectedBalance = null;
    
    /**
     * @var string|null $reasonTranslationData 
    */
    public ?string $reasonTranslationData = null;
    
    /**
     * @var string|null $reasonTranslationKey 
    */
    public ?string $reasonTranslationKey = null;
    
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
     * @var string|null $syncedAt 
    */
    public ?string $syncedAt = null;
    
    /**
     * @var string|null $tapId 
    */
    public ?string $tapId = null;
    
    /**
     * @var string|null $transactionId 
    */
    public ?string $transactionId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new NfcTagTransactionsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $actorId 
     * @param string|null $actorType 
     * @param float|null $amount 
     * @param string|null $cancelReason 
     * @param float|null $cardBalanceAfter 
     * @param float|null $cardBalanceBefore 
     * @param string|null $confirmedAt 
     * @param string|null $controllerId 
     * @param float|null $controllerSequence 
     * @param string|null $createdAt 
     * @param string|null $description 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $expiresAt 
     * @param bool|null $hasController 
     * @param bool|null $hasNoController 
     * @param int|null $limit 
     * @param string|null $medium 
     * @param string|null $nfcTagId 
     * @param string|null $occurredAt 
     * @param string|null $origin 
     * @param int|null $page 
     * @param float|null $projectedBalance 
     * @param string|null $reasonTranslationData 
     * @param string|null $reasonTranslationKey 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $syncedAt 
     * @param string|null $tapId 
     * @param string|null $transactionId 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $actorId = null, ?string $actorType = null, ?float $amount = null, ?string $cancelReason = null, ?float $cardBalanceAfter = null, ?float $cardBalanceBefore = null, ?string $confirmedAt = null, ?string $controllerId = null, ?float $controllerSequence = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $expiresAt = null, ?bool $hasController = null, ?bool $hasNoController = null, ?int $limit = null, ?string $medium = null, ?string $nfcTagId = null, ?string $occurredAt = null, ?string $origin = null, ?int $page = null, ?float $projectedBalance = null, ?string $reasonTranslationData = null, ?string $reasonTranslationKey = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $syncedAt = null, ?string $tapId = null, ?string $transactionId = null, ?string $updatedAt = null) {
        $this->actorId = $actorId;
        $this->actorType = $actorType;
        $this->amount = $amount;
        $this->cancelReason = $cancelReason;
        $this->cardBalanceAfter = $cardBalanceAfter;
        $this->cardBalanceBefore = $cardBalanceBefore;
        $this->confirmedAt = $confirmedAt;
        $this->controllerId = $controllerId;
        $this->controllerSequence = $controllerSequence;
        $this->createdAt = $createdAt;
        $this->description = $description;
        $this->escapedInclude = $escapedInclude?? [];
        $this->expiresAt = $expiresAt;
        $this->hasController = $hasController;
        $this->hasNoController = $hasNoController;
        $this->limit = $limit;
        $this->medium = $medium;
        $this->nfcTagId = $nfcTagId;
        $this->occurredAt = $occurredAt;
        $this->origin = $origin;
        $this->page = $page;
        $this->projectedBalance = $projectedBalance;
        $this->reasonTranslationData = $reasonTranslationData;
        $this->reasonTranslationKey = $reasonTranslationKey;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->syncedAt = $syncedAt;
        $this->tapId = $tapId;
        $this->transactionId = $transactionId;
        $this->updatedAt = $updatedAt;
    }

}
