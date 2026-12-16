<?php

namespace Tillor\Generated\Orgs\Item\ControllerTariffPlans;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ControllerTariffPlansPostRequestBody_pricePerSecondMember1, float
*/
class ControllerTariffPlansPostRequestBody_pricePerSecond implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ControllerTariffPlansPostRequestBody_pricePerSecondMember1|null $controllerTariffPlansPostRequestBody_pricePerSecondMember1 Composed type representation for type ControllerTariffPlansPostRequestBody_pricePerSecondMember1
    */
    private ?ControllerTariffPlansPostRequestBody_pricePerSecondMember1 $controllerTariffPlansPostRequestBody_pricePerSecondMember1 = null;
    
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllerTariffPlansPostRequestBody_pricePerSecond
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllerTariffPlansPostRequestBody_pricePerSecond {
        $result = new ControllerTariffPlansPostRequestBody_pricePerSecond();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setControllerTariffPlansPostRequestBodyPricePerSecondMember1(new ControllerTariffPlansPostRequestBody_pricePerSecondMember1());
        }
        return $result;
    }

    /**
     * Gets the controllerTariffPlansPostRequestBody_pricePerSecondMember1 property value. Composed type representation for type ControllerTariffPlansPostRequestBody_pricePerSecondMember1
     * @return ControllerTariffPlansPostRequestBody_pricePerSecondMember1|null
    */
    public function getControllerTariffPlansPostRequestBodyPricePerSecondMember1(): ?ControllerTariffPlansPostRequestBody_pricePerSecondMember1 {
        return $this->controllerTariffPlansPostRequestBody_pricePerSecondMember1;
    }

    /**
     * Gets the double property value. Composed type representation for type float
     * @return float|null
    */
    public function getDouble(): ?float {
        return $this->double;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getControllerTariffPlansPostRequestBodyPricePerSecondMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getControllerTariffPlansPostRequestBodyPricePerSecondMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getControllerTariffPlansPostRequestBodyPricePerSecondMember1());
        }
    }

    /**
     * Sets the controllerTariffPlansPostRequestBody_pricePerSecondMember1 property value. Composed type representation for type ControllerTariffPlansPostRequestBody_pricePerSecondMember1
     * @param ControllerTariffPlansPostRequestBody_pricePerSecondMember1|null $value Value to set for the controllerTariffPlansPostRequestBody_pricePerSecondMember1 property.
    */
    public function setControllerTariffPlansPostRequestBodyPricePerSecondMember1(?ControllerTariffPlansPostRequestBody_pricePerSecondMember1 $value): void {
        $this->controllerTariffPlansPostRequestBody_pricePerSecondMember1 = $value;
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

}
