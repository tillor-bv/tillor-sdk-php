<?php

namespace Tillor\Generated\Orgs\Item\NfcTagTransactions;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class NfcTagTransactionsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var NfcTagTransactionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?NfcTagTransactionsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new NfcTagTransactionsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param NfcTagTransactionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?NfcTagTransactionsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new NfcTagTransactionsRequestBuilderGetQueryParameters.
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
     * @return NfcTagTransactionsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $actorId = null, ?string $actorType = null, ?float $amount = null, ?string $cancelReason = null, ?float $cardBalanceAfter = null, ?float $cardBalanceBefore = null, ?string $confirmedAt = null, ?string $controllerId = null, ?float $controllerSequence = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $expiresAt = null, ?bool $hasController = null, ?bool $hasNoController = null, ?int $limit = null, ?string $medium = null, ?string $nfcTagId = null, ?string $occurredAt = null, ?string $origin = null, ?int $page = null, ?float $projectedBalance = null, ?string $reasonTranslationData = null, ?string $reasonTranslationKey = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $syncedAt = null, ?string $tapId = null, ?string $transactionId = null, ?string $updatedAt = null): NfcTagTransactionsRequestBuilderGetQueryParameters {
        return new NfcTagTransactionsRequestBuilderGetQueryParameters($actorId, $actorType, $amount, $cancelReason, $cardBalanceAfter, $cardBalanceBefore, $confirmedAt, $controllerId, $controllerSequence, $createdAt, $description, $escapedInclude, $expiresAt, $hasController, $hasNoController, $limit, $medium, $nfcTagId, $occurredAt, $origin, $page, $projectedBalance, $reasonTranslationData, $reasonTranslationKey, $sortBy, $sortDir, $status, $syncedAt, $tapId, $transactionId, $updatedAt);
    }

}
