<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, OccupationsPatchRequestBody_priceMember1
*/
class OccupationsPatchRequestBody_price implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var OccupationsPatchRequestBody_priceMember1|null $occupationsPatchRequestBody_priceMember1 Composed type representation for type OccupationsPatchRequestBody_priceMember1
    */
    private ?OccupationsPatchRequestBody_priceMember1 $occupationsPatchRequestBody_priceMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsPatchRequestBody_price
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsPatchRequestBody_price {
        $result = new OccupationsPatchRequestBody_price();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setOccupationsPatchRequestBodyPriceMember1(new OccupationsPatchRequestBody_priceMember1());
        }
        return $result;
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
        if ($this->getOccupationsPatchRequestBodyPriceMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsPatchRequestBodyPriceMember1());
        }
        return [];
    }

    /**
     * Gets the OccupationsPatchRequestBody_priceMember1 property value. Composed type representation for type OccupationsPatchRequestBody_priceMember1
     * @return OccupationsPatchRequestBody_priceMember1|null
    */
    public function getOccupationsPatchRequestBodyPriceMember1(): ?OccupationsPatchRequestBody_priceMember1 {
        return $this->occupationsPatchRequestBody_priceMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getOccupationsPatchRequestBodyPriceMember1());
        }
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

    /**
     * Sets the OccupationsPatchRequestBody_priceMember1 property value. Composed type representation for type OccupationsPatchRequestBody_priceMember1
     * @param OccupationsPatchRequestBody_priceMember1|null $value Value to set for the OccupationsPatchRequestBody_priceMember1 property.
    */
    public function setOccupationsPatchRequestBodyPriceMember1(?OccupationsPatchRequestBody_priceMember1 $value): void {
        $this->occupationsPatchRequestBody_priceMember1 = $value;
    }

}
