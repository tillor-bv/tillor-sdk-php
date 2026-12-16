<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MandateAgreementsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MandateAgreementsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MandateAgreementsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MandateAgreementsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MandateAgreementsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MandateAgreementsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MandateAgreementsRequestBuilderGetQueryParameters.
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
     * @return MandateAgreementsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $codeSentAt = null, ?string $createdAt = null, ?string $createdById = null, ?string $creditorSnapshot = null, ?string $customerId = null, ?string $debtorEmail = null, ?string $debtorName = null, ?string $documentSha256 = null, ?array $escapedInclude = null, ?string $expiresAt = null, ?string $expiryDayReminderSentAt = null, ?string $failureReason = null, ?string $halfwayReminderSentAt = null, ?bool $hasMandate = null, ?bool $hasNoMandate = null, ?bool $hasNoSignedDocument = null, ?bool $hasSignedDocument = null, ?int $limit = null, ?string $locale = null, ?string $mandateId = null, ?int $page = null, ?string $reference = null, ?string $selectedMethod = null, ?string $setupPaymentId = null, ?string $signatureMethod = null, ?string $signedAt = null, ?string $signedDocumentId = null, ?string $signedOnDeviceById = null, ?string $signerIp = null, ?string $signerUserAgent = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $templateVersion = null, ?string $twoDayReminderSentAt = null, ?string $updatedAt = null, ?bool $useForUtilityBills = null, ?string $verificationCodeHash = null, ?string $verificationTarget = null, ?string $viewTokenHash = null): MandateAgreementsRequestBuilderGetQueryParameters {
        return new MandateAgreementsRequestBuilderGetQueryParameters($codeSentAt, $createdAt, $createdById, $creditorSnapshot, $customerId, $debtorEmail, $debtorName, $documentSha256, $escapedInclude, $expiresAt, $expiryDayReminderSentAt, $failureReason, $halfwayReminderSentAt, $hasMandate, $hasNoMandate, $hasNoSignedDocument, $hasSignedDocument, $limit, $locale, $mandateId, $page, $reference, $selectedMethod, $setupPaymentId, $signatureMethod, $signedAt, $signedDocumentId, $signedOnDeviceById, $signerIp, $signerUserAgent, $sortBy, $sortDir, $status, $templateVersion, $twoDayReminderSentAt, $updatedAt, $useForUtilityBills, $verificationCodeHash, $verificationTarget, $viewTokenHash);
    }

}
