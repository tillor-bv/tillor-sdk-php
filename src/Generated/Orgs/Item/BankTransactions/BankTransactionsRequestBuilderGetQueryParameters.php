<?php

namespace Tillor\Generated\Orgs\Item\BankTransactions;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists bank account transactions with filtering, sorting, and pagination
*/
class BankTransactionsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accountId 
    */
    public ?string $accountId = null;
    
    /**
     * @var float|null $amount 
    */
    public ?float $amount = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $creditorId 
    */
    public ?string $creditorId = null;
    
    /**
     * @var string|null $currency 
    */
    public ?string $currency = null;
    
    /**
     * @var string|null $endToEndId 
    */
    public ?string $endToEndId = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $executionDate 
    */
    public ?string $executionDate = null;
    
    /**
     * @var string|null $externalId 
    */
    public ?string $externalId = null;
    
    /**
     * @var float|null $fee 
    */
    public ?float $fee = null;
    
    /**
     * @var bool|null $hasNoPayment 
    */
    public ?bool $hasNoPayment = null;
    
    /**
     * @var bool|null $hasNoPaymentReport 
    */
    public ?bool $hasNoPaymentReport = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasPayment 
    */
    public ?bool $hasPayment = null;
    
    /**
     * @var bool|null $hasPaymentReport 
    */
    public ?bool $hasPaymentReport = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $mandateId 
    */
    public ?string $mandateId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paymentId 
    */
    public ?string $paymentId = null;
    
    /**
     * @var string|null $paymentReportId 
    */
    public ?string $paymentReportId = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $valueDate 
    */
    public ?string $valueDate = null;
    
    /**
     * Instantiates a new BankTransactionsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accountId 
     * @param float|null $amount 
     * @param string|null $createdAt 
     * @param string|null $creditorId 
     * @param string|null $currency 
     * @param string|null $endToEndId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $executionDate 
     * @param string|null $externalId 
     * @param float|null $fee 
     * @param bool|null $hasNoPayment 
     * @param bool|null $hasNoPaymentReport 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasPayment 
     * @param bool|null $hasPaymentReport 
     * @param bool|null $hasTasks 
     * @param int|null $limit 
     * @param string|null $mandateId 
     * @param int|null $page 
     * @param string|null $paymentId 
     * @param string|null $paymentReportId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $taskId 
     * @param string|null $updatedAt 
     * @param string|null $valueDate 
    */
    public function __construct(?string $accountId = null, ?float $amount = null, ?string $createdAt = null, ?string $creditorId = null, ?string $currency = null, ?string $endToEndId = null, ?array $escapedInclude = null, ?string $executionDate = null, ?string $externalId = null, ?float $fee = null, ?bool $hasNoPayment = null, ?bool $hasNoPaymentReport = null, ?bool $hasNoTasks = null, ?bool $hasPayment = null, ?bool $hasPaymentReport = null, ?bool $hasTasks = null, ?int $limit = null, ?string $mandateId = null, ?int $page = null, ?string $paymentId = null, ?string $paymentReportId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $taskId = null, ?string $updatedAt = null, ?string $valueDate = null) {
        $this->accountId = $accountId;
        $this->amount = $amount;
        $this->createdAt = $createdAt;
        $this->creditorId = $creditorId;
        $this->currency = $currency;
        $this->endToEndId = $endToEndId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->executionDate = $executionDate;
        $this->externalId = $externalId;
        $this->fee = $fee;
        $this->hasNoPayment = $hasNoPayment;
        $this->hasNoPaymentReport = $hasNoPaymentReport;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasPayment = $hasPayment;
        $this->hasPaymentReport = $hasPaymentReport;
        $this->hasTasks = $hasTasks;
        $this->limit = $limit;
        $this->mandateId = $mandateId;
        $this->page = $page;
        $this->paymentId = $paymentId;
        $this->paymentReportId = $paymentReportId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->taskId = $taskId;
        $this->updatedAt = $updatedAt;
        $this->valueDate = $valueDate;
    }

}
