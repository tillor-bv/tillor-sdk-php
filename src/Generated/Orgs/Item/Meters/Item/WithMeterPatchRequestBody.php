<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WithMeterPatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var WithMeterPatchRequestBody_customFields|null $customFields The customFields property
    */
    private ?WithMeterPatchRequestBody_customFields $customFields = null;
    
    /**
     * @var WithMeterPatchRequestBody_icyMetadata|null $icyMetadata The icyMetadata property
    */
    private ?WithMeterPatchRequestBody_icyMetadata $icyMetadata = null;
    
    /**
     * @var WithMeterPatchRequestBody_meterCabinetId|null $meterCabinetId The meterCabinetId property
    */
    private ?WithMeterPatchRequestBody_meterCabinetId $meterCabinetId = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var WithMeterPatchRequestBody_provider|null $provider The provider property
    */
    private ?WithMeterPatchRequestBody_provider $provider = null;
    
    /**
     * @var string|null $serial The serial property
    */
    private ?string $serial = null;
    
    /**
     * @var WithMeterPatchRequestBody_tillorEm300Metadata|null $tillorEm300Metadata The tillorEm300Metadata property
    */
    private ?WithMeterPatchRequestBody_tillorEm300Metadata $tillorEm300Metadata = null;
    
    /**
     * @var WithMeterPatchRequestBody_tillorHydrodigitMetadata|null $tillorHydrodigitMetadata The tillorHydrodigitMetadata property
    */
    private ?WithMeterPatchRequestBody_tillorHydrodigitMetadata $tillorHydrodigitMetadata = null;
    
    /**
     * @var WithMeterPatchRequestBody_type|null $type The type property
    */
    private ?WithMeterPatchRequestBody_type $type = null;
    
    /**
     * Instantiates a new WithMeterPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithMeterPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithMeterPatchRequestBody {
        return new WithMeterPatchRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the customFields property value. The customFields property
     * @return WithMeterPatchRequestBody_customFields|null
    */
    public function getCustomFields(): ?WithMeterPatchRequestBody_customFields {
        return $this->customFields;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([WithMeterPatchRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'icyMetadata' => fn(ParseNode $n) => $o->setIcyMetadata($n->getObjectValue([WithMeterPatchRequestBody_icyMetadata::class, 'createFromDiscriminatorValue'])),
            'meterCabinetId' => fn(ParseNode $n) => $o->setMeterCabinetId($n->getObjectValue([WithMeterPatchRequestBody_meterCabinetId::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(WithMeterPatchRequestBody_provider::class)),
            'serial' => fn(ParseNode $n) => $o->setSerial($n->getStringValue()),
            'tillorEm300Metadata' => fn(ParseNode $n) => $o->setTillorEm300Metadata($n->getObjectValue([WithMeterPatchRequestBody_tillorEm300Metadata::class, 'createFromDiscriminatorValue'])),
            'tillorHydrodigitMetadata' => fn(ParseNode $n) => $o->setTillorHydrodigitMetadata($n->getObjectValue([WithMeterPatchRequestBody_tillorHydrodigitMetadata::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(WithMeterPatchRequestBody_type::class)),
        ];
    }

    /**
     * Gets the icyMetadata property value. The icyMetadata property
     * @return WithMeterPatchRequestBody_icyMetadata|null
    */
    public function getIcyMetadata(): ?WithMeterPatchRequestBody_icyMetadata {
        return $this->icyMetadata;
    }

    /**
     * Gets the meterCabinetId property value. The meterCabinetId property
     * @return WithMeterPatchRequestBody_meterCabinetId|null
    */
    public function getMeterCabinetId(): ?WithMeterPatchRequestBody_meterCabinetId {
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
     * @return WithMeterPatchRequestBody_provider|null
    */
    public function getProvider(): ?WithMeterPatchRequestBody_provider {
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
     * Gets the tillorEm300Metadata property value. The tillorEm300Metadata property
     * @return WithMeterPatchRequestBody_tillorEm300Metadata|null
    */
    public function getTillorEm300Metadata(): ?WithMeterPatchRequestBody_tillorEm300Metadata {
        return $this->tillorEm300Metadata;
    }

    /**
     * Gets the tillorHydrodigitMetadata property value. The tillorHydrodigitMetadata property
     * @return WithMeterPatchRequestBody_tillorHydrodigitMetadata|null
    */
    public function getTillorHydrodigitMetadata(): ?WithMeterPatchRequestBody_tillorHydrodigitMetadata {
        return $this->tillorHydrodigitMetadata;
    }

    /**
     * Gets the type property value. The type property
     * @return WithMeterPatchRequestBody_type|null
    */
    public function getType(): ?WithMeterPatchRequestBody_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeObjectValue('icyMetadata', $this->getIcyMetadata());
        $writer->writeObjectValue('meterCabinetId', $this->getMeterCabinetId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeStringValue('serial', $this->getSerial());
        $writer->writeObjectValue('tillorEm300Metadata', $this->getTillorEm300Metadata());
        $writer->writeObjectValue('tillorHydrodigitMetadata', $this->getTillorHydrodigitMetadata());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the customFields property value. The customFields property
     * @param WithMeterPatchRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?WithMeterPatchRequestBody_customFields $value): void {
        $this->customFields = $value;
    }

    /**
     * Sets the icyMetadata property value. The icyMetadata property
     * @param WithMeterPatchRequestBody_icyMetadata|null $value Value to set for the icyMetadata property.
    */
    public function setIcyMetadata(?WithMeterPatchRequestBody_icyMetadata $value): void {
        $this->icyMetadata = $value;
    }

    /**
     * Sets the meterCabinetId property value. The meterCabinetId property
     * @param WithMeterPatchRequestBody_meterCabinetId|null $value Value to set for the meterCabinetId property.
    */
    public function setMeterCabinetId(?WithMeterPatchRequestBody_meterCabinetId $value): void {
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
     * @param WithMeterPatchRequestBody_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?WithMeterPatchRequestBody_provider $value): void {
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
     * Sets the tillorEm300Metadata property value. The tillorEm300Metadata property
     * @param WithMeterPatchRequestBody_tillorEm300Metadata|null $value Value to set for the tillorEm300Metadata property.
    */
    public function setTillorEm300Metadata(?WithMeterPatchRequestBody_tillorEm300Metadata $value): void {
        $this->tillorEm300Metadata = $value;
    }

    /**
     * Sets the tillorHydrodigitMetadata property value. The tillorHydrodigitMetadata property
     * @param WithMeterPatchRequestBody_tillorHydrodigitMetadata|null $value Value to set for the tillorHydrodigitMetadata property.
    */
    public function setTillorHydrodigitMetadata(?WithMeterPatchRequestBody_tillorHydrodigitMetadata $value): void {
        $this->tillorHydrodigitMetadata = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param WithMeterPatchRequestBody_type|null $value Value to set for the type property.
    */
    public function setType(?WithMeterPatchRequestBody_type $value): void {
        $this->type = $value;
    }

}
