<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MetersPostRequestBodyMember1 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var MetersPostRequestBodyMember1_customFields|null $customFields The customFields property
    */
    private ?MetersPostRequestBodyMember1_customFields $customFields = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $provider The provider property
    */
    private ?string $provider = null;
    
    /**
     * @var MetersPostRequestBodyMember1_type|null $type The type property
    */
    private ?MetersPostRequestBodyMember1_type $type = null;
    
    /**
     * Instantiates a new MetersPostRequestBodyMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersPostRequestBodyMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersPostRequestBodyMember1 {
        return new MetersPostRequestBodyMember1();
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
     * @return MetersPostRequestBodyMember1_customFields|null
    */
    public function getCustomFields(): ?MetersPostRequestBodyMember1_customFields {
        return $this->customFields;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([MetersPostRequestBodyMember1_customFields::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(MetersPostRequestBodyMember1_type::class)),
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
     * Gets the type property value. The type property
     * @return MetersPostRequestBodyMember1_type|null
    */
    public function getType(): ?MetersPostRequestBodyMember1_type {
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
     * @param MetersPostRequestBodyMember1_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?MetersPostRequestBodyMember1_customFields $value): void {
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
     * Sets the type property value. The type property
     * @param MetersPostRequestBodyMember1_type|null $value Value to set for the type property.
    */
    public function setType(?MetersPostRequestBodyMember1_type $value): void {
        $this->type = $value;
    }

}
