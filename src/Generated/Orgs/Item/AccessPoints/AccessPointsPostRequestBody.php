<?php

namespace Tillor\Generated\Orgs\Item\AccessPoints;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessPointsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var AccessPointsPostRequestBody_actuatorType|null $actuatorType The actuatorType property
    */
    private ?AccessPointsPostRequestBody_actuatorType $actuatorType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var AccessPointsPostRequestBody_dialPinCodes|null $dialPinCodes The dialPinCodes property
    */
    private ?AccessPointsPostRequestBody_dialPinCodes $dialPinCodes = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var AccessPointsPostRequestBody_type|null $type The type property
    */
    private ?AccessPointsPostRequestBody_type $type = null;
    
    /**
     * Instantiates a new AccessPointsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessPointsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessPointsPostRequestBody {
        return new AccessPointsPostRequestBody();
    }

    /**
     * Gets the actuatorType property value. The actuatorType property
     * @return AccessPointsPostRequestBody_actuatorType|null
    */
    public function getActuatorType(): ?AccessPointsPostRequestBody_actuatorType {
        return $this->actuatorType;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the dialPinCodes property value. The dialPinCodes property
     * @return AccessPointsPostRequestBody_dialPinCodes|null
    */
    public function getDialPinCodes(): ?AccessPointsPostRequestBody_dialPinCodes {
        return $this->dialPinCodes;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actuatorType' => fn(ParseNode $n) => $o->setActuatorType($n->getEnumValue(AccessPointsPostRequestBody_actuatorType::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'dialPinCodes' => fn(ParseNode $n) => $o->setDialPinCodes($n->getObjectValue([AccessPointsPostRequestBody_dialPinCodes::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(AccessPointsPostRequestBody_type::class)),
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
     * Gets the type property value. The type property
     * @return AccessPointsPostRequestBody_type|null
    */
    public function getType(): ?AccessPointsPostRequestBody_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('actuatorType', $this->getActuatorType());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('dialPinCodes', $this->getDialPinCodes());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actuatorType property value. The actuatorType property
     * @param AccessPointsPostRequestBody_actuatorType|null $value Value to set for the actuatorType property.
    */
    public function setActuatorType(?AccessPointsPostRequestBody_actuatorType $value): void {
        $this->actuatorType = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the dialPinCodes property value. The dialPinCodes property
     * @param AccessPointsPostRequestBody_dialPinCodes|null $value Value to set for the dialPinCodes property.
    */
    public function setDialPinCodes(?AccessPointsPostRequestBody_dialPinCodes $value): void {
        $this->dialPinCodes = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param AccessPointsPostRequestBody_type|null $value Value to set for the type property.
    */
    public function setType(?AccessPointsPostRequestBody_type $value): void {
        $this->type = $value;
    }

}
