<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ClosedConsumptionBatch implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $closedAt The closedAt property
    */
    private ?DateTime $closedAt = null;
    
    /**
     * @var float|null $consumption The consumption property
    */
    private ?float $consumption = null;
    
    /**
     * @var DateTime|null $fromDate The fromDate property
    */
    private ?DateTime $fromDate = null;
    
    /**
     * @var float|null $fromValue The fromValue property
    */
    private ?float $fromValue = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $invoiceDisplayId The invoiceDisplayId property
    */
    private ?string $invoiceDisplayId = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var string|null $meterName The meterName property
    */
    private ?string $meterName = null;
    
    /**
     * @var ClosedConsumptionBatch_meterProvider|null $meterProvider The meterProvider property
    */
    private ?ClosedConsumptionBatch_meterProvider $meterProvider = null;
    
    /**
     * @var ClosedConsumptionBatch_meterType|null $meterType The meterType property
    */
    private ?ClosedConsumptionBatch_meterType $meterType = null;
    
    /**
     * @var DateTime|null $toDate The toDate property
    */
    private ?DateTime $toDate = null;
    
    /**
     * @var float|null $toValue The toValue property
    */
    private ?float $toValue = null;
    
    /**
     * Instantiates a new ClosedConsumptionBatch and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ClosedConsumptionBatch
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ClosedConsumptionBatch {
        return new ClosedConsumptionBatch();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the closedAt property value. The closedAt property
     * @return DateTime|null
    */
    public function getClosedAt(): ?DateTime {
        return $this->closedAt;
    }

    /**
     * Gets the consumption property value. The consumption property
     * @return float|null
    */
    public function getConsumption(): ?float {
        return $this->consumption;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'closedAt' => fn(ParseNode $n) => $o->setClosedAt($n->getDateTimeValue()),
            'consumption' => fn(ParseNode $n) => $o->setConsumption($n->getFloatValue()),
            'fromDate' => fn(ParseNode $n) => $o->setFromDate($n->getDateTimeValue()),
            'fromValue' => fn(ParseNode $n) => $o->setFromValue($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoiceDisplayId' => fn(ParseNode $n) => $o->setInvoiceDisplayId($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'meterName' => fn(ParseNode $n) => $o->setMeterName($n->getStringValue()),
            'meterProvider' => fn(ParseNode $n) => $o->setMeterProvider($n->getEnumValue(ClosedConsumptionBatch_meterProvider::class)),
            'meterType' => fn(ParseNode $n) => $o->setMeterType($n->getEnumValue(ClosedConsumptionBatch_meterType::class)),
            'toDate' => fn(ParseNode $n) => $o->setToDate($n->getDateTimeValue()),
            'toValue' => fn(ParseNode $n) => $o->setToValue($n->getFloatValue()),
        ];
    }

    /**
     * Gets the fromDate property value. The fromDate property
     * @return DateTime|null
    */
    public function getFromDate(): ?DateTime {
        return $this->fromDate;
    }

    /**
     * Gets the fromValue property value. The fromValue property
     * @return float|null
    */
    public function getFromValue(): ?float {
        return $this->fromValue;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the invoiceDisplayId property value. The invoiceDisplayId property
     * @return string|null
    */
    public function getInvoiceDisplayId(): ?string {
        return $this->invoiceDisplayId;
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
     * Gets the meterName property value. The meterName property
     * @return string|null
    */
    public function getMeterName(): ?string {
        return $this->meterName;
    }

    /**
     * Gets the meterProvider property value. The meterProvider property
     * @return ClosedConsumptionBatch_meterProvider|null
    */
    public function getMeterProvider(): ?ClosedConsumptionBatch_meterProvider {
        return $this->meterProvider;
    }

    /**
     * Gets the meterType property value. The meterType property
     * @return ClosedConsumptionBatch_meterType|null
    */
    public function getMeterType(): ?ClosedConsumptionBatch_meterType {
        return $this->meterType;
    }

    /**
     * Gets the toDate property value. The toDate property
     * @return DateTime|null
    */
    public function getToDate(): ?DateTime {
        return $this->toDate;
    }

    /**
     * Gets the toValue property value. The toValue property
     * @return float|null
    */
    public function getToValue(): ?float {
        return $this->toValue;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('closedAt', $this->getClosedAt());
        $writer->writeFloatValue('consumption', $this->getConsumption());
        $writer->writeDateTimeValue('fromDate', $this->getFromDate());
        $writer->writeFloatValue('fromValue', $this->getFromValue());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoiceDisplayId', $this->getInvoiceDisplayId());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeStringValue('meterName', $this->getMeterName());
        $writer->writeEnumValue('meterProvider', $this->getMeterProvider());
        $writer->writeEnumValue('meterType', $this->getMeterType());
        $writer->writeDateTimeValue('toDate', $this->getToDate());
        $writer->writeFloatValue('toValue', $this->getToValue());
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
     * Sets the closedAt property value. The closedAt property
     * @param DateTime|null $value Value to set for the closedAt property.
    */
    public function setClosedAt(?DateTime $value): void {
        $this->closedAt = $value;
    }

    /**
     * Sets the consumption property value. The consumption property
     * @param float|null $value Value to set for the consumption property.
    */
    public function setConsumption(?float $value): void {
        $this->consumption = $value;
    }

    /**
     * Sets the fromDate property value. The fromDate property
     * @param DateTime|null $value Value to set for the fromDate property.
    */
    public function setFromDate(?DateTime $value): void {
        $this->fromDate = $value;
    }

    /**
     * Sets the fromValue property value. The fromValue property
     * @param float|null $value Value to set for the fromValue property.
    */
    public function setFromValue(?float $value): void {
        $this->fromValue = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoiceDisplayId property value. The invoiceDisplayId property
     * @param string|null $value Value to set for the invoiceDisplayId property.
    */
    public function setInvoiceDisplayId(?string $value): void {
        $this->invoiceDisplayId = $value;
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
     * Sets the meterName property value. The meterName property
     * @param string|null $value Value to set for the meterName property.
    */
    public function setMeterName(?string $value): void {
        $this->meterName = $value;
    }

    /**
     * Sets the meterProvider property value. The meterProvider property
     * @param ClosedConsumptionBatch_meterProvider|null $value Value to set for the meterProvider property.
    */
    public function setMeterProvider(?ClosedConsumptionBatch_meterProvider $value): void {
        $this->meterProvider = $value;
    }

    /**
     * Sets the meterType property value. The meterType property
     * @param ClosedConsumptionBatch_meterType|null $value Value to set for the meterType property.
    */
    public function setMeterType(?ClosedConsumptionBatch_meterType $value): void {
        $this->meterType = $value;
    }

    /**
     * Sets the toDate property value. The toDate property
     * @param DateTime|null $value Value to set for the toDate property.
    */
    public function setToDate(?DateTime $value): void {
        $this->toDate = $value;
    }

    /**
     * Sets the toValue property value. The toValue property
     * @param float|null $value Value to set for the toValue property.
    */
    public function setToValue(?float $value): void {
        $this->toValue = $value;
    }

}
