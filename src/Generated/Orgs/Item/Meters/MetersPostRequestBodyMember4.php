<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MetersPostRequestBodyMember4 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var MetersPostRequestBodyMember4_customFields|null $customFields The customFields property
    */
    private ?MetersPostRequestBodyMember4_customFields $customFields = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $provider The provider property
    */
    private ?string $provider = null;
    
    /**
     * @var string|null $serial The serial property
    */
    private ?string $serial = null;
    
    /**
     * @var MetersPostRequestBodyMember4_tillorEm300Metadata|null $tillorEm300Metadata The tillorEm300Metadata property
    */
    private ?MetersPostRequestBodyMember4_tillorEm300Metadata $tillorEm300Metadata = null;
    
    /**
     * @var MetersPostRequestBodyMember4_type|null $type The type property
    */
    private ?MetersPostRequestBodyMember4_type $type = null;
    
    /**
     * Instantiates a new MetersPostRequestBodyMember4 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersPostRequestBodyMember4
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersPostRequestBodyMember4 {
        return new MetersPostRequestBodyMember4();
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
     * @return MetersPostRequestBodyMember4_customFields|null
    */
    public function getCustomFields(): ?MetersPostRequestBodyMember4_customFields {
        return $this->customFields;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([MetersPostRequestBodyMember4_customFields::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'serial' => fn(ParseNode $n) => $o->setSerial($n->getStringValue()),
            'tillorEm300Metadata' => fn(ParseNode $n) => $o->setTillorEm300Metadata($n->getObjectValue([MetersPostRequestBodyMember4_tillorEm300Metadata::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(MetersPostRequestBodyMember4_type::class)),
        ];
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
     * @return string|null
    */
    public function getProvider(): ?string {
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
     * @return MetersPostRequestBodyMember4_tillorEm300Metadata|null
    */
    public function getTillorEm300Metadata(): ?MetersPostRequestBodyMember4_tillorEm300Metadata {
        return $this->tillorEm300Metadata;
    }

    /**
     * Gets the type property value. The type property
     * @return MetersPostRequestBodyMember4_type|null
    */
    public function getType(): ?MetersPostRequestBodyMember4_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeStringValue('serial', $this->getSerial());
        $writer->writeObjectValue('tillorEm300Metadata', $this->getTillorEm300Metadata());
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
     * @param MetersPostRequestBodyMember4_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?MetersPostRequestBodyMember4_customFields $value): void {
        $this->customFields = $value;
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
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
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
     * @param MetersPostRequestBodyMember4_tillorEm300Metadata|null $value Value to set for the tillorEm300Metadata property.
    */
    public function setTillorEm300Metadata(?MetersPostRequestBodyMember4_tillorEm300Metadata $value): void {
        $this->tillorEm300Metadata = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param MetersPostRequestBodyMember4_type|null $value Value to set for the type property.
    */
    public function setType(?MetersPostRequestBodyMember4_type $value): void {
        $this->type = $value;
    }

}
