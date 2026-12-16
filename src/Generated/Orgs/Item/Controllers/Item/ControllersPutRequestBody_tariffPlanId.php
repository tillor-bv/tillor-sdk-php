<?php

namespace Tillor\Generated\Orgs\Item\Controllers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ControllersPutRequestBody_tariffPlanIdMember1, string
*/
class ControllersPutRequestBody_tariffPlanId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ControllersPutRequestBody_tariffPlanIdMember1|null $controllersPutRequestBody_tariffPlanIdMember1 Composed type representation for type ControllersPutRequestBody_tariffPlanIdMember1
    */
    private ?ControllersPutRequestBody_tariffPlanIdMember1 $controllersPutRequestBody_tariffPlanIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllersPutRequestBody_tariffPlanId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllersPutRequestBody_tariffPlanId {
        $result = new ControllersPutRequestBody_tariffPlanId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setControllersPutRequestBodyTariffPlanIdMember1(new ControllersPutRequestBody_tariffPlanIdMember1());
        }
        return $result;
    }

    /**
     * Gets the ControllersPutRequestBody_tariffPlanIdMember1 property value. Composed type representation for type ControllersPutRequestBody_tariffPlanIdMember1
     * @return ControllersPutRequestBody_tariffPlanIdMember1|null
    */
    public function getControllersPutRequestBodyTariffPlanIdMember1(): ?ControllersPutRequestBody_tariffPlanIdMember1 {
        return $this->controllersPutRequestBody_tariffPlanIdMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getControllersPutRequestBodyTariffPlanIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getControllersPutRequestBodyTariffPlanIdMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getControllersPutRequestBodyTariffPlanIdMember1());
        }
    }

    /**
     * Sets the ControllersPutRequestBody_tariffPlanIdMember1 property value. Composed type representation for type ControllersPutRequestBody_tariffPlanIdMember1
     * @param ControllersPutRequestBody_tariffPlanIdMember1|null $value Value to set for the ControllersPutRequestBody_tariffPlanIdMember1 property.
    */
    public function setControllersPutRequestBodyTariffPlanIdMember1(?ControllersPutRequestBody_tariffPlanIdMember1 $value): void {
        $this->controllersPutRequestBody_tariffPlanIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
