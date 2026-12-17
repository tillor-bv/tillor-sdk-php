<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\Batches;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\MeterReading;

class Batches implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $closed The closed property
    */
    private ?bool $closed = null;
    
    /**
     * @var float|null $consumption The consumption property
    */
    private ?float $consumption = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var Batches_customer|null $customer The customer property
    */
    private ?Batches_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var Batches_endReading|null $endReading The endReading property
    */
    private ?Batches_endReading $endReading = null;
    
    /**
     * @var string|null $endReadingId The endReadingId property
    */
    private ?string $endReadingId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var Batches_invoice|null $invoice The invoice property
    */
    private ?Batches_invoice $invoice = null;
    
    /**
     * @var bool|null $invoiced The invoiced property
    */
    private ?bool $invoiced = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var MeterReading|null $startReading The startReading property
    */
    private ?MeterReading $startReading = null;
    
    /**
     * @var string|null $startReadingId The startReadingId property
    */
    private ?string $startReadingId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new Batches and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Batches
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Batches {
        return new Batches();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the closed property value. The closed property
     * @return bool|null
    */
    public function getClosed(): ?bool {
        return $this->closed;
    }

    /**
     * Gets the consumption property value. The consumption property
     * @return float|null
    */
    public function getConsumption(): ?float {
        return $this->consumption;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customer property value. The customer property
     * @return Batches_customer|null
    */
    public function getCustomer(): ?Batches_customer {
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
     * Gets the endReading property value. The endReading property
     * @return Batches_endReading|null
    */
    public function getEndReading(): ?Batches_endReading {
        return $this->endReading;
    }

    /**
     * Gets the endReadingId property value. The endReadingId property
     * @return string|null
    */
    public function getEndReadingId(): ?string {
        return $this->endReadingId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'closed' => fn(ParseNode $n) => $o->setClosed($n->getBooleanValue()),
            'consumption' => fn(ParseNode $n) => $o->setConsumption($n->getFloatValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([Batches_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'endReading' => fn(ParseNode $n) => $o->setEndReading($n->getObjectValue([Batches_endReading::class, 'createFromDiscriminatorValue'])),
            'endReadingId' => fn(ParseNode $n) => $o->setEndReadingId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([Batches_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'invoiced' => fn(ParseNode $n) => $o->setInvoiced($n->getBooleanValue()),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'startReading' => fn(ParseNode $n) => $o->setStartReading($n->getObjectValue([MeterReading::class, 'createFromDiscriminatorValue'])),
            'startReadingId' => fn(ParseNode $n) => $o->setStartReadingId($n->getStringValue()),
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
     * @return Batches_invoice|null
    */
    public function getInvoice(): ?Batches_invoice {
        return $this->invoice;
    }

    /**
     * Gets the invoiced property value. The invoiced property
     * @return bool|null
    */
    public function getInvoiced(): ?bool {
        return $this->invoiced;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the meterId property value. The meterId property
     * @return string|null
    */
    public function getMeterId(): ?string {
        return $this->meterId;
    }

    /**
     * Gets the startReading property value. The startReading property
     * @return MeterReading|null
    */
    public function getStartReading(): ?MeterReading {
        return $this->startReading;
    }

    /**
     * Gets the startReadingId property value. The startReadingId property
     * @return string|null
    */
    public function getStartReadingId(): ?string {
        return $this->startReadingId;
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
        $writer->writeBooleanValue('closed', $this->getClosed());
        $writer->writeFloatValue('consumption', $this->getConsumption());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeObjectValue('endReading', $this->getEndReading());
        $writer->writeStringValue('endReadingId', $this->getEndReadingId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeBooleanValue('invoiced', $this->getInvoiced());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeObjectValue('startReading', $this->getStartReading());
        $writer->writeStringValue('startReadingId', $this->getStartReadingId());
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
     * Sets the closed property value. The closed property
     * @param bool|null $value Value to set for the closed property.
    */
    public function setClosed(?bool $value): void {
        $this->closed = $value;
    }

    /**
     * Sets the consumption property value. The consumption property
     * @param float|null $value Value to set for the consumption property.
    */
    public function setConsumption(?float $value): void {
        $this->consumption = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customer property value. The customer property
     * @param Batches_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?Batches_customer $value): void {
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
     * Sets the endReading property value. The endReading property
     * @param Batches_endReading|null $value Value to set for the endReading property.
    */
    public function setEndReading(?Batches_endReading $value): void {
        $this->endReading = $value;
    }

    /**
     * Sets the endReadingId property value. The endReadingId property
     * @param string|null $value Value to set for the endReadingId property.
    */
    public function setEndReadingId(?string $value): void {
        $this->endReadingId = $value;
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
     * @param Batches_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?Batches_invoice $value): void {
        $this->invoice = $value;
    }

    /**
     * Sets the invoiced property value. The invoiced property
     * @param bool|null $value Value to set for the invoiced property.
    */
    public function setInvoiced(?bool $value): void {
        $this->invoiced = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the meterId property value. The meterId property
     * @param string|null $value Value to set for the meterId property.
    */
    public function setMeterId(?string $value): void {
        $this->meterId = $value;
    }

    /**
     * Sets the startReading property value. The startReading property
     * @param MeterReading|null $value Value to set for the startReading property.
    */
    public function setStartReading(?MeterReading $value): void {
        $this->startReading = $value;
    }

    /**
     * Sets the startReadingId property value. The startReadingId property
     * @param string|null $value Value to set for the startReadingId property.
    */
    public function setStartReadingId(?string $value): void {
        $this->startReadingId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
