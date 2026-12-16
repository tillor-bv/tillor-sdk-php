<?php

namespace Tillor\Generated\Orgs\Item\ControllerTariffPlans\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ControllerTariffPlansPatchRequestBody_pricePerSecondMember1, float
*/
class ControllerTariffPlansPatchRequestBody_pricePerSecond implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ControllerTariffPlansPatchRequestBody_pricePerSecondMember1|null $controllerTariffPlansPatchRequestBody_pricePerSecondMember1 Composed type representation for type ControllerTariffPlansPatchRequestBody_pricePerSecondMember1
    */
    private ?ControllerTariffPlansPatchRequestBody_pricePerSecondMember1 $controllerTariffPlansPatchRequestBody_pricePerSecondMember1 = null;
    
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllerTariffPlansPatchRequestBody_pricePerSecond
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllerTariffPlansPatchRequestBody_pricePerSecond {
        $result = new ControllerTariffPlansPatchRequestBody_pricePerSecond();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setControllerTariffPlansPatchRequestBodyPricePerSecondMember1(new ControllerTariffPlansPatchRequestBody_pricePerSecondMember1());
        }
        return $result;
    }

    /**
     * Gets the ControllerTariffPlansPatchRequestBody_pricePerSecondMember1 property value. Composed type representation for type ControllerTariffPlansPatchRequestBody_pricePerSecondMember1
     * @return ControllerTariffPlansPatchRequestBody_pricePerSecondMember1|null
    */
    public function getControllerTariffPlansPatchRequestBodyPricePerSecondMember1(): ?ControllerTariffPlansPatchRequestBody_pricePerSecondMember1 {
        return $this->controllerTariffPlansPatchRequestBody_pricePerSecondMember1;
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
        if ($this->getControllerTariffPlansPatchRequestBodyPricePerSecondMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getControllerTariffPlansPatchRequestBodyPricePerSecondMember1());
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
            $writer->writeObjectValue(null, $this->getControllerTariffPlansPatchRequestBodyPricePerSecondMember1());
        }
    }

    /**
     * Sets the ControllerTariffPlansPatchRequestBody_pricePerSecondMember1 property value. Composed type representation for type ControllerTariffPlansPatchRequestBody_pricePerSecondMember1
     * @param ControllerTariffPlansPatchRequestBody_pricePerSecondMember1|null $value Value to set for the ControllerTariffPlansPatchRequestBody_pricePerSecondMember1 property.
    */
    public function setControllerTariffPlansPatchRequestBodyPricePerSecondMember1(?ControllerTariffPlansPatchRequestBody_pricePerSecondMember1 $value): void {
        $this->controllerTariffPlansPatchRequestBody_pricePerSecondMember1 = $value;
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

}
