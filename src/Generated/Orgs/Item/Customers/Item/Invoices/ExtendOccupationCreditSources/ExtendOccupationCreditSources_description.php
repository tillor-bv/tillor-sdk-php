<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices\ExtendOccupationCreditSources;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ExtendOccupationCreditSources_descriptionMember1, string
*/
class ExtendOccupationCreditSources_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ExtendOccupationCreditSources_descriptionMember1|null $extendOccupationCreditSources_descriptionMember1 Composed type representation for type ExtendOccupationCreditSources_descriptionMember1
    */
    private ?ExtendOccupationCreditSources_descriptionMember1 $extendOccupationCreditSources_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtendOccupationCreditSources_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtendOccupationCreditSources_description {
        $result = new ExtendOccupationCreditSources_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setExtendOccupationCreditSourcesDescriptionMember1(new ExtendOccupationCreditSources_descriptionMember1());
        }
        return $result;
    }

    /**
     * Gets the extendOccupationCreditSources_descriptionMember1 property value. Composed type representation for type ExtendOccupationCreditSources_descriptionMember1
     * @return ExtendOccupationCreditSources_descriptionMember1|null
    */
    public function getExtendOccupationCreditSourcesDescriptionMember1(): ?ExtendOccupationCreditSources_descriptionMember1 {
        return $this->extendOccupationCreditSources_descriptionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExtendOccupationCreditSourcesDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExtendOccupationCreditSourcesDescriptionMember1());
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
            $writer->writeObjectValue(null, $this->getExtendOccupationCreditSourcesDescriptionMember1());
        }
    }

    /**
     * Sets the extendOccupationCreditSources_descriptionMember1 property value. Composed type representation for type ExtendOccupationCreditSources_descriptionMember1
     * @param ExtendOccupationCreditSources_descriptionMember1|null $value Value to set for the extendOccupationCreditSources_descriptionMember1 property.
    */
    public function setExtendOccupationCreditSourcesDescriptionMember1(?ExtendOccupationCreditSources_descriptionMember1 $value): void {
        $this->extendOccupationCreditSources_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
