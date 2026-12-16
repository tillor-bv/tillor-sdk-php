<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CatalogGetResponse_promoCodes_amountMember1, float
*/
class CatalogGetResponse_promoCodes_amount implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CatalogGetResponse_promoCodes_amountMember1|null $catalogGetResponse_promoCodes_amountMember1 Composed type representation for type CatalogGetResponse_promoCodes_amountMember1
    */
    private ?CatalogGetResponse_promoCodes_amountMember1 $catalogGetResponse_promoCodes_amountMember1 = null;
    
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_promoCodes_amount
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_promoCodes_amount {
        $result = new CatalogGetResponse_promoCodes_amount();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setCatalogGetResponsePromoCodesAmountMember1(new CatalogGetResponse_promoCodes_amountMember1());
        }
        return $result;
    }

    /**
     * Gets the catalogGetResponse_promoCodes_amountMember1 property value. Composed type representation for type CatalogGetResponse_promoCodes_amountMember1
     * @return CatalogGetResponse_promoCodes_amountMember1|null
    */
    public function getCatalogGetResponsePromoCodesAmountMember1(): ?CatalogGetResponse_promoCodes_amountMember1 {
        return $this->catalogGetResponse_promoCodes_amountMember1;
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
        if ($this->getCatalogGetResponsePromoCodesAmountMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCatalogGetResponsePromoCodesAmountMember1());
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
            $writer->writeObjectValue(null, $this->getCatalogGetResponsePromoCodesAmountMember1());
        }
    }

    /**
     * Sets the catalogGetResponse_promoCodes_amountMember1 property value. Composed type representation for type CatalogGetResponse_promoCodes_amountMember1
     * @param CatalogGetResponse_promoCodes_amountMember1|null $value Value to set for the catalogGetResponse_promoCodes_amountMember1 property.
    */
    public function setCatalogGetResponsePromoCodesAmountMember1(?CatalogGetResponse_promoCodes_amountMember1 $value): void {
        $this->catalogGetResponse_promoCodes_amountMember1 = $value;
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

}
