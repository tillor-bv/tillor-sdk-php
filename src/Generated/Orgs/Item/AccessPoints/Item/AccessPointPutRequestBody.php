<?php

namespace Tillor\Generated\Orgs\Item\AccessPoints\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessPointPutRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var AccessPointPutRequestBody_actuatorType|null $actuatorType The actuatorType property
    */
    private ?AccessPointPutRequestBody_actuatorType $actuatorType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $isActive The isActive property
    */
    private ?bool $isActive = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var AccessPointPutRequestBody_type|null $type The type property
    */
    private ?AccessPointPutRequestBody_type $type = null;
    
    /**
     * Instantiates a new AccessPointPutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessPointPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessPointPutRequestBody {
        return new AccessPointPutRequestBody();
    }

    /**
     * Gets the actuatorType property value. The actuatorType property
     * @return AccessPointPutRequestBody_actuatorType|null
    */
    public function getActuatorType(): ?AccessPointPutRequestBody_actuatorType {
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actuatorType' => fn(ParseNode $n) => $o->setActuatorType($n->getEnumValue(AccessPointPutRequestBody_actuatorType::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'isActive' => fn(ParseNode $n) => $o->setIsActive($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(AccessPointPutRequestBody_type::class)),
        ];
    }

    /**
     * Gets the isActive property value. The isActive property
     * @return bool|null
    */
    public function getIsActive(): ?bool {
        return $this->isActive;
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
     * @return AccessPointPutRequestBody_type|null
    */
    public function getType(): ?AccessPointPutRequestBody_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('actuatorType', $this->getActuatorType());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('isActive', $this->getIsActive());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actuatorType property value. The actuatorType property
     * @param AccessPointPutRequestBody_actuatorType|null $value Value to set for the actuatorType property.
    */
    public function setActuatorType(?AccessPointPutRequestBody_actuatorType $value): void {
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
     * Sets the isActive property value. The isActive property
     * @param bool|null $value Value to set for the isActive property.
    */
    public function setIsActive(?bool $value): void {
        $this->isActive = $value;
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
     * @param AccessPointPutRequestBody_type|null $value Value to set for the type property.
    */
    public function setType(?AccessPointPutRequestBody_type $value): void {
        $this->type = $value;
    }

}
