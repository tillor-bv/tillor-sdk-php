<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WithMeterDeleteResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var WithMeterDeleteResponse_icyMetadata|null $icyMetadata The icyMetadata property
    */
    private ?WithMeterDeleteResponse_icyMetadata $icyMetadata = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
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
     * @var WithMeterDeleteResponse_provider|null $provider The provider property
    */
    private ?WithMeterDeleteResponse_provider $provider = null;
    
    /**
     * @var string|null $serial The serial property
    */
    private ?string $serial = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var WithMeterDeleteResponse_tillorEm300Metadata|null $tillorEm300Metadata The tillorEm300Metadata property
    */
    private ?WithMeterDeleteResponse_tillorEm300Metadata $tillorEm300Metadata = null;
    
    /**
     * @var WithMeterDeleteResponse_tillorHydrodigitMetadata|null $tillorHydrodigitMetadata The tillorHydrodigitMetadata property
    */
    private ?WithMeterDeleteResponse_tillorHydrodigitMetadata $tillorHydrodigitMetadata = null;
    
    /**
     * @var WithMeterDeleteResponse_type|null $type The type property
    */
    private ?WithMeterDeleteResponse_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new WithMeterDeleteResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithMeterDeleteResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithMeterDeleteResponse {
        return new WithMeterDeleteResponse();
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
            'icyMetadata' => fn(ParseNode $n) => $o->setIcyMetadata($n->getObjectValue([WithMeterDeleteResponse_icyMetadata::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastReadingId' => fn(ParseNode $n) => $o->setLastReadingId($n->getStringValue()),
            'meterCabinetId' => fn(ParseNode $n) => $o->setMeterCabinetId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(WithMeterDeleteResponse_provider::class)),
            'serial' => fn(ParseNode $n) => $o->setSerial($n->getStringValue()),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
            'tillorEm300Metadata' => fn(ParseNode $n) => $o->setTillorEm300Metadata($n->getObjectValue([WithMeterDeleteResponse_tillorEm300Metadata::class, 'createFromDiscriminatorValue'])),
            'tillorHydrodigitMetadata' => fn(ParseNode $n) => $o->setTillorHydrodigitMetadata($n->getObjectValue([WithMeterDeleteResponse_tillorHydrodigitMetadata::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(WithMeterDeleteResponse_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the icyMetadata property value. The icyMetadata property
     * @return WithMeterDeleteResponse_icyMetadata|null
    */
    public function getIcyMetadata(): ?WithMeterDeleteResponse_icyMetadata {
        return $this->icyMetadata;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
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
     * @return WithMeterDeleteResponse_provider|null
    */
    public function getProvider(): ?WithMeterDeleteResponse_provider {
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
     * Gets the tillorEm300Metadata property value. The tillorEm300Metadata property
     * @return WithMeterDeleteResponse_tillorEm300Metadata|null
    */
    public function getTillorEm300Metadata(): ?WithMeterDeleteResponse_tillorEm300Metadata {
        return $this->tillorEm300Metadata;
    }

    /**
     * Gets the tillorHydrodigitMetadata property value. The tillorHydrodigitMetadata property
     * @return WithMeterDeleteResponse_tillorHydrodigitMetadata|null
    */
    public function getTillorHydrodigitMetadata(): ?WithMeterDeleteResponse_tillorHydrodigitMetadata {
        return $this->tillorHydrodigitMetadata;
    }

    /**
     * Gets the type property value. The type property
     * @return WithMeterDeleteResponse_type|null
    */
    public function getType(): ?WithMeterDeleteResponse_type {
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
        $writer->writeObjectValue('icyMetadata', $this->getIcyMetadata());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('lastReadingId', $this->getLastReadingId());
        $writer->writeStringValue('meterCabinetId', $this->getMeterCabinetId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeStringValue('serial', $this->getSerial());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
        $writer->writeObjectValue('tillorEm300Metadata', $this->getTillorEm300Metadata());
        $writer->writeObjectValue('tillorHydrodigitMetadata', $this->getTillorHydrodigitMetadata());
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
     * Sets the icyMetadata property value. The icyMetadata property
     * @param WithMeterDeleteResponse_icyMetadata|null $value Value to set for the icyMetadata property.
    */
    public function setIcyMetadata(?WithMeterDeleteResponse_icyMetadata $value): void {
        $this->icyMetadata = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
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
     * @param WithMeterDeleteResponse_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?WithMeterDeleteResponse_provider $value): void {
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
     * Sets the tillorEm300Metadata property value. The tillorEm300Metadata property
     * @param WithMeterDeleteResponse_tillorEm300Metadata|null $value Value to set for the tillorEm300Metadata property.
    */
    public function setTillorEm300Metadata(?WithMeterDeleteResponse_tillorEm300Metadata $value): void {
        $this->tillorEm300Metadata = $value;
    }

    /**
     * Sets the tillorHydrodigitMetadata property value. The tillorHydrodigitMetadata property
     * @param WithMeterDeleteResponse_tillorHydrodigitMetadata|null $value Value to set for the tillorHydrodigitMetadata property.
    */
    public function setTillorHydrodigitMetadata(?WithMeterDeleteResponse_tillorHydrodigitMetadata $value): void {
        $this->tillorHydrodigitMetadata = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param WithMeterDeleteResponse_type|null $value Value to set for the type property.
    */
    public function setType(?WithMeterDeleteResponse_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
