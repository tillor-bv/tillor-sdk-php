<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PaymentGroupWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $assignedAt The assignedAt property
    */
    private ?DateTime $assignedAt = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var PaymentGroupWithRelations_invoice|null $invoice Only in the response when the request has `include=invoice`.
    */
    private ?PaymentGroupWithRelations_invoice $invoice = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $paymentCount The paymentCount property
    */
    private ?float $paymentCount = null;
    
    /**
     * @var array<Payment>|null $payments Only in the response when the request has `include=payments`.
    */
    private ?array $payments = null;
    
    /**
     * @var PaymentGroupWithRelations_status|null $status The status property
    */
    private ?PaymentGroupWithRelations_status $status = null;
    
    /**
     * @var float|null $totalAmount The totalAmount property
    */
    private ?float $totalAmount = null;
    
    /**
     * @var float|null $totalAmountRemaining The totalAmountRemaining property
    */
    private ?float $totalAmountRemaining = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new PaymentGroupWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PaymentGroupWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PaymentGroupWithRelations {
        return new PaymentGroupWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the assignedAt property value. The assignedAt property
     * @return DateTime|null
    */
    public function getAssignedAt(): ?DateTime {
        return $this->assignedAt;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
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
            'assignedAt' => fn(ParseNode $n) => $o->setAssignedAt($n->getDateTimeValue()),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([PaymentGroupWithRelations_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'paymentCount' => fn(ParseNode $n) => $o->setPaymentCount($n->getFloatValue()),
            'payments' => fn(ParseNode $n) => $o->setPayments($n->getCollectionOfObjectValues([Payment::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PaymentGroupWithRelations_status::class)),
            'totalAmount' => fn(ParseNode $n) => $o->setTotalAmount($n->getFloatValue()),
            'totalAmountRemaining' => fn(ParseNode $n) => $o->setTotalAmountRemaining($n->getFloatValue()),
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
     * Gets the invoice property value. Only in the response when the request has `include=invoice`.
     * @return PaymentGroupWithRelations_invoice|null
    */
    public function getInvoice(): ?PaymentGroupWithRelations_invoice {
        return $this->invoice;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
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
     * Gets the status property value. The status property
     * @return PaymentGroupWithRelations_status|null
    */
    public function getStatus(): ?PaymentGroupWithRelations_status {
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
     * Gets the totalAmountRemaining property value. The totalAmountRemaining property
     * @return float|null
    */
    public function getTotalAmountRemaining(): ?float {
        return $this->totalAmountRemaining;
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
        $writer->writeDateTimeValue('assignedAt', $this->getAssignedAt());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('paymentCount', $this->getPaymentCount());
        $writer->writeCollectionOfObjectValues('payments', $this->getPayments());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeFloatValue('totalAmount', $this->getTotalAmount());
        $writer->writeFloatValue('totalAmountRemaining', $this->getTotalAmountRemaining());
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
     * Sets the assignedAt property value. The assignedAt property
     * @param DateTime|null $value Value to set for the assignedAt property.
    */
    public function setAssignedAt(?DateTime $value): void {
        $this->assignedAt = $value;
    }

    /**
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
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
     * Sets the invoice property value. Only in the response when the request has `include=invoice`.
     * @param PaymentGroupWithRelations_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?PaymentGroupWithRelations_invoice $value): void {
        $this->invoice = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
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
     * Sets the status property value. The status property
     * @param PaymentGroupWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?PaymentGroupWithRelations_status $value): void {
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
     * Sets the totalAmountRemaining property value. The totalAmountRemaining property
     * @param float|null $value Value to set for the totalAmountRemaining property.
    */
    public function setTotalAmountRemaining(?float $value): void {
        $this->totalAmountRemaining = $value;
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

}
