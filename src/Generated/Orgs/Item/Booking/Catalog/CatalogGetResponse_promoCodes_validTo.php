<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CatalogGetResponse_promoCodes_validToMember1, string
*/
class CatalogGetResponse_promoCodes_validTo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CatalogGetResponse_promoCodes_validToMember1|null $catalogGetResponse_promoCodes_validToMember1 Composed type representation for type CatalogGetResponse_promoCodes_validToMember1
    */
    private ?CatalogGetResponse_promoCodes_validToMember1 $catalogGetResponse_promoCodes_validToMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_promoCodes_validTo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_promoCodes_validTo {
        $result = new CatalogGetResponse_promoCodes_validTo();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCatalogGetResponsePromoCodesValidToMember1(new CatalogGetResponse_promoCodes_validToMember1());
        }
        return $result;
    }

    /**
     * Gets the catalogGetResponse_promoCodes_validToMember1 property value. Composed type representation for type CatalogGetResponse_promoCodes_validToMember1
     * @return CatalogGetResponse_promoCodes_validToMember1|null
    */
    public function getCatalogGetResponsePromoCodesValidToMember1(): ?CatalogGetResponse_promoCodes_validToMember1 {
        return $this->catalogGetResponse_promoCodes_validToMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCatalogGetResponsePromoCodesValidToMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCatalogGetResponsePromoCodesValidToMember1());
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
            $writer->writeObjectValue(null, $this->getCatalogGetResponsePromoCodesValidToMember1());
        }
    }

    /**
     * Sets the catalogGetResponse_promoCodes_validToMember1 property value. Composed type representation for type CatalogGetResponse_promoCodes_validToMember1
     * @param CatalogGetResponse_promoCodes_validToMember1|null $value Value to set for the catalogGetResponse_promoCodes_validToMember1 property.
    */
    public function setCatalogGetResponsePromoCodesValidToMember1(?CatalogGetResponse_promoCodes_validToMember1 $value): void {
        $this->catalogGetResponse_promoCodes_validToMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
