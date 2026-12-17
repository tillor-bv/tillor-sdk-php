<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BankAccountTransactionWithPaymentAndPaymentReportAndTasks implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $accountId The accountId property
    */
    private ?string $accountId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $additionalInformation The additionalInformation property
    */
    private ?string $additionalInformation = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var string|null $bankTransactionCode The bankTransactionCode property
    */
    private ?string $bankTransactionCode = null;
    
    /**
     * @var string|null $cardReference The cardReference property
    */
    private ?string $cardReference = null;
    
    /**
     * @var string|null $cardReferenceType The cardReferenceType property
    */
    private ?string $cardReferenceType = null;
    
    /**
     * @var string|null $counterpartName The counterpartName property
    */
    private ?string $counterpartName = null;
    
    /**
     * @var string|null $counterpartReference The counterpartReference property
    */
    private ?string $counterpartReference = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $creditorId The creditorId property
    */
    private ?string $creditorId = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $digest The digest property
    */
    private ?string $digest = null;
    
    /**
     * @var string|null $endToEndId The endToEndId property
    */
    private ?string $endToEndId = null;
    
    /**
     * @var DateTime|null $executionDate The executionDate property
    */
    private ?DateTime $executionDate = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var float|null $fee The fee property
    */
    private ?float $fee = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $internalReference The internalReference property
    */
    private ?string $internalReference = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var BankAccountTransactionWithPaymentAndPaymentReportAndTasks_payment|null $payment Only in the response when the request has `include=payment`.
    */
    private ?BankAccountTransactionWithPaymentAndPaymentReportAndTasks_payment $payment = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var BankAccountTransactionWithPaymentAndPaymentReportAndTasks_paymentReport|null $paymentReport Only in the response when the request has `include=paymentReport`.
    */
    private ?BankAccountTransactionWithPaymentAndPaymentReportAndTasks_paymentReport $paymentReport = null;
    
    /**
     * @var string|null $paymentReportId The paymentReportId property
    */
    private ?string $paymentReportId = null;
    
    /**
     * @var string|null $proprietaryBankTransactionCode The proprietaryBankTransactionCode property
    */
    private ?string $proprietaryBankTransactionCode = null;
    
    /**
     * @var string|null $purposeCode The purposeCode property
    */
    private ?string $purposeCode = null;
    
    /**
     * @var string|null $remittanceInformation The remittanceInformation property
    */
    private ?string $remittanceInformation = null;
    
    /**
     * @var string|null $remittanceInformationType The remittanceInformationType property
    */
    private ?string $remittanceInformationType = null;
    
    /**
     * @var array<Task>|null $tasks Only in the response when the request has `include=tasks`.
    */
    private ?array $tasks = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var DateTime|null $valueDate The valueDate property
    */
    private ?DateTime $valueDate = null;
    
    /**
     * Instantiates a new BankAccountTransactionWithPaymentAndPaymentReportAndTasks and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BankAccountTransactionWithPaymentAndPaymentReportAndTasks
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BankAccountTransactionWithPaymentAndPaymentReportAndTasks {
        return new BankAccountTransactionWithPaymentAndPaymentReportAndTasks();
    }

    /**
     * Gets the accountId property value. The accountId property
     * @return string|null
    */
    public function getAccountId(): ?string {
        return $this->accountId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the additionalInformation property value. The additionalInformation property
     * @return string|null
    */
    public function getAdditionalInformation(): ?string {
        return $this->additionalInformation;
    }

    /**
     * Gets the amount property value. The amount property
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the bankTransactionCode property value. The bankTransactionCode property
     * @return string|null
    */
    public function getBankTransactionCode(): ?string {
        return $this->bankTransactionCode;
    }

    /**
     * Gets the cardReference property value. The cardReference property
     * @return string|null
    */
    public function getCardReference(): ?string {
        return $this->cardReference;
    }

    /**
     * Gets the cardReferenceType property value. The cardReferenceType property
     * @return string|null
    */
    public function getCardReferenceType(): ?string {
        return $this->cardReferenceType;
    }

    /**
     * Gets the counterpartName property value. The counterpartName property
     * @return string|null
    */
    public function getCounterpartName(): ?string {
        return $this->counterpartName;
    }

    /**
     * Gets the counterpartReference property value. The counterpartReference property
     * @return string|null
    */
    public function getCounterpartReference(): ?string {
        return $this->counterpartReference;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the creditorId property value. The creditorId property
     * @return string|null
    */
    public function getCreditorId(): ?string {
        return $this->creditorId;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the digest property value. The digest property
     * @return string|null
    */
    public function getDigest(): ?string {
        return $this->digest;
    }

    /**
     * Gets the endToEndId property value. The endToEndId property
     * @return string|null
    */
    public function getEndToEndId(): ?string {
        return $this->endToEndId;
    }

    /**
     * Gets the executionDate property value. The executionDate property
     * @return DateTime|null
    */
    public function getExecutionDate(): ?DateTime {
        return $this->executionDate;
    }

    /**
     * Gets the externalId property value. The externalId property
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * Gets the fee property value. The fee property
     * @return float|null
    */
    public function getFee(): ?float {
        return $this->fee;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accountId' => fn(ParseNode $n) => $o->setAccountId($n->getStringValue()),
            'additionalInformation' => fn(ParseNode $n) => $o->setAdditionalInformation($n->getStringValue()),
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'bankTransactionCode' => fn(ParseNode $n) => $o->setBankTransactionCode($n->getStringValue()),
            'cardReference' => fn(ParseNode $n) => $o->setCardReference($n->getStringValue()),
            'cardReferenceType' => fn(ParseNode $n) => $o->setCardReferenceType($n->getStringValue()),
            'counterpartName' => fn(ParseNode $n) => $o->setCounterpartName($n->getStringValue()),
            'counterpartReference' => fn(ParseNode $n) => $o->setCounterpartReference($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'creditorId' => fn(ParseNode $n) => $o->setCreditorId($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'digest' => fn(ParseNode $n) => $o->setDigest($n->getStringValue()),
            'endToEndId' => fn(ParseNode $n) => $o->setEndToEndId($n->getStringValue()),
            'executionDate' => fn(ParseNode $n) => $o->setExecutionDate($n->getDateTimeValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'fee' => fn(ParseNode $n) => $o->setFee($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'internalReference' => fn(ParseNode $n) => $o->setInternalReference($n->getStringValue()),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([BankAccountTransactionWithPaymentAndPaymentReportAndTasks_payment::class, 'createFromDiscriminatorValue'])),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'paymentReport' => fn(ParseNode $n) => $o->setPaymentReport($n->getObjectValue([BankAccountTransactionWithPaymentAndPaymentReportAndTasks_paymentReport::class, 'createFromDiscriminatorValue'])),
            'paymentReportId' => fn(ParseNode $n) => $o->setPaymentReportId($n->getStringValue()),
            'proprietaryBankTransactionCode' => fn(ParseNode $n) => $o->setProprietaryBankTransactionCode($n->getStringValue()),
            'purposeCode' => fn(ParseNode $n) => $o->setPurposeCode($n->getStringValue()),
            'remittanceInformation' => fn(ParseNode $n) => $o->setRemittanceInformation($n->getStringValue()),
            'remittanceInformationType' => fn(ParseNode $n) => $o->setRemittanceInformationType($n->getStringValue()),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'valueDate' => fn(ParseNode $n) => $o->setValueDate($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the internalReference property value. The internalReference property
     * @return string|null
    */
    public function getInternalReference(): ?string {
        return $this->internalReference;
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return string|null
    */
    public function getMandateId(): ?string {
        return $this->mandateId;
    }

    /**
     * Gets the payment property value. Only in the response when the request has `include=payment`.
     * @return BankAccountTransactionWithPaymentAndPaymentReportAndTasks_payment|null
    */
    public function getPayment(): ?BankAccountTransactionWithPaymentAndPaymentReportAndTasks_payment {
        return $this->payment;
    }

    /**
     * Gets the paymentId property value. The paymentId property
     * @return string|null
    */
    public function getPaymentId(): ?string {
        return $this->paymentId;
    }

    /**
     * Gets the paymentReport property value. Only in the response when the request has `include=paymentReport`.
     * @return BankAccountTransactionWithPaymentAndPaymentReportAndTasks_paymentReport|null
    */
    public function getPaymentReport(): ?BankAccountTransactionWithPaymentAndPaymentReportAndTasks_paymentReport {
        return $this->paymentReport;
    }

    /**
     * Gets the paymentReportId property value. The paymentReportId property
     * @return string|null
    */
    public function getPaymentReportId(): ?string {
        return $this->paymentReportId;
    }

    /**
     * Gets the proprietaryBankTransactionCode property value. The proprietaryBankTransactionCode property
     * @return string|null
    */
    public function getProprietaryBankTransactionCode(): ?string {
        return $this->proprietaryBankTransactionCode;
    }

    /**
     * Gets the purposeCode property value. The purposeCode property
     * @return string|null
    */
    public function getPurposeCode(): ?string {
        return $this->purposeCode;
    }

    /**
     * Gets the remittanceInformation property value. The remittanceInformation property
     * @return string|null
    */
    public function getRemittanceInformation(): ?string {
        return $this->remittanceInformation;
    }

    /**
     * Gets the remittanceInformationType property value. The remittanceInformationType property
     * @return string|null
    */
    public function getRemittanceInformationType(): ?string {
        return $this->remittanceInformationType;
    }

    /**
     * Gets the tasks property value. Only in the response when the request has `include=tasks`.
     * @return array<Task>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the valueDate property value. The valueDate property
     * @return DateTime|null
    */
    public function getValueDate(): ?DateTime {
        return $this->valueDate;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('accountId', $this->getAccountId());
        $writer->writeStringValue('additionalInformation', $this->getAdditionalInformation());
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('bankTransactionCode', $this->getBankTransactionCode());
        $writer->writeStringValue('cardReference', $this->getCardReference());
        $writer->writeStringValue('cardReferenceType', $this->getCardReferenceType());
        $writer->writeStringValue('counterpartName', $this->getCounterpartName());
        $writer->writeStringValue('counterpartReference', $this->getCounterpartReference());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('creditorId', $this->getCreditorId());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('digest', $this->getDigest());
        $writer->writeStringValue('endToEndId', $this->getEndToEndId());
        $writer->writeDateTimeValue('executionDate', $this->getExecutionDate());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeFloatValue('fee', $this->getFee());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('internalReference', $this->getInternalReference());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeObjectValue('paymentReport', $this->getPaymentReport());
        $writer->writeStringValue('paymentReportId', $this->getPaymentReportId());
        $writer->writeStringValue('proprietaryBankTransactionCode', $this->getProprietaryBankTransactionCode());
        $writer->writeStringValue('purposeCode', $this->getPurposeCode());
        $writer->writeStringValue('remittanceInformation', $this->getRemittanceInformation());
        $writer->writeStringValue('remittanceInformationType', $this->getRemittanceInformationType());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeDateTimeValue('valueDate', $this->getValueDate());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accountId property value. The accountId property
     * @param string|null $value Value to set for the accountId property.
    */
    public function setAccountId(?string $value): void {
        $this->accountId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the additionalInformation property value. The additionalInformation property
     * @param string|null $value Value to set for the additionalInformation property.
    */
    public function setAdditionalInformation(?string $value): void {
        $this->additionalInformation = $value;
    }

    /**
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the bankTransactionCode property value. The bankTransactionCode property
     * @param string|null $value Value to set for the bankTransactionCode property.
    */
    public function setBankTransactionCode(?string $value): void {
        $this->bankTransactionCode = $value;
    }

    /**
     * Sets the cardReference property value. The cardReference property
     * @param string|null $value Value to set for the cardReference property.
    */
    public function setCardReference(?string $value): void {
        $this->cardReference = $value;
    }

    /**
     * Sets the cardReferenceType property value. The cardReferenceType property
     * @param string|null $value Value to set for the cardReferenceType property.
    */
    public function setCardReferenceType(?string $value): void {
        $this->cardReferenceType = $value;
    }

    /**
     * Sets the counterpartName property value. The counterpartName property
     * @param string|null $value Value to set for the counterpartName property.
    */
    public function setCounterpartName(?string $value): void {
        $this->counterpartName = $value;
    }

    /**
     * Sets the counterpartReference property value. The counterpartReference property
     * @param string|null $value Value to set for the counterpartReference property.
    */
    public function setCounterpartReference(?string $value): void {
        $this->counterpartReference = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the creditorId property value. The creditorId property
     * @param string|null $value Value to set for the creditorId property.
    */
    public function setCreditorId(?string $value): void {
        $this->creditorId = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the digest property value. The digest property
     * @param string|null $value Value to set for the digest property.
    */
    public function setDigest(?string $value): void {
        $this->digest = $value;
    }

    /**
     * Sets the endToEndId property value. The endToEndId property
     * @param string|null $value Value to set for the endToEndId property.
    */
    public function setEndToEndId(?string $value): void {
        $this->endToEndId = $value;
    }

    /**
     * Sets the executionDate property value. The executionDate property
     * @param DateTime|null $value Value to set for the executionDate property.
    */
    public function setExecutionDate(?DateTime $value): void {
        $this->executionDate = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the fee property value. The fee property
     * @param float|null $value Value to set for the fee property.
    */
    public function setFee(?float $value): void {
        $this->fee = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the internalReference property value. The internalReference property
     * @param string|null $value Value to set for the internalReference property.
    */
    public function setInternalReference(?string $value): void {
        $this->internalReference = $value;
    }

    /**
     * Sets the mandateId property value. The mandateId property
     * @param string|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?string $value): void {
        $this->mandateId = $value;
    }

    /**
     * Sets the payment property value. Only in the response when the request has `include=payment`.
     * @param BankAccountTransactionWithPaymentAndPaymentReportAndTasks_payment|null $value Value to set for the payment property.
    */
    public function setPayment(?BankAccountTransactionWithPaymentAndPaymentReportAndTasks_payment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the paymentId property value. The paymentId property
     * @param string|null $value Value to set for the paymentId property.
    */
    public function setPaymentId(?string $value): void {
        $this->paymentId = $value;
    }

    /**
     * Sets the paymentReport property value. Only in the response when the request has `include=paymentReport`.
     * @param BankAccountTransactionWithPaymentAndPaymentReportAndTasks_paymentReport|null $value Value to set for the paymentReport property.
    */
    public function setPaymentReport(?BankAccountTransactionWithPaymentAndPaymentReportAndTasks_paymentReport $value): void {
        $this->paymentReport = $value;
    }

    /**
     * Sets the paymentReportId property value. The paymentReportId property
     * @param string|null $value Value to set for the paymentReportId property.
    */
    public function setPaymentReportId(?string $value): void {
        $this->paymentReportId = $value;
    }

    /**
     * Sets the proprietaryBankTransactionCode property value. The proprietaryBankTransactionCode property
     * @param string|null $value Value to set for the proprietaryBankTransactionCode property.
    */
    public function setProprietaryBankTransactionCode(?string $value): void {
        $this->proprietaryBankTransactionCode = $value;
    }

    /**
     * Sets the purposeCode property value. The purposeCode property
     * @param string|null $value Value to set for the purposeCode property.
    */
    public function setPurposeCode(?string $value): void {
        $this->purposeCode = $value;
    }

    /**
     * Sets the remittanceInformation property value. The remittanceInformation property
     * @param string|null $value Value to set for the remittanceInformation property.
    */
    public function setRemittanceInformation(?string $value): void {
        $this->remittanceInformation = $value;
    }

    /**
     * Sets the remittanceInformationType property value. The remittanceInformationType property
     * @param string|null $value Value to set for the remittanceInformationType property.
    */
    public function setRemittanceInformationType(?string $value): void {
        $this->remittanceInformationType = $value;
    }

    /**
     * Sets the tasks property value. Only in the response when the request has `include=tasks`.
     * @param array<Task>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the valueDate property value. The valueDate property
     * @param DateTime|null $value Value to set for the valueDate property.
    */
    public function setValueDate(?DateTime $value): void {
        $this->valueDate = $value;
    }

    /**
     * Gets the rawData property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getRawData(): mixed {
        return $this->additionalData['rawData'] ?? null;
    }

    /**
     * Sets the rawData property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the rawData property.
    */
    public function setRawData(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['rawData'] = $value;
    }

}
