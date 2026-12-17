<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OpenConsumptionBatch implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $batchId The batchId property
    */
    private ?string $batchId = null;
    
    /**
     * @var float|null $consumption The consumption property
    */
    private ?float $consumption = null;
    
    /**
     * @var string|null $endReadingId The endReadingId property
    */
    private ?string $endReadingId = null;
    
    /**
     * @var DateTime|null $fromDate The fromDate property
    */
    private ?DateTime $fromDate = null;
    
    /**
     * @var float|null $fromValue The fromValue property
    */
    private ?float $fromValue = null;
    
    /**
     * @var float|null $outstandingAmount The outstandingAmount property
    */
    private ?float $outstandingAmount = null;
    
    /**
     * @var string|null $startReadingId The startReadingId property
    */
    private ?string $startReadingId = null;
    
    /**
     * @var DateTime|null $toDate The toDate property
    */
    private ?DateTime $toDate = null;
    
    /**
     * @var float|null $toValue The toValue property
    */
    private ?float $toValue = null;
    
    /**
     * Instantiates a new OpenConsumptionBatch and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OpenConsumptionBatch
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OpenConsumptionBatch {
        return new OpenConsumptionBatch();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the batchId property value. The batchId property
     * @return string|null
    */
    public function getBatchId(): ?string {
        return $this->batchId;
    }

    /**
     * Gets the consumption property value. The consumption property
     * @return float|null
    */
    public function getConsumption(): ?float {
        return $this->consumption;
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
            'batchId' => fn(ParseNode $n) => $o->setBatchId($n->getStringValue()),
            'consumption' => fn(ParseNode $n) => $o->setConsumption($n->getFloatValue()),
            'endReadingId' => fn(ParseNode $n) => $o->setEndReadingId($n->getStringValue()),
            'fromDate' => fn(ParseNode $n) => $o->setFromDate($n->getDateTimeValue()),
            'fromValue' => fn(ParseNode $n) => $o->setFromValue($n->getFloatValue()),
            'outstandingAmount' => fn(ParseNode $n) => $o->setOutstandingAmount($n->getFloatValue()),
            'startReadingId' => fn(ParseNode $n) => $o->setStartReadingId($n->getStringValue()),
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
     * Gets the outstandingAmount property value. The outstandingAmount property
     * @return float|null
    */
    public function getOutstandingAmount(): ?float {
        return $this->outstandingAmount;
    }

    /**
     * Gets the startReadingId property value. The startReadingId property
     * @return string|null
    */
    public function getStartReadingId(): ?string {
        return $this->startReadingId;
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
        $writer->writeStringValue('batchId', $this->getBatchId());
        $writer->writeFloatValue('consumption', $this->getConsumption());
        $writer->writeStringValue('endReadingId', $this->getEndReadingId());
        $writer->writeDateTimeValue('fromDate', $this->getFromDate());
        $writer->writeFloatValue('fromValue', $this->getFromValue());
        $writer->writeFloatValue('outstandingAmount', $this->getOutstandingAmount());
        $writer->writeStringValue('startReadingId', $this->getStartReadingId());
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
     * Sets the batchId property value. The batchId property
     * @param string|null $value Value to set for the batchId property.
    */
    public function setBatchId(?string $value): void {
        $this->batchId = $value;
    }

    /**
     * Sets the consumption property value. The consumption property
     * @param float|null $value Value to set for the consumption property.
    */
    public function setConsumption(?float $value): void {
        $this->consumption = $value;
    }

    /**
     * Sets the endReadingId property value. The endReadingId property
     * @param string|null $value Value to set for the endReadingId property.
    */
    public function setEndReadingId(?string $value): void {
        $this->endReadingId = $value;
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
     * Sets the outstandingAmount property value. The outstandingAmount property
     * @param float|null $value Value to set for the outstandingAmount property.
    */
    public function setOutstandingAmount(?float $value): void {
        $this->outstandingAmount = $value;
    }

    /**
     * Sets the startReadingId property value. The startReadingId property
     * @param string|null $value Value to set for the startReadingId property.
    */
    public function setStartReadingId(?string $value): void {
        $this->startReadingId = $value;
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
