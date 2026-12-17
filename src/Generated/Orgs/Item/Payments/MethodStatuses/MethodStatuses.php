<?php

namespace Tillor\Generated\Orgs\Item\Payments\MethodStatuses;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MethodStatuses implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $component The component property
    */
    private ?string $component = null;
    
    /**
     * @var string|null $detail The detail property
    */
    private ?string $detail = null;
    
    /**
     * @var MethodStatuses_health|null $health The health property
    */
    private ?MethodStatuses_health $health = null;
    
    /**
     * @var MethodStatuses_method|null $method The method property
    */
    private ?MethodStatuses_method $method = null;
    
    /**
     * Instantiates a new MethodStatuses and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MethodStatuses
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MethodStatuses {
        return new MethodStatuses();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the component property value. The component property
     * @return string|null
    */
    public function getComponent(): ?string {
        return $this->component;
    }

    /**
     * Gets the detail property value. The detail property
     * @return string|null
    */
    public function getDetail(): ?string {
        return $this->detail;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'component' => fn(ParseNode $n) => $o->setComponent($n->getStringValue()),
            'detail' => fn(ParseNode $n) => $o->setDetail($n->getStringValue()),
            'health' => fn(ParseNode $n) => $o->setHealth($n->getEnumValue(MethodStatuses_health::class)),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(MethodStatuses_method::class)),
        ];
    }

    /**
     * Gets the health property value. The health property
     * @return MethodStatuses_health|null
    */
    public function getHealth(): ?MethodStatuses_health {
        return $this->health;
    }

    /**
     * Gets the method property value. The method property
     * @return MethodStatuses_method|null
    */
    public function getMethod(): ?MethodStatuses_method {
        return $this->method;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('component', $this->getComponent());
        $writer->writeStringValue('detail', $this->getDetail());
        $writer->writeEnumValue('health', $this->getHealth());
        $writer->writeEnumValue('method', $this->getMethod());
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
     * Sets the component property value. The component property
     * @param string|null $value Value to set for the component property.
    */
    public function setComponent(?string $value): void {
        $this->component = $value;
    }

    /**
     * Sets the detail property value. The detail property
     * @param string|null $value Value to set for the detail property.
    */
    public function setDetail(?string $value): void {
        $this->detail = $value;
    }

    /**
     * Sets the health property value. The health property
     * @param MethodStatuses_health|null $value Value to set for the health property.
    */
    public function setHealth(?MethodStatuses_health $value): void {
        $this->health = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param MethodStatuses_method|null $value Value to set for the method property.
    */
    public function setMethod(?MethodStatuses_method $value): void {
        $this->method = $value;
    }

}
