<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists mandate agreements with pagination, filtering (e.g. `customerId`, `status`) and sorting.
*/
class MandateAgreementsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $codeSentAt 
    */
    public ?string $codeSentAt = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $createdById 
    */
    public ?string $createdById = null;
    
    /**
     * @var string|null $creditorSnapshot 
    */
    public ?string $creditorSnapshot = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $debtorEmail 
    */
    public ?string $debtorEmail = null;
    
    /**
     * @var string|null $debtorName 
    */
    public ?string $debtorName = null;
    
    /**
     * @var string|null $documentSha256 
    */
    public ?string $documentSha256 = null;
    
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
     * @var string|null $expiryDayReminderSentAt 
    */
    public ?string $expiryDayReminderSentAt = null;
    
    /**
     * @var string|null $failureReason 
    */
    public ?string $failureReason = null;
    
    /**
     * @var string|null $halfwayReminderSentAt 
    */
    public ?string $halfwayReminderSentAt = null;
    
    /**
     * @var bool|null $hasMandate 
    */
    public ?bool $hasMandate = null;
    
    /**
     * @var bool|null $hasNoMandate 
    */
    public ?bool $hasNoMandate = null;
    
    /**
     * @var bool|null $hasNoSignedDocument 
    */
    public ?bool $hasNoSignedDocument = null;
    
    /**
     * @var bool|null $hasSignedDocument 
    */
    public ?bool $hasSignedDocument = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $locale 
    */
    public ?string $locale = null;
    
    /**
     * @var string|null $mandateId 
    */
    public ?string $mandateId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $reference 
    */
    public ?string $reference = null;
    
    /**
     * @var string|null $selectedMethod 
    */
    public ?string $selectedMethod = null;
    
    /**
     * @var string|null $setupPaymentId 
    */
    public ?string $setupPaymentId = null;
    
    /**
     * @var string|null $signatureMethod 
    */
    public ?string $signatureMethod = null;
    
    /**
     * @var string|null $signedAt 
    */
    public ?string $signedAt = null;
    
    /**
     * @var string|null $signedDocumentId 
    */
    public ?string $signedDocumentId = null;
    
    /**
     * @var string|null $signedOnDeviceById 
    */
    public ?string $signedOnDeviceById = null;
    
    /**
     * @var string|null $signerIp 
    */
    public ?string $signerIp = null;
    
    /**
     * @var string|null $signerUserAgent 
    */
    public ?string $signerUserAgent = null;
    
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
     * @var string|null $templateVersion 
    */
    public ?string $templateVersion = null;
    
    /**
     * @var string|null $twoDayReminderSentAt 
    */
    public ?string $twoDayReminderSentAt = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var bool|null $useForUtilityBills 
    */
    public ?bool $useForUtilityBills = null;
    
    /**
     * @var string|null $verificationCodeHash 
    */
    public ?string $verificationCodeHash = null;
    
    /**
     * @var string|null $verificationTarget 
    */
    public ?string $verificationTarget = null;
    
    /**
     * @var string|null $viewTokenHash 
    */
    public ?string $viewTokenHash = null;
    
    /**
     * Instantiates a new MandateAgreementsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $codeSentAt 
     * @param string|null $createdAt 
     * @param string|null $createdById 
     * @param string|null $creditorSnapshot 
     * @param string|null $customerId 
     * @param string|null $debtorEmail 
     * @param string|null $debtorName 
     * @param string|null $documentSha256 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $expiresAt 
     * @param string|null $expiryDayReminderSentAt 
     * @param string|null $failureReason 
     * @param string|null $halfwayReminderSentAt 
     * @param bool|null $hasMandate 
     * @param bool|null $hasNoMandate 
     * @param bool|null $hasNoSignedDocument 
     * @param bool|null $hasSignedDocument 
     * @param int|null $limit 
     * @param string|null $locale 
     * @param string|null $mandateId 
     * @param int|null $page 
     * @param string|null $reference 
     * @param string|null $selectedMethod 
     * @param string|null $setupPaymentId 
     * @param string|null $signatureMethod 
     * @param string|null $signedAt 
     * @param string|null $signedDocumentId 
     * @param string|null $signedOnDeviceById 
     * @param string|null $signerIp 
     * @param string|null $signerUserAgent 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $templateVersion 
     * @param string|null $twoDayReminderSentAt 
     * @param string|null $updatedAt 
     * @param bool|null $useForUtilityBills 
     * @param string|null $verificationCodeHash 
     * @param string|null $verificationTarget 
     * @param string|null $viewTokenHash 
    */
    public function __construct(?string $codeSentAt = null, ?string $createdAt = null, ?string $createdById = null, ?string $creditorSnapshot = null, ?string $customerId = null, ?string $debtorEmail = null, ?string $debtorName = null, ?string $documentSha256 = null, ?array $escapedInclude = null, ?string $expiresAt = null, ?string $expiryDayReminderSentAt = null, ?string $failureReason = null, ?string $halfwayReminderSentAt = null, ?bool $hasMandate = null, ?bool $hasNoMandate = null, ?bool $hasNoSignedDocument = null, ?bool $hasSignedDocument = null, ?int $limit = null, ?string $locale = null, ?string $mandateId = null, ?int $page = null, ?string $reference = null, ?string $selectedMethod = null, ?string $setupPaymentId = null, ?string $signatureMethod = null, ?string $signedAt = null, ?string $signedDocumentId = null, ?string $signedOnDeviceById = null, ?string $signerIp = null, ?string $signerUserAgent = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $templateVersion = null, ?string $twoDayReminderSentAt = null, ?string $updatedAt = null, ?bool $useForUtilityBills = null, ?string $verificationCodeHash = null, ?string $verificationTarget = null, ?string $viewTokenHash = null) {
        $this->codeSentAt = $codeSentAt;
        $this->createdAt = $createdAt;
        $this->createdById = $createdById;
        $this->creditorSnapshot = $creditorSnapshot;
        $this->customerId = $customerId;
        $this->debtorEmail = $debtorEmail;
        $this->debtorName = $debtorName;
        $this->documentSha256 = $documentSha256;
        $this->escapedInclude = $escapedInclude?? [];
        $this->expiresAt = $expiresAt;
        $this->expiryDayReminderSentAt = $expiryDayReminderSentAt;
        $this->failureReason = $failureReason;
        $this->halfwayReminderSentAt = $halfwayReminderSentAt;
        $this->hasMandate = $hasMandate;
        $this->hasNoMandate = $hasNoMandate;
        $this->hasNoSignedDocument = $hasNoSignedDocument;
        $this->hasSignedDocument = $hasSignedDocument;
        $this->limit = $limit;
        $this->locale = $locale;
        $this->mandateId = $mandateId;
        $this->page = $page;
        $this->reference = $reference;
        $this->selectedMethod = $selectedMethod;
        $this->setupPaymentId = $setupPaymentId;
        $this->signatureMethod = $signatureMethod;
        $this->signedAt = $signedAt;
        $this->signedDocumentId = $signedDocumentId;
        $this->signedOnDeviceById = $signedOnDeviceById;
        $this->signerIp = $signerIp;
        $this->signerUserAgent = $signerUserAgent;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->templateVersion = $templateVersion;
        $this->twoDayReminderSentAt = $twoDayReminderSentAt;
        $this->updatedAt = $updatedAt;
        $this->useForUtilityBills = $useForUtilityBills;
        $this->verificationCodeHash = $verificationCodeHash;
        $this->verificationTarget = $verificationTarget;
        $this->viewTokenHash = $viewTokenHash;
    }

}
