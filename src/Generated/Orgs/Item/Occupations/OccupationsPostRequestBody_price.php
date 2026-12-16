<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, OccupationsPostRequestBody_priceMember1
*/
class OccupationsPostRequestBody_price implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var OccupationsPostRequestBody_priceMember1|null $occupationsPostRequestBody_priceMember1 Composed type representation for type OccupationsPostRequestBody_priceMember1
    */
    private ?OccupationsPostRequestBody_priceMember1 $occupationsPostRequestBody_priceMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsPostRequestBody_price
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsPostRequestBody_price {
        $result = new OccupationsPostRequestBody_price();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setOccupationsPostRequestBodyPriceMember1(new OccupationsPostRequestBody_priceMember1());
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
        if ($this->getOccupationsPostRequestBodyPriceMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsPostRequestBodyPriceMember1());
        }
        return [];
    }

    /**
     * Gets the occupationsPostRequestBody_priceMember1 property value. Composed type representation for type OccupationsPostRequestBody_priceMember1
     * @return OccupationsPostRequestBody_priceMember1|null
    */
    public function getOccupationsPostRequestBodyPriceMember1(): ?OccupationsPostRequestBody_priceMember1 {
        return $this->occupationsPostRequestBody_priceMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getOccupationsPostRequestBodyPriceMember1());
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
     * Sets the occupationsPostRequestBody_priceMember1 property value. Composed type representation for type OccupationsPostRequestBody_priceMember1
     * @param OccupationsPostRequestBody_priceMember1|null $value Value to set for the occupationsPostRequestBody_priceMember1 property.
    */
    public function setOccupationsPostRequestBodyPriceMember1(?OccupationsPostRequestBody_priceMember1 $value): void {
        $this->occupationsPostRequestBody_priceMember1 = $value;
    }

}
