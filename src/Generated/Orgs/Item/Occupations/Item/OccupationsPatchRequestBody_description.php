<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsPatchRequestBody_descriptionMember1, string
*/
class OccupationsPatchRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OccupationsPatchRequestBody_descriptionMember1|null $occupationsPatchRequestBody_descriptionMember1 Composed type representation for type OccupationsPatchRequestBody_descriptionMember1
    */
    private ?OccupationsPatchRequestBody_descriptionMember1 $occupationsPatchRequestBody_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsPatchRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsPatchRequestBody_description {
        $result = new OccupationsPatchRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOccupationsPatchRequestBodyDescriptionMember1(new OccupationsPatchRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsPatchRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsPatchRequestBodyDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the OccupationsPatchRequestBody_descriptionMember1 property value. Composed type representation for type OccupationsPatchRequestBody_descriptionMember1
     * @return OccupationsPatchRequestBody_descriptionMember1|null
    */
    public function getOccupationsPatchRequestBodyDescriptionMember1(): ?OccupationsPatchRequestBody_descriptionMember1 {
        return $this->occupationsPatchRequestBody_descriptionMember1;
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
            $writer->writeObjectValue(null, $this->getOccupationsPatchRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the OccupationsPatchRequestBody_descriptionMember1 property value. Composed type representation for type OccupationsPatchRequestBody_descriptionMember1
     * @param OccupationsPatchRequestBody_descriptionMember1|null $value Value to set for the OccupationsPatchRequestBody_descriptionMember1 property.
    */
    public function setOccupationsPatchRequestBodyDescriptionMember1(?OccupationsPatchRequestBody_descriptionMember1 $value): void {
        $this->occupationsPatchRequestBody_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
