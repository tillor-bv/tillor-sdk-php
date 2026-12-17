<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PaymentReportWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<BankAccountTransaction>|null $bankAccountTransactions Only in the response when the request has `include=bankAccountTransactions`.
    */
    private ?array $bankAccountTransactions = null;
    
    /**
     * @var array<Comment>|null $comments Only in the response when the request has `include=comments`.
    */
    private ?array $comments = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $mollieSettlementId The mollieSettlementId property
    */
    private ?string $mollieSettlementId = null;
    
    /**
     * @var float|null $paymentCount The paymentCount property
    */
    private ?float $paymentCount = null;
    
    /**
     * @var array<Payment>|null $payments Only in the response when the request has `include=payments`.
    */
    private ?array $payments = null;
    
    /**
     * @var array<PrintQueueJob>|null $printQueueJobs Only in the response when the request has `include=printQueueJobs`.
    */
    private ?array $printQueueJobs = null;
    
    /**
     * @var DateTime|null $reportDate The reportDate property
    */
    private ?DateTime $reportDate = null;
    
    /**
     * @var PaymentReportWithRelations_status|null $status The status property
    */
    private ?PaymentReportWithRelations_status $status = null;
    
    /**
     * @var float|null $totalAmount The totalAmount property
    */
    private ?float $totalAmount = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new PaymentReportWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PaymentReportWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PaymentReportWithRelations {
        return new PaymentReportWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bankAccountTransactions property value. Only in the response when the request has `include=bankAccountTransactions`.
     * @return array<BankAccountTransaction>|null
    */
    public function getBankAccountTransactions(): ?array {
        return $this->bankAccountTransactions;
    }

    /**
     * Gets the comments property value. Only in the response when the request has `include=comments`.
     * @return array<Comment>|null
    */
    public function getComments(): ?array {
        return $this->comments;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the displayId property value. The displayId property
     * @return string|null
    */
    public function getDisplayId(): ?string {
        return $this->displayId;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bankAccountTransactions' => fn(ParseNode $n) => $o->setBankAccountTransactions($n->getCollectionOfObjectValues([BankAccountTransaction::class, 'createFromDiscriminatorValue'])),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getCollectionOfObjectValues([Comment::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'mollieSettlementId' => fn(ParseNode $n) => $o->setMollieSettlementId($n->getStringValue()),
            'paymentCount' => fn(ParseNode $n) => $o->setPaymentCount($n->getFloatValue()),
            'payments' => fn(ParseNode $n) => $o->setPayments($n->getCollectionOfObjectValues([Payment::class, 'createFromDiscriminatorValue'])),
            'printQueueJobs' => fn(ParseNode $n) => $o->setPrintQueueJobs($n->getCollectionOfObjectValues([PrintQueueJob::class, 'createFromDiscriminatorValue'])),
            'reportDate' => fn(ParseNode $n) => $o->setReportDate($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PaymentReportWithRelations_status::class)),
            'totalAmount' => fn(ParseNode $n) => $o->setTotalAmount($n->getFloatValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the mollieSettlementId property value. The mollieSettlementId property
     * @return string|null
    */
    public function getMollieSettlementId(): ?string {
        return $this->mollieSettlementId;
    }

    /**
     * Gets the paymentCount property value. The paymentCount property
     * @return float|null
    */
    public function getPaymentCount(): ?float {
        return $this->paymentCount;
    }

    /**
     * Gets the payments property value. Only in the response when the request has `include=payments`.
     * @return array<Payment>|null
    */
    public function getPayments(): ?array {
        return $this->payments;
    }

    /**
     * Gets the printQueueJobs property value. Only in the response when the request has `include=printQueueJobs`.
     * @return array<PrintQueueJob>|null
    */
    public function getPrintQueueJobs(): ?array {
        return $this->printQueueJobs;
    }

    /**
     * Gets the reportDate property value. The reportDate property
     * @return DateTime|null
    */
    public function getReportDate(): ?DateTime {
        return $this->reportDate;
    }

    /**
     * Gets the status property value. The status property
     * @return PaymentReportWithRelations_status|null
    */
    public function getStatus(): ?PaymentReportWithRelations_status {
        return $this->status;
    }

    /**
     * Gets the totalAmount property value. The totalAmount property
     * @return float|null
    */
    public function getTotalAmount(): ?float {
        return $this->totalAmount;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('bankAccountTransactions', $this->getBankAccountTransactions());
        $writer->writeCollectionOfObjectValues('comments', $this->getComments());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('mollieSettlementId', $this->getMollieSettlementId());
        $writer->writeFloatValue('paymentCount', $this->getPaymentCount());
        $writer->writeCollectionOfObjectValues('payments', $this->getPayments());
        $writer->writeCollectionOfObjectValues('printQueueJobs', $this->getPrintQueueJobs());
        $writer->writeDateTimeValue('reportDate', $this->getReportDate());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeFloatValue('totalAmount', $this->getTotalAmount());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the bankAccountTransactions property value. Only in the response when the request has `include=bankAccountTransactions`.
     * @param array<BankAccountTransaction>|null $value Value to set for the bankAccountTransactions property.
    */
    public function setBankAccountTransactions(?array $value): void {
        $this->bankAccountTransactions = $value;
    }

    /**
     * Sets the comments property value. Only in the response when the request has `include=comments`.
     * @param array<Comment>|null $value Value to set for the comments property.
    */
    public function setComments(?array $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the displayId property value. The displayId property
     * @param string|null $value Value to set for the displayId property.
    */
    public function setDisplayId(?string $value): void {
        $this->displayId = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the mollieSettlementId property value. The mollieSettlementId property
     * @param string|null $value Value to set for the mollieSettlementId property.
    */
    public function setMollieSettlementId(?string $value): void {
        $this->mollieSettlementId = $value;
    }

    /**
     * Sets the paymentCount property value. The paymentCount property
     * @param float|null $value Value to set for the paymentCount property.
    */
    public function setPaymentCount(?float $value): void {
        $this->paymentCount = $value;
    }

    /**
     * Sets the payments property value. Only in the response when the request has `include=payments`.
     * @param array<Payment>|null $value Value to set for the payments property.
    */
    public function setPayments(?array $value): void {
        $this->payments = $value;
    }

    /**
     * Sets the printQueueJobs property value. Only in the response when the request has `include=printQueueJobs`.
     * @param array<PrintQueueJob>|null $value Value to set for the printQueueJobs property.
    */
    public function setPrintQueueJobs(?array $value): void {
        $this->printQueueJobs = $value;
    }

    /**
     * Sets the reportDate property value. The reportDate property
     * @param DateTime|null $value Value to set for the reportDate property.
    */
    public function setReportDate(?DateTime $value): void {
        $this->reportDate = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PaymentReportWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?PaymentReportWithRelations_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the totalAmount property value. The totalAmount property
     * @param float|null $value Value to set for the totalAmount property.
    */
    public function setTotalAmount(?float $value): void {
        $this->totalAmount = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the metadata property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getMetadata(): mixed {
        return $this->additionalData['metadata'] ?? null;
    }

    /**
     * Sets the metadata property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the metadata property.
    */
    public function setMetadata(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['metadata'] = $value;
    }

    /**
     * Gets the mollieSettlement property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getMollieSettlement(): mixed {
        return $this->additionalData['mollieSettlement'] ?? null;
    }

    /**
     * Sets the mollieSettlement property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the mollieSettlement property.
    */
    public function setMollieSettlement(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['mollieSettlement'] = $value;
    }

}
