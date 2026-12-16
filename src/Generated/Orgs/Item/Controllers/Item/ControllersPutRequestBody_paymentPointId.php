<?php

namespace Tillor\Generated\Orgs\Item\Controllers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ControllersPutRequestBody_paymentPointIdMember1, string
*/
class ControllersPutRequestBody_paymentPointId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ControllersPutRequestBody_paymentPointIdMember1|null $controllersPutRequestBody_paymentPointIdMember1 Composed type representation for type ControllersPutRequestBody_paymentPointIdMember1
    */
    private ?ControllersPutRequestBody_paymentPointIdMember1 $controllersPutRequestBody_paymentPointIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllersPutRequestBody_paymentPointId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllersPutRequestBody_paymentPointId {
        $result = new ControllersPutRequestBody_paymentPointId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setControllersPutRequestBodyPaymentPointIdMember1(new ControllersPutRequestBody_paymentPointIdMember1());
        }
        return $result;
    }

    /**
     * Gets the ControllersPutRequestBody_paymentPointIdMember1 property value. Composed type representation for type ControllersPutRequestBody_paymentPointIdMember1
     * @return ControllersPutRequestBody_paymentPointIdMember1|null
    */
    public function getControllersPutRequestBodyPaymentPointIdMember1(): ?ControllersPutRequestBody_paymentPointIdMember1 {
        return $this->controllersPutRequestBody_paymentPointIdMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getControllersPutRequestBodyPaymentPointIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getControllersPutRequestBodyPaymentPointIdMember1());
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
            $writer->writeObjectValue(null, $this->getControllersPutRequestBodyPaymentPointIdMember1());
        }
    }

    /**
     * Sets the ControllersPutRequestBody_paymentPointIdMember1 property value. Composed type representation for type ControllersPutRequestBody_paymentPointIdMember1
     * @param ControllersPutRequestBody_paymentPointIdMember1|null $value Value to set for the ControllersPutRequestBody_paymentPointIdMember1 property.
    */
    public function setControllersPutRequestBodyPaymentPointIdMember1(?ControllersPutRequestBody_paymentPointIdMember1 $value): void {
        $this->controllersPutRequestBody_paymentPointIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
