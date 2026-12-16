<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CatalogGetResponse_accommodations_publicDescriptionMember1, string
*/
class CatalogGetResponse_accommodations_publicDescription implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CatalogGetResponse_accommodations_publicDescriptionMember1|null $catalogGetResponse_accommodations_publicDescriptionMember1 Composed type representation for type CatalogGetResponse_accommodations_publicDescriptionMember1
    */
    private ?CatalogGetResponse_accommodations_publicDescriptionMember1 $catalogGetResponse_accommodations_publicDescriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_accommodations_publicDescription
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_accommodations_publicDescription {
        $result = new CatalogGetResponse_accommodations_publicDescription();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCatalogGetResponseAccommodationsPublicDescriptionMember1(new CatalogGetResponse_accommodations_publicDescriptionMember1());
        }
        return $result;
    }

    /**
     * Gets the catalogGetResponse_accommodations_publicDescriptionMember1 property value. Composed type representation for type CatalogGetResponse_accommodations_publicDescriptionMember1
     * @return CatalogGetResponse_accommodations_publicDescriptionMember1|null
    */
    public function getCatalogGetResponseAccommodationsPublicDescriptionMember1(): ?CatalogGetResponse_accommodations_publicDescriptionMember1 {
        return $this->catalogGetResponse_accommodations_publicDescriptionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCatalogGetResponseAccommodationsPublicDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCatalogGetResponseAccommodationsPublicDescriptionMember1());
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
            $writer->writeObjectValue(null, $this->getCatalogGetResponseAccommodationsPublicDescriptionMember1());
        }
    }

    /**
     * Sets the catalogGetResponse_accommodations_publicDescriptionMember1 property value. Composed type representation for type CatalogGetResponse_accommodations_publicDescriptionMember1
     * @param CatalogGetResponse_accommodations_publicDescriptionMember1|null $value Value to set for the catalogGetResponse_accommodations_publicDescriptionMember1 property.
    */
    public function setCatalogGetResponseAccommodationsPublicDescriptionMember1(?CatalogGetResponse_accommodations_publicDescriptionMember1 $value): void {
        $this->catalogGetResponse_accommodations_publicDescriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
