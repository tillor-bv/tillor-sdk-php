<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ReservationGroupWithInvoiceAndLeadCustomerAndReservations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice|null $invoice The invoice property
    */
    private ?ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice $invoice = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var Customer|null $leadCustomer The leadCustomer property
    */
    private ?Customer $leadCustomer = null;
    
    /**
     * @var string|null $leadCustomerId The leadCustomerId property
    */
    private ?string $leadCustomerId = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var array<ReservationWithRelationsForReservationGroupReservations>|null $reservations The reservations property
    */
    private ?array $reservations = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new ReservationGroupWithInvoiceAndLeadCustomerAndReservations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationGroupWithInvoiceAndLeadCustomerAndReservations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationGroupWithInvoiceAndLeadCustomerAndReservations {
        return new ReservationGroupWithInvoiceAndLeadCustomerAndReservations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'leadCustomer' => fn(ParseNode $n) => $o->setLeadCustomer($n->getObjectValue([Customer::class, 'createFromDiscriminatorValue'])),
            'leadCustomerId' => fn(ParseNode $n) => $o->setLeadCustomerId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'reservations' => fn(ParseNode $n) => $o->setReservations($n->getCollectionOfObjectValues([ReservationWithRelationsForReservationGroupReservations::class, 'createFromDiscriminatorValue'])),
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
     * Gets the invoice property value. The invoice property
     * @return ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice|null
    */
    public function getInvoice(): ?ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice {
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
     * Gets the leadCustomer property value. The leadCustomer property
     * @return Customer|null
    */
    public function getLeadCustomer(): ?Customer {
        return $this->leadCustomer;
    }

    /**
     * Gets the leadCustomerId property value. The leadCustomerId property
     * @return string|null
    */
    public function getLeadCustomerId(): ?string {
        return $this->leadCustomerId;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the reservations property value. The reservations property
     * @return array<ReservationWithRelationsForReservationGroupReservations>|null
    */
    public function getReservations(): ?array {
        return $this->reservations;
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
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeObjectValue('leadCustomer', $this->getLeadCustomer());
        $writer->writeStringValue('leadCustomerId', $this->getLeadCustomerId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeCollectionOfObjectValues('reservations', $this->getReservations());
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoice property value. The invoice property
     * @param ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice $value): void {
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
     * Sets the leadCustomer property value. The leadCustomer property
     * @param Customer|null $value Value to set for the leadCustomer property.
    */
    public function setLeadCustomer(?Customer $value): void {
        $this->leadCustomer = $value;
    }

    /**
     * Sets the leadCustomerId property value. The leadCustomerId property
     * @param string|null $value Value to set for the leadCustomerId property.
    */
    public function setLeadCustomerId(?string $value): void {
        $this->leadCustomerId = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the reservations property value. The reservations property
     * @param array<ReservationWithRelationsForReservationGroupReservations>|null $value Value to set for the reservations property.
    */
    public function setReservations(?array $value): void {
        $this->reservations = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
