<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MeterBatchSummary implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<OpenConsumptionBatch>|null $batches The batches property
    */
    private ?array $batches = null;
    
    /**
     * @var bool|null $isLinkedToActiveOccupation The isLinkedToActiveOccupation property
    */
    private ?bool $isLinkedToActiveOccupation = null;
    
    /**
     * @var MeterBatchSummary_lastReading|null $lastReading The lastReading property
    */
    private ?MeterBatchSummary_lastReading $lastReading = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var string|null $meterName The meterName property
    */
    private ?string $meterName = null;
    
    /**
     * @var MeterBatchSummary_meterProvider|null $meterProvider The meterProvider property
    */
    private ?MeterBatchSummary_meterProvider $meterProvider = null;
    
    /**
     * @var MeterBatchSummary_meterType|null $meterType The meterType property
    */
    private ?MeterBatchSummary_meterType $meterType = null;
    
    /**
     * @var float|null $totalConsumption The totalConsumption property
    */
    private ?float $totalConsumption = null;
    
    /**
     * @var float|null $totalOutstandingAmount The totalOutstandingAmount property
    */
    private ?float $totalOutstandingAmount = null;
    
    /**
     * Instantiates a new MeterBatchSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterBatchSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterBatchSummary {
        return new MeterBatchSummary();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the batches property value. The batches property
     * @return array<OpenConsumptionBatch>|null
    */
    public function getBatches(): ?array {
        return $this->batches;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'batches' => fn(ParseNode $n) => $o->setBatches($n->getCollectionOfObjectValues([OpenConsumptionBatch::class, 'createFromDiscriminatorValue'])),
            'isLinkedToActiveOccupation' => fn(ParseNode $n) => $o->setIsLinkedToActiveOccupation($n->getBooleanValue()),
            'lastReading' => fn(ParseNode $n) => $o->setLastReading($n->getObjectValue([MeterBatchSummary_lastReading::class, 'createFromDiscriminatorValue'])),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'meterName' => fn(ParseNode $n) => $o->setMeterName($n->getStringValue()),
            'meterProvider' => fn(ParseNode $n) => $o->setMeterProvider($n->getEnumValue(MeterBatchSummary_meterProvider::class)),
            'meterType' => fn(ParseNode $n) => $o->setMeterType($n->getEnumValue(MeterBatchSummary_meterType::class)),
            'totalConsumption' => fn(ParseNode $n) => $o->setTotalConsumption($n->getFloatValue()),
            'totalOutstandingAmount' => fn(ParseNode $n) => $o->setTotalOutstandingAmount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the isLinkedToActiveOccupation property value. The isLinkedToActiveOccupation property
     * @return bool|null
    */
    public function getIsLinkedToActiveOccupation(): ?bool {
        return $this->isLinkedToActiveOccupation;
    }

    /**
     * Gets the lastReading property value. The lastReading property
     * @return MeterBatchSummary_lastReading|null
    */
    public function getLastReading(): ?MeterBatchSummary_lastReading {
        return $this->lastReading;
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
     * @return MeterBatchSummary_meterProvider|null
    */
    public function getMeterProvider(): ?MeterBatchSummary_meterProvider {
        return $this->meterProvider;
    }

    /**
     * Gets the meterType property value. The meterType property
     * @return MeterBatchSummary_meterType|null
    */
    public function getMeterType(): ?MeterBatchSummary_meterType {
        return $this->meterType;
    }

    /**
     * Gets the totalConsumption property value. The totalConsumption property
     * @return float|null
    */
    public function getTotalConsumption(): ?float {
        return $this->totalConsumption;
    }

    /**
     * Gets the totalOutstandingAmount property value. The totalOutstandingAmount property
     * @return float|null
    */
    public function getTotalOutstandingAmount(): ?float {
        return $this->totalOutstandingAmount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('batches', $this->getBatches());
        $writer->writeBooleanValue('isLinkedToActiveOccupation', $this->getIsLinkedToActiveOccupation());
        $writer->writeObjectValue('lastReading', $this->getLastReading());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeStringValue('meterName', $this->getMeterName());
        $writer->writeEnumValue('meterProvider', $this->getMeterProvider());
        $writer->writeEnumValue('meterType', $this->getMeterType());
        $writer->writeFloatValue('totalConsumption', $this->getTotalConsumption());
        $writer->writeFloatValue('totalOutstandingAmount', $this->getTotalOutstandingAmount());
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
     * Sets the batches property value. The batches property
     * @param array<OpenConsumptionBatch>|null $value Value to set for the batches property.
    */
    public function setBatches(?array $value): void {
        $this->batches = $value;
    }

    /**
     * Sets the isLinkedToActiveOccupation property value. The isLinkedToActiveOccupation property
     * @param bool|null $value Value to set for the isLinkedToActiveOccupation property.
    */
    public function setIsLinkedToActiveOccupation(?bool $value): void {
        $this->isLinkedToActiveOccupation = $value;
    }

    /**
     * Sets the lastReading property value. The lastReading property
     * @param MeterBatchSummary_lastReading|null $value Value to set for the lastReading property.
    */
    public function setLastReading(?MeterBatchSummary_lastReading $value): void {
        $this->lastReading = $value;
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
     * @param MeterBatchSummary_meterProvider|null $value Value to set for the meterProvider property.
    */
    public function setMeterProvider(?MeterBatchSummary_meterProvider $value): void {
        $this->meterProvider = $value;
    }

    /**
     * Sets the meterType property value. The meterType property
     * @param MeterBatchSummary_meterType|null $value Value to set for the meterType property.
    */
    public function setMeterType(?MeterBatchSummary_meterType $value): void {
        $this->meterType = $value;
    }

    /**
     * Sets the totalConsumption property value. The totalConsumption property
     * @param float|null $value Value to set for the totalConsumption property.
    */
    public function setTotalConsumption(?float $value): void {
        $this->totalConsumption = $value;
    }

    /**
     * Sets the totalOutstandingAmount property value. The totalOutstandingAmount property
     * @param float|null $value Value to set for the totalOutstandingAmount property.
    */
    public function setTotalOutstandingAmount(?float $value): void {
        $this->totalOutstandingAmount = $value;
    }

}
