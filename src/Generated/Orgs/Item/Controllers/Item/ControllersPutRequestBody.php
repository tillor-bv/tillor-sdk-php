<?php

namespace Tillor\Generated\Orgs\Item\Controllers\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ControllersPutRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $controllerGroupId The controllerGroupId property
    */
    private ?string $controllerGroupId = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $paymentPointId The paymentPointId property
    */
    private ?string $paymentPointId = null;
    
    /**
     * @var ControllersPutRequestBody_settings|null $settings The settings property
    */
    private ?ControllersPutRequestBody_settings $settings = null;
    
    /**
     * @var string|null $tariffPlanId The tariffPlanId property
    */
    private ?string $tariffPlanId = null;
    
    /**
     * @var ControllersPutRequestBody_type|null $type The type property
    */
    private ?ControllersPutRequestBody_type $type = null;
    
    /**
     * Instantiates a new ControllersPutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllersPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllersPutRequestBody {
        return new ControllersPutRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the controllerGroupId property value. The controllerGroupId property
     * @return string|null
    */
    public function getControllerGroupId(): ?string {
        return $this->controllerGroupId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'controllerGroupId' => fn(ParseNode $n) => $o->setControllerGroupId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'paymentPointId' => fn(ParseNode $n) => $o->setPaymentPointId($n->getStringValue()),
            'settings' => fn(ParseNode $n) => $o->setSettings($n->getObjectValue([ControllersPutRequestBody_settings::class, 'createFromDiscriminatorValue'])),
            'tariffPlanId' => fn(ParseNode $n) => $o->setTariffPlanId($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(ControllersPutRequestBody_type::class)),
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
     * Gets the paymentPointId property value. The paymentPointId property
     * @return string|null
    */
    public function getPaymentPointId(): ?string {
        return $this->paymentPointId;
    }

    /**
     * Gets the settings property value. The settings property
     * @return ControllersPutRequestBody_settings|null
    */
    public function getSettings(): ?ControllersPutRequestBody_settings {
        return $this->settings;
    }

    /**
     * Gets the tariffPlanId property value. The tariffPlanId property
     * @return string|null
    */
    public function getTariffPlanId(): ?string {
        return $this->tariffPlanId;
    }

    /**
     * Gets the type property value. The type property
     * @return ControllersPutRequestBody_type|null
    */
    public function getType(): ?ControllersPutRequestBody_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('controllerGroupId', $this->getControllerGroupId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('paymentPointId', $this->getPaymentPointId());
        $writer->writeObjectValue('settings', $this->getSettings());
        $writer->writeStringValue('tariffPlanId', $this->getTariffPlanId());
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
     * Sets the controllerGroupId property value. The controllerGroupId property
     * @param string|null $value Value to set for the controllerGroupId property.
    */
    public function setControllerGroupId(?string $value): void {
        $this->controllerGroupId = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the paymentPointId property value. The paymentPointId property
     * @param string|null $value Value to set for the paymentPointId property.
    */
    public function setPaymentPointId(?string $value): void {
        $this->paymentPointId = $value;
    }

    /**
     * Sets the settings property value. The settings property
     * @param ControllersPutRequestBody_settings|null $value Value to set for the settings property.
    */
    public function setSettings(?ControllersPutRequestBody_settings $value): void {
        $this->settings = $value;
    }

    /**
     * Sets the tariffPlanId property value. The tariffPlanId property
     * @param string|null $value Value to set for the tariffPlanId property.
    */
    public function setTariffPlanId(?string $value): void {
        $this->tariffPlanId = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param ControllersPutRequestBody_type|null $value Value to set for the type property.
    */
    public function setType(?ControllersPutRequestBody_type $value): void {
        $this->type = $value;
    }

}
