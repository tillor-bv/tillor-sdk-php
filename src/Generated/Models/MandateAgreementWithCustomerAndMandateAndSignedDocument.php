<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MandateAgreementWithCustomerAndMandateAndSignedDocument implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $bic The bic property
    */
    private ?string $bic = null;
    
    /**
     * @var DateTime|null $codeSentAt The codeSentAt property
    */
    private ?DateTime $codeSentAt = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $debtorEmail The debtorEmail property
    */
    private ?string $debtorEmail = null;
    
    /**
     * @var string|null $debtorName The debtorName property
    */
    private ?string $debtorName = null;
    
    /**
     * @var string|null $debtorPhone The debtorPhone property
    */
    private ?string $debtorPhone = null;
    
    /**
     * @var string|null $documentSha256 The documentSha256 property
    */
    private ?string $documentSha256 = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var DateTime|null $expiryDayReminderSentAt The expiryDayReminderSentAt property
    */
    private ?DateTime $expiryDayReminderSentAt = null;
    
    /**
     * @var string|null $failureReason The failureReason property
    */
    private ?string $failureReason = null;
    
    /**
     * @var DateTime|null $halfwayReminderSentAt The halfwayReminderSentAt property
    */
    private ?DateTime $halfwayReminderSentAt = null;
    
    /**
     * @var string|null $iban The iban property
    */
    private ?string $iban = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate|null $mandate Only in the response when the request has `include=mandate`.
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate $mandate = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var string|null $reference The reference property
    */
    private ?string $reference = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_selectedMethod|null $selectedMethod The selectedMethod property
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_selectedMethod $selectedMethod = null;
    
    /**
     * @var string|null $setupPaymentId The setupPaymentId property
    */
    private ?string $setupPaymentId = null;
    
    /**
     * @var string|null $signatureMethod The signatureMethod property
    */
    private ?string $signatureMethod = null;
    
    /**
     * @var DateTime|null $signedAt The signedAt property
    */
    private ?DateTime $signedAt = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument|null $signedDocument Only in the response when the request has `include=signedDocument`.
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument $signedDocument = null;
    
    /**
     * @var string|null $signedDocumentId The signedDocumentId property
    */
    private ?string $signedDocumentId = null;
    
    /**
     * @var string|null $signedOnDeviceById The signedOnDeviceById property
    */
    private ?string $signedOnDeviceById = null;
    
    /**
     * @var string|null $signerIp The signerIp property
    */
    private ?string $signerIp = null;
    
    /**
     * @var string|null $signerUserAgent The signerUserAgent property
    */
    private ?string $signerUserAgent = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_status|null $status The status property
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_status $status = null;
    
    /**
     * @var string|null $templateVersion The templateVersion property
    */
    private ?string $templateVersion = null;
    
    /**
     * @var DateTime|null $twoDayReminderSentAt The twoDayReminderSentAt property
    */
    private ?DateTime $twoDayReminderSentAt = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var bool|null $useForUtilityBills The useForUtilityBills property
    */
    private ?bool $useForUtilityBills = null;
    
    /**
     * @var string|null $verificationCodeHash The verificationCodeHash property
    */
    private ?string $verificationCodeHash = null;
    
    /**
     * @var string|null $verificationTarget The verificationTarget property
    */
    private ?string $verificationTarget = null;
    
    /**
     * @var string|null $viewTokenHash The viewTokenHash property
    */
    private ?string $viewTokenHash = null;
    
    /**
     * Instantiates a new MandateAgreementWithCustomerAndMandateAndSignedDocument and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MandateAgreementWithCustomerAndMandateAndSignedDocument {
        return new MandateAgreementWithCustomerAndMandateAndSignedDocument();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bic property value. The bic property
     * @return string|null
    */
    public function getBic(): ?string {
        return $this->bic;
    }

    /**
     * Gets the codeSentAt property value. The codeSentAt property
     * @return DateTime|null
    */
    public function getCodeSentAt(): ?DateTime {
        return $this->codeSentAt;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdById property value. The createdById property
     * @return string|null
    */
    public function getCreatedById(): ?string {
        return $this->createdById;
    }

    /**
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_customer|null
    */
    public function getCustomer(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_customer {
        return $this->customer;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the debtorEmail property value. The debtorEmail property
     * @return string|null
    */
    public function getDebtorEmail(): ?string {
        return $this->debtorEmail;
    }

    /**
     * Gets the debtorName property value. The debtorName property
     * @return string|null
    */
    public function getDebtorName(): ?string {
        return $this->debtorName;
    }

    /**
     * Gets the debtorPhone property value. The debtorPhone property
     * @return string|null
    */
    public function getDebtorPhone(): ?string {
        return $this->debtorPhone;
    }

    /**
     * Gets the documentSha256 property value. The documentSha256 property
     * @return string|null
    */
    public function getDocumentSha256(): ?string {
        return $this->documentSha256;
    }

    /**
     * Gets the expiresAt property value. The expiresAt property
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * Gets the expiryDayReminderSentAt property value. The expiryDayReminderSentAt property
     * @return DateTime|null
    */
    public function getExpiryDayReminderSentAt(): ?DateTime {
        return $this->expiryDayReminderSentAt;
    }

    /**
     * Gets the failureReason property value. The failureReason property
     * @return string|null
    */
    public function getFailureReason(): ?string {
        return $this->failureReason;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bic' => fn(ParseNode $n) => $o->setBic($n->getStringValue()),
            'codeSentAt' => fn(ParseNode $n) => $o->setCodeSentAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([MandateAgreementWithCustomerAndMandateAndSignedDocument_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'debtorEmail' => fn(ParseNode $n) => $o->setDebtorEmail($n->getStringValue()),
            'debtorName' => fn(ParseNode $n) => $o->setDebtorName($n->getStringValue()),
            'debtorPhone' => fn(ParseNode $n) => $o->setDebtorPhone($n->getStringValue()),
            'documentSha256' => fn(ParseNode $n) => $o->setDocumentSha256($n->getStringValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'expiryDayReminderSentAt' => fn(ParseNode $n) => $o->setExpiryDayReminderSentAt($n->getDateTimeValue()),
            'failureReason' => fn(ParseNode $n) => $o->setFailureReason($n->getStringValue()),
            'halfwayReminderSentAt' => fn(ParseNode $n) => $o->setHalfwayReminderSentAt($n->getDateTimeValue()),
            'iban' => fn(ParseNode $n) => $o->setIban($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'mandate' => fn(ParseNode $n) => $o->setMandate($n->getObjectValue([MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate::class, 'createFromDiscriminatorValue'])),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'reference' => fn(ParseNode $n) => $o->setReference($n->getStringValue()),
            'selectedMethod' => fn(ParseNode $n) => $o->setSelectedMethod($n->getEnumValue(MandateAgreementWithCustomerAndMandateAndSignedDocument_selectedMethod::class)),
            'setupPaymentId' => fn(ParseNode $n) => $o->setSetupPaymentId($n->getStringValue()),
            'signatureMethod' => fn(ParseNode $n) => $o->setSignatureMethod($n->getStringValue()),
            'signedAt' => fn(ParseNode $n) => $o->setSignedAt($n->getDateTimeValue()),
            'signedDocument' => fn(ParseNode $n) => $o->setSignedDocument($n->getObjectValue([MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument::class, 'createFromDiscriminatorValue'])),
            'signedDocumentId' => fn(ParseNode $n) => $o->setSignedDocumentId($n->getStringValue()),
            'signedOnDeviceById' => fn(ParseNode $n) => $o->setSignedOnDeviceById($n->getStringValue()),
            'signerIp' => fn(ParseNode $n) => $o->setSignerIp($n->getStringValue()),
            'signerUserAgent' => fn(ParseNode $n) => $o->setSignerUserAgent($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(MandateAgreementWithCustomerAndMandateAndSignedDocument_status::class)),
            'templateVersion' => fn(ParseNode $n) => $o->setTemplateVersion($n->getStringValue()),
            'twoDayReminderSentAt' => fn(ParseNode $n) => $o->setTwoDayReminderSentAt($n->getDateTimeValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'useForUtilityBills' => fn(ParseNode $n) => $o->setUseForUtilityBills($n->getBooleanValue()),
            'verificationCodeHash' => fn(ParseNode $n) => $o->setVerificationCodeHash($n->getStringValue()),
            'verificationTarget' => fn(ParseNode $n) => $o->setVerificationTarget($n->getStringValue()),
            'viewTokenHash' => fn(ParseNode $n) => $o->setViewTokenHash($n->getStringValue()),
        ];
    }

    /**
     * Gets the halfwayReminderSentAt property value. The halfwayReminderSentAt property
     * @return DateTime|null
    */
    public function getHalfwayReminderSentAt(): ?DateTime {
        return $this->halfwayReminderSentAt;
    }

    /**
     * Gets the iban property value. The iban property
     * @return string|null
    */
    public function getIban(): ?string {
        return $this->iban;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the locale property value. The locale property
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
    }

    /**
     * Gets the mandate property value. Only in the response when the request has `include=mandate`.
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate|null
    */
    public function getMandate(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate {
        return $this->mandate;
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return string|null
    */
    public function getMandateId(): ?string {
        return $this->mandateId;
    }

    /**
     * Gets the reference property value. The reference property
     * @return string|null
    */
    public function getReference(): ?string {
        return $this->reference;
    }

    /**
     * Gets the selectedMethod property value. The selectedMethod property
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_selectedMethod|null
    */
    public function getSelectedMethod(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_selectedMethod {
        return $this->selectedMethod;
    }

    /**
     * Gets the setupPaymentId property value. The setupPaymentId property
     * @return string|null
    */
    public function getSetupPaymentId(): ?string {
        return $this->setupPaymentId;
    }

    /**
     * Gets the signatureMethod property value. The signatureMethod property
     * @return string|null
    */
    public function getSignatureMethod(): ?string {
        return $this->signatureMethod;
    }

    /**
     * Gets the signedAt property value. The signedAt property
     * @return DateTime|null
    */
    public function getSignedAt(): ?DateTime {
        return $this->signedAt;
    }

    /**
     * Gets the signedDocument property value. Only in the response when the request has `include=signedDocument`.
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument|null
    */
    public function getSignedDocument(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument {
        return $this->signedDocument;
    }

    /**
     * Gets the signedDocumentId property value. The signedDocumentId property
     * @return string|null
    */
    public function getSignedDocumentId(): ?string {
        return $this->signedDocumentId;
    }

    /**
     * Gets the signedOnDeviceById property value. The signedOnDeviceById property
     * @return string|null
    */
    public function getSignedOnDeviceById(): ?string {
        return $this->signedOnDeviceById;
    }

    /**
     * Gets the signerIp property value. The signerIp property
     * @return string|null
    */
    public function getSignerIp(): ?string {
        return $this->signerIp;
    }

    /**
     * Gets the signerUserAgent property value. The signerUserAgent property
     * @return string|null
    */
    public function getSignerUserAgent(): ?string {
        return $this->signerUserAgent;
    }

    /**
     * Gets the status property value. The status property
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_status|null
    */
    public function getStatus(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_status {
        return $this->status;
    }

    /**
     * Gets the templateVersion property value. The templateVersion property
     * @return string|null
    */
    public function getTemplateVersion(): ?string {
        return $this->templateVersion;
    }

    /**
     * Gets the twoDayReminderSentAt property value. The twoDayReminderSentAt property
     * @return DateTime|null
    */
    public function getTwoDayReminderSentAt(): ?DateTime {
        return $this->twoDayReminderSentAt;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the useForUtilityBills property value. The useForUtilityBills property
     * @return bool|null
    */
    public function getUseForUtilityBills(): ?bool {
        return $this->useForUtilityBills;
    }

    /**
     * Gets the verificationCodeHash property value. The verificationCodeHash property
     * @return string|null
    */
    public function getVerificationCodeHash(): ?string {
        return $this->verificationCodeHash;
    }

    /**
     * Gets the verificationTarget property value. The verificationTarget property
     * @return string|null
    */
    public function getVerificationTarget(): ?string {
        return $this->verificationTarget;
    }

    /**
     * Gets the viewTokenHash property value. The viewTokenHash property
     * @return string|null
    */
    public function getViewTokenHash(): ?string {
        return $this->viewTokenHash;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('bic', $this->getBic());
        $writer->writeDateTimeValue('codeSentAt', $this->getCodeSentAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('debtorEmail', $this->getDebtorEmail());
        $writer->writeStringValue('debtorName', $this->getDebtorName());
        $writer->writeStringValue('debtorPhone', $this->getDebtorPhone());
        $writer->writeStringValue('documentSha256', $this->getDocumentSha256());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeDateTimeValue('expiryDayReminderSentAt', $this->getExpiryDayReminderSentAt());
        $writer->writeStringValue('failureReason', $this->getFailureReason());
        $writer->writeDateTimeValue('halfwayReminderSentAt', $this->getHalfwayReminderSentAt());
        $writer->writeStringValue('iban', $this->getIban());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeObjectValue('mandate', $this->getMandate());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeStringValue('reference', $this->getReference());
        $writer->writeEnumValue('selectedMethod', $this->getSelectedMethod());
        $writer->writeStringValue('setupPaymentId', $this->getSetupPaymentId());
        $writer->writeStringValue('signatureMethod', $this->getSignatureMethod());
        $writer->writeDateTimeValue('signedAt', $this->getSignedAt());
        $writer->writeObjectValue('signedDocument', $this->getSignedDocument());
        $writer->writeStringValue('signedDocumentId', $this->getSignedDocumentId());
        $writer->writeStringValue('signedOnDeviceById', $this->getSignedOnDeviceById());
        $writer->writeStringValue('signerIp', $this->getSignerIp());
        $writer->writeStringValue('signerUserAgent', $this->getSignerUserAgent());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('templateVersion', $this->getTemplateVersion());
        $writer->writeDateTimeValue('twoDayReminderSentAt', $this->getTwoDayReminderSentAt());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeBooleanValue('useForUtilityBills', $this->getUseForUtilityBills());
        $writer->writeStringValue('verificationCodeHash', $this->getVerificationCodeHash());
        $writer->writeStringValue('verificationTarget', $this->getVerificationTarget());
        $writer->writeStringValue('viewTokenHash', $this->getViewTokenHash());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the bic property value. The bic property
     * @param string|null $value Value to set for the bic property.
    */
    public function setBic(?string $value): void {
        $this->bic = $value;
    }

    /**
     * Sets the codeSentAt property value. The codeSentAt property
     * @param DateTime|null $value Value to set for the codeSentAt property.
    */
    public function setCodeSentAt(?DateTime $value): void {
        $this->codeSentAt = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdById property value. The createdById property
     * @param string|null $value Value to set for the createdById property.
    */
    public function setCreatedById(?string $value): void {
        $this->createdById = $value;
    }

    /**
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?MandateAgreementWithCustomerAndMandateAndSignedDocument_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the debtorEmail property value. The debtorEmail property
     * @param string|null $value Value to set for the debtorEmail property.
    */
    public function setDebtorEmail(?string $value): void {
        $this->debtorEmail = $value;
    }

    /**
     * Sets the debtorName property value. The debtorName property
     * @param string|null $value Value to set for the debtorName property.
    */
    public function setDebtorName(?string $value): void {
        $this->debtorName = $value;
    }

    /**
     * Sets the debtorPhone property value. The debtorPhone property
     * @param string|null $value Value to set for the debtorPhone property.
    */
    public function setDebtorPhone(?string $value): void {
        $this->debtorPhone = $value;
    }

    /**
     * Sets the documentSha256 property value. The documentSha256 property
     * @param string|null $value Value to set for the documentSha256 property.
    */
    public function setDocumentSha256(?string $value): void {
        $this->documentSha256 = $value;
    }

    /**
     * Sets the expiresAt property value. The expiresAt property
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the expiryDayReminderSentAt property value. The expiryDayReminderSentAt property
     * @param DateTime|null $value Value to set for the expiryDayReminderSentAt property.
    */
    public function setExpiryDayReminderSentAt(?DateTime $value): void {
        $this->expiryDayReminderSentAt = $value;
    }

    /**
     * Sets the failureReason property value. The failureReason property
     * @param string|null $value Value to set for the failureReason property.
    */
    public function setFailureReason(?string $value): void {
        $this->failureReason = $value;
    }

    /**
     * Sets the halfwayReminderSentAt property value. The halfwayReminderSentAt property
     * @param DateTime|null $value Value to set for the halfwayReminderSentAt property.
    */
    public function setHalfwayReminderSentAt(?DateTime $value): void {
        $this->halfwayReminderSentAt = $value;
    }

    /**
     * Sets the iban property value. The iban property
     * @param string|null $value Value to set for the iban property.
    */
    public function setIban(?string $value): void {
        $this->iban = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the mandate property value. Only in the response when the request has `include=mandate`.
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate|null $value Value to set for the mandate property.
    */
    public function setMandate(?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate $value): void {
        $this->mandate = $value;
    }

    /**
     * Sets the mandateId property value. The mandateId property
     * @param string|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?string $value): void {
        $this->mandateId = $value;
    }

    /**
     * Sets the reference property value. The reference property
     * @param string|null $value Value to set for the reference property.
    */
    public function setReference(?string $value): void {
        $this->reference = $value;
    }

    /**
     * Sets the selectedMethod property value. The selectedMethod property
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_selectedMethod|null $value Value to set for the selectedMethod property.
    */
    public function setSelectedMethod(?MandateAgreementWithCustomerAndMandateAndSignedDocument_selectedMethod $value): void {
        $this->selectedMethod = $value;
    }

    /**
     * Sets the setupPaymentId property value. The setupPaymentId property
     * @param string|null $value Value to set for the setupPaymentId property.
    */
    public function setSetupPaymentId(?string $value): void {
        $this->setupPaymentId = $value;
    }

    /**
     * Sets the signatureMethod property value. The signatureMethod property
     * @param string|null $value Value to set for the signatureMethod property.
    */
    public function setSignatureMethod(?string $value): void {
        $this->signatureMethod = $value;
    }

    /**
     * Sets the signedAt property value. The signedAt property
     * @param DateTime|null $value Value to set for the signedAt property.
    */
    public function setSignedAt(?DateTime $value): void {
        $this->signedAt = $value;
    }

    /**
     * Sets the signedDocument property value. Only in the response when the request has `include=signedDocument`.
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument|null $value Value to set for the signedDocument property.
    */
    public function setSignedDocument(?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument $value): void {
        $this->signedDocument = $value;
    }

    /**
     * Sets the signedDocumentId property value. The signedDocumentId property
     * @param string|null $value Value to set for the signedDocumentId property.
    */
    public function setSignedDocumentId(?string $value): void {
        $this->signedDocumentId = $value;
    }

    /**
     * Sets the signedOnDeviceById property value. The signedOnDeviceById property
     * @param string|null $value Value to set for the signedOnDeviceById property.
    */
    public function setSignedOnDeviceById(?string $value): void {
        $this->signedOnDeviceById = $value;
    }

    /**
     * Sets the signerIp property value. The signerIp property
     * @param string|null $value Value to set for the signerIp property.
    */
    public function setSignerIp(?string $value): void {
        $this->signerIp = $value;
    }

    /**
     * Sets the signerUserAgent property value. The signerUserAgent property
     * @param string|null $value Value to set for the signerUserAgent property.
    */
    public function setSignerUserAgent(?string $value): void {
        $this->signerUserAgent = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_status|null $value Value to set for the status property.
    */
    public function setStatus(?MandateAgreementWithCustomerAndMandateAndSignedDocument_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the templateVersion property value. The templateVersion property
     * @param string|null $value Value to set for the templateVersion property.
    */
    public function setTemplateVersion(?string $value): void {
        $this->templateVersion = $value;
    }

    /**
     * Sets the twoDayReminderSentAt property value. The twoDayReminderSentAt property
     * @param DateTime|null $value Value to set for the twoDayReminderSentAt property.
    */
    public function setTwoDayReminderSentAt(?DateTime $value): void {
        $this->twoDayReminderSentAt = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the useForUtilityBills property value. The useForUtilityBills property
     * @param bool|null $value Value to set for the useForUtilityBills property.
    */
    public function setUseForUtilityBills(?bool $value): void {
        $this->useForUtilityBills = $value;
    }

    /**
     * Sets the verificationCodeHash property value. The verificationCodeHash property
     * @param string|null $value Value to set for the verificationCodeHash property.
    */
    public function setVerificationCodeHash(?string $value): void {
        $this->verificationCodeHash = $value;
    }

    /**
     * Sets the verificationTarget property value. The verificationTarget property
     * @param string|null $value Value to set for the verificationTarget property.
    */
    public function setVerificationTarget(?string $value): void {
        $this->verificationTarget = $value;
    }

    /**
     * Sets the viewTokenHash property value. The viewTokenHash property
     * @param string|null $value Value to set for the viewTokenHash property.
    */
    public function setViewTokenHash(?string $value): void {
        $this->viewTokenHash = $value;
    }

    /**
     * Gets the creditorSnapshot property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCreditorSnapshot(): mixed {
        return $this->additionalData['creditorSnapshot'] ?? null;
    }

    /**
     * Sets the creditorSnapshot property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the creditorSnapshot property.
    */
    public function setCreditorSnapshot(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['creditorSnapshot'] = $value;
    }

    /**
     * Gets the debtorAddress property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getDebtorAddress(): mixed {
        return $this->additionalData['debtorAddress'] ?? null;
    }

    /**
     * Sets the debtorAddress property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the debtorAddress property.
    */
    public function setDebtorAddress(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['debtorAddress'] = $value;
    }

}
