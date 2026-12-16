<?php

namespace Tillor\Generated\Orgs\Item\Scim\Groups\Details;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DetailsPostRequestBody_groups_descriptionMember1, string
*/
class DetailsPostRequestBody_groups_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DetailsPostRequestBody_groups_descriptionMember1|null $detailsPostRequestBody_groups_descriptionMember1 Composed type representation for type DetailsPostRequestBody_groups_descriptionMember1
    */
    private ?DetailsPostRequestBody_groups_descriptionMember1 $detailsPostRequestBody_groups_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DetailsPostRequestBody_groups_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DetailsPostRequestBody_groups_description {
        $result = new DetailsPostRequestBody_groups_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setDetailsPostRequestBodyGroupsDescriptionMember1(new DetailsPostRequestBody_groups_descriptionMember1());
        }
        return $result;
    }

    /**
     * Gets the detailsPostRequestBody_groups_descriptionMember1 property value. Composed type representation for type DetailsPostRequestBody_groups_descriptionMember1
     * @return DetailsPostRequestBody_groups_descriptionMember1|null
    */
    public function getDetailsPostRequestBodyGroupsDescriptionMember1(): ?DetailsPostRequestBody_groups_descriptionMember1 {
        return $this->detailsPostRequestBody_groups_descriptionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDetailsPostRequestBodyGroupsDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDetailsPostRequestBodyGroupsDescriptionMember1());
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
            $writer->writeObjectValue(null, $this->getDetailsPostRequestBodyGroupsDescriptionMember1());
        }
    }

    /**
     * Sets the detailsPostRequestBody_groups_descriptionMember1 property value. Composed type representation for type DetailsPostRequestBody_groups_descriptionMember1
     * @param DetailsPostRequestBody_groups_descriptionMember1|null $value Value to set for the detailsPostRequestBody_groups_descriptionMember1 property.
    */
    public function setDetailsPostRequestBodyGroupsDescriptionMember1(?DetailsPostRequestBody_groups_descriptionMember1 $value): void {
        $this->detailsPostRequestBody_groups_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
