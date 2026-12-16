<?php

namespace Tillor\Generated\Orgs\Item\Products\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PutRequestBody_descriptionMember1, string
*/
class PutRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PutRequestBody_descriptionMember1|null $putRequestBody_descriptionMember1 Composed type representation for type PutRequestBody_descriptionMember1
    */
    private ?PutRequestBody_descriptionMember1 $putRequestBody_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody_description {
        $result = new PutRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPutRequestBodyDescriptionMember1(new PutRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPutRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPutRequestBodyDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the PutRequestBody_descriptionMember1 property value. Composed type representation for type PutRequestBody_descriptionMember1
     * @return PutRequestBody_descriptionMember1|null
    */
    public function getPutRequestBodyDescriptionMember1(): ?PutRequestBody_descriptionMember1 {
        return $this->putRequestBody_descriptionMember1;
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
            $writer->writeObjectValue(null, $this->getPutRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the PutRequestBody_descriptionMember1 property value. Composed type representation for type PutRequestBody_descriptionMember1
     * @param PutRequestBody_descriptionMember1|null $value Value to set for the PutRequestBody_descriptionMember1 property.
    */
    public function setPutRequestBodyDescriptionMember1(?PutRequestBody_descriptionMember1 $value): void {
        $this->putRequestBody_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
