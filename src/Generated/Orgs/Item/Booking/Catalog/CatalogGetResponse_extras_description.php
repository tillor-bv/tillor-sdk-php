<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CatalogGetResponse_extras_descriptionMember1, string
*/
class CatalogGetResponse_extras_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CatalogGetResponse_extras_descriptionMember1|null $catalogGetResponse_extras_descriptionMember1 Composed type representation for type CatalogGetResponse_extras_descriptionMember1
    */
    private ?CatalogGetResponse_extras_descriptionMember1 $catalogGetResponse_extras_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_extras_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_extras_description {
        $result = new CatalogGetResponse_extras_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCatalogGetResponseExtrasDescriptionMember1(new CatalogGetResponse_extras_descriptionMember1());
        }
        return $result;
    }

    /**
     * Gets the catalogGetResponse_extras_descriptionMember1 property value. Composed type representation for type CatalogGetResponse_extras_descriptionMember1
     * @return CatalogGetResponse_extras_descriptionMember1|null
    */
    public function getCatalogGetResponseExtrasDescriptionMember1(): ?CatalogGetResponse_extras_descriptionMember1 {
        return $this->catalogGetResponse_extras_descriptionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCatalogGetResponseExtrasDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCatalogGetResponseExtrasDescriptionMember1());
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
            $writer->writeObjectValue(null, $this->getCatalogGetResponseExtrasDescriptionMember1());
        }
    }

    /**
     * Sets the catalogGetResponse_extras_descriptionMember1 property value. Composed type representation for type CatalogGetResponse_extras_descriptionMember1
     * @param CatalogGetResponse_extras_descriptionMember1|null $value Value to set for the catalogGetResponse_extras_descriptionMember1 property.
    */
    public function setCatalogGetResponseExtrasDescriptionMember1(?CatalogGetResponse_extras_descriptionMember1 $value): void {
        $this->catalogGetResponse_extras_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
