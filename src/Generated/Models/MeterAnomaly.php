<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MeterAnomaly implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var DateTime|null $detectedAt The detectedAt property
    */
    private ?DateTime $detectedAt = null;
    
    /**
     * @var float|null $expectedConsumption The expectedConsumption property
    */
    private ?float $expectedConsumption = null;
    
    /**
     * @var DateTime|null $flatSince The flatSince property
    */
    private ?DateTime $flatSince = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var MeterAnomaly_kind|null $kind The kind property
    */
    private ?MeterAnomaly_kind $kind = null;
    
    /**
     * @var DateTime|null $lastReadingAt The lastReadingAt property
    */
    private ?DateTime $lastReadingAt = null;
    
    /**
     * @var float|null $lastReadingValue The lastReadingValue property
    */
    private ?float $lastReadingValue = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var float|null $observedConsumption The observedConsumption property
    */
    private ?float $observedConsumption = null;
    
    /**
     * @var float|null $presenceDays The presenceDays property
    */
    private ?float $presenceDays = null;
    
    /**
     * @var DateTime|null $resolvedAt The resolvedAt property
    */
    private ?DateTime $resolvedAt = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new MeterAnomaly and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterAnomaly
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterAnomaly {
        return new MeterAnomaly();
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
     * Gets the detectedAt property value. The detectedAt property
     * @return DateTime|null
    */
    public function getDetectedAt(): ?DateTime {
        return $this->detectedAt;
    }

    /**
     * Gets the expectedConsumption property value. The expectedConsumption property
     * @return float|null
    */
    public function getExpectedConsumption(): ?float {
        return $this->expectedConsumption;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'detectedAt' => fn(ParseNode $n) => $o->setDetectedAt($n->getDateTimeValue()),
            'expectedConsumption' => fn(ParseNode $n) => $o->setExpectedConsumption($n->getFloatValue()),
            'flatSince' => fn(ParseNode $n) => $o->setFlatSince($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(MeterAnomaly_kind::class)),
            'lastReadingAt' => fn(ParseNode $n) => $o->setLastReadingAt($n->getDateTimeValue()),
            'lastReadingValue' => fn(ParseNode $n) => $o->setLastReadingValue($n->getFloatValue()),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'observedConsumption' => fn(ParseNode $n) => $o->setObservedConsumption($n->getFloatValue()),
            'presenceDays' => fn(ParseNode $n) => $o->setPresenceDays($n->getFloatValue()),
            'resolvedAt' => fn(ParseNode $n) => $o->setResolvedAt($n->getDateTimeValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the flatSince property value. The flatSince property
     * @return DateTime|null
    */
    public function getFlatSince(): ?DateTime {
        return $this->flatSince;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. The kind property
     * @return MeterAnomaly_kind|null
    */
    public function getKind(): ?MeterAnomaly_kind {
        return $this->kind;
    }

    /**
     * Gets the lastReadingAt property value. The lastReadingAt property
     * @return DateTime|null
    */
    public function getLastReadingAt(): ?DateTime {
        return $this->lastReadingAt;
    }

    /**
     * Gets the lastReadingValue property value. The lastReadingValue property
     * @return float|null
    */
    public function getLastReadingValue(): ?float {
        return $this->lastReadingValue;
    }

    /**
     * Gets the meterId property value. The meterId property
     * @return string|null
    */
    public function getMeterId(): ?string {
        return $this->meterId;
    }

    /**
     * Gets the observedConsumption property value. The observedConsumption property
     * @return float|null
    */
    public function getObservedConsumption(): ?float {
        return $this->observedConsumption;
    }

    /**
     * Gets the presenceDays property value. The presenceDays property
     * @return float|null
    */
    public function getPresenceDays(): ?float {
        return $this->presenceDays;
    }

    /**
     * Gets the resolvedAt property value. The resolvedAt property
     * @return DateTime|null
    */
    public function getResolvedAt(): ?DateTime {
        return $this->resolvedAt;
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
        $writer->writeDateTimeValue('detectedAt', $this->getDetectedAt());
        $writer->writeFloatValue('expectedConsumption', $this->getExpectedConsumption());
        $writer->writeDateTimeValue('flatSince', $this->getFlatSince());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeDateTimeValue('lastReadingAt', $this->getLastReadingAt());
        $writer->writeFloatValue('lastReadingValue', $this->getLastReadingValue());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeFloatValue('observedConsumption', $this->getObservedConsumption());
        $writer->writeFloatValue('presenceDays', $this->getPresenceDays());
        $writer->writeDateTimeValue('resolvedAt', $this->getResolvedAt());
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
     * Sets the detectedAt property value. The detectedAt property
     * @param DateTime|null $value Value to set for the detectedAt property.
    */
    public function setDetectedAt(?DateTime $value): void {
        $this->detectedAt = $value;
    }

    /**
     * Sets the expectedConsumption property value. The expectedConsumption property
     * @param float|null $value Value to set for the expectedConsumption property.
    */
    public function setExpectedConsumption(?float $value): void {
        $this->expectedConsumption = $value;
    }

    /**
     * Sets the flatSince property value. The flatSince property
     * @param DateTime|null $value Value to set for the flatSince property.
    */
    public function setFlatSince(?DateTime $value): void {
        $this->flatSince = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param MeterAnomaly_kind|null $value Value to set for the kind property.
    */
    public function setKind(?MeterAnomaly_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the lastReadingAt property value. The lastReadingAt property
     * @param DateTime|null $value Value to set for the lastReadingAt property.
    */
    public function setLastReadingAt(?DateTime $value): void {
        $this->lastReadingAt = $value;
    }

    /**
     * Sets the lastReadingValue property value. The lastReadingValue property
     * @param float|null $value Value to set for the lastReadingValue property.
    */
    public function setLastReadingValue(?float $value): void {
        $this->lastReadingValue = $value;
    }

    /**
     * Sets the meterId property value. The meterId property
     * @param string|null $value Value to set for the meterId property.
    */
    public function setMeterId(?string $value): void {
        $this->meterId = $value;
    }

    /**
     * Sets the observedConsumption property value. The observedConsumption property
     * @param float|null $value Value to set for the observedConsumption property.
    */
    public function setObservedConsumption(?float $value): void {
        $this->observedConsumption = $value;
    }

    /**
     * Sets the presenceDays property value. The presenceDays property
     * @param float|null $value Value to set for the presenceDays property.
    */
    public function setPresenceDays(?float $value): void {
        $this->presenceDays = $value;
    }

    /**
     * Sets the resolvedAt property value. The resolvedAt property
     * @param DateTime|null $value Value to set for the resolvedAt property.
    */
    public function setResolvedAt(?DateTime $value): void {
        $this->resolvedAt = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
