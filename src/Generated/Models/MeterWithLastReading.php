<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MeterWithLastReading implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var MeterWithLastReading_lastReading|null $lastReading The lastReading property
    */
    private ?MeterWithLastReading_lastReading $lastReading = null;
    
    /**
     * @var string|null $lastReadingId The lastReadingId property
    */
    private ?string $lastReadingId = null;
    
    /**
     * @var string|null $meterCabinetId The meterCabinetId property
    */
    private ?string $meterCabinetId = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var MeterWithLastReading_provider|null $provider The provider property
    */
    private ?MeterWithLastReading_provider $provider = null;
    
    /**
     * @var string|null $serial The serial property
    */
    private ?string $serial = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var MeterWithLastReading_type|null $type The type property
    */
    private ?MeterWithLastReading_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new MeterWithLastReading and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterWithLastReading
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterWithLastReading {
        return new MeterWithLastReading();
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastReading' => fn(ParseNode $n) => $o->setLastReading($n->getObjectValue([MeterWithLastReading_lastReading::class, 'createFromDiscriminatorValue'])),
            'lastReadingId' => fn(ParseNode $n) => $o->setLastReadingId($n->getStringValue()),
            'meterCabinetId' => fn(ParseNode $n) => $o->setMeterCabinetId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(MeterWithLastReading_provider::class)),
            'serial' => fn(ParseNode $n) => $o->setSerial($n->getStringValue()),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(MeterWithLastReading_type::class)),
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
     * Gets the lastReading property value. The lastReading property
     * @return MeterWithLastReading_lastReading|null
    */
    public function getLastReading(): ?MeterWithLastReading_lastReading {
        return $this->lastReading;
    }

    /**
     * Gets the lastReadingId property value. The lastReadingId property
     * @return string|null
    */
    public function getLastReadingId(): ?string {
        return $this->lastReadingId;
    }

    /**
     * Gets the meterCabinetId property value. The meterCabinetId property
     * @return string|null
    */
    public function getMeterCabinetId(): ?string {
        return $this->meterCabinetId;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the provider property value. The provider property
     * @return MeterWithLastReading_provider|null
    */
    public function getProvider(): ?MeterWithLastReading_provider {
        return $this->provider;
    }

    /**
     * Gets the serial property value. The serial property
     * @return string|null
    */
    public function getSerial(): ?string {
        return $this->serial;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return string|null
    */
    public function getTerrainId(): ?string {
        return $this->terrainId;
    }

    /**
     * Gets the type property value. The type property
     * @return MeterWithLastReading_type|null
    */
    public function getType(): ?MeterWithLastReading_type {
        return $this->type;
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
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('lastReading', $this->getLastReading());
        $writer->writeStringValue('lastReadingId', $this->getLastReadingId());
        $writer->writeStringValue('meterCabinetId', $this->getMeterCabinetId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeStringValue('serial', $this->getSerial());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastReading property value. The lastReading property
     * @param MeterWithLastReading_lastReading|null $value Value to set for the lastReading property.
    */
    public function setLastReading(?MeterWithLastReading_lastReading $value): void {
        $this->lastReading = $value;
    }

    /**
     * Sets the lastReadingId property value. The lastReadingId property
     * @param string|null $value Value to set for the lastReadingId property.
    */
    public function setLastReadingId(?string $value): void {
        $this->lastReadingId = $value;
    }

    /**
     * Sets the meterCabinetId property value. The meterCabinetId property
     * @param string|null $value Value to set for the meterCabinetId property.
    */
    public function setMeterCabinetId(?string $value): void {
        $this->meterCabinetId = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param MeterWithLastReading_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?MeterWithLastReading_provider $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the serial property value. The serial property
     * @param string|null $value Value to set for the serial property.
    */
    public function setSerial(?string $value): void {
        $this->serial = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param string|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?string $value): void {
        $this->terrainId = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param MeterWithLastReading_type|null $value Value to set for the type property.
    */
    public function setType(?MeterWithLastReading_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the customFields property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCustomFields(): mixed {
        return $this->additionalData['customFields'] ?? null;
    }

    /**
     * Sets the customFields property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the customFields property.
    */
    public function setCustomFields(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['customFields'] = $value;
    }

    /**
     * Gets the manualMetadata property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getManualMetadata(): mixed {
        return $this->additionalData['manualMetadata'] ?? null;
    }

    /**
     * Sets the manualMetadata property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the manualMetadata property.
    */
    public function setManualMetadata(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['manualMetadata'] = $value;
    }

}
