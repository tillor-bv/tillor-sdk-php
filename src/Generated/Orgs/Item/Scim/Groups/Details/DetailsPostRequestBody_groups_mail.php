<?php

namespace Tillor\Generated\Orgs\Item\Scim\Groups\Details;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DetailsPostRequestBody_groups_mailMember1, string
*/
class DetailsPostRequestBody_groups_mail implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DetailsPostRequestBody_groups_mailMember1|null $detailsPostRequestBody_groups_mailMember1 Composed type representation for type DetailsPostRequestBody_groups_mailMember1
    */
    private ?DetailsPostRequestBody_groups_mailMember1 $detailsPostRequestBody_groups_mailMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DetailsPostRequestBody_groups_mail
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DetailsPostRequestBody_groups_mail {
        $result = new DetailsPostRequestBody_groups_mail();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setDetailsPostRequestBodyGroupsMailMember1(new DetailsPostRequestBody_groups_mailMember1());
        }
        return $result;
    }

    /**
     * Gets the detailsPostRequestBody_groups_mailMember1 property value. Composed type representation for type DetailsPostRequestBody_groups_mailMember1
     * @return DetailsPostRequestBody_groups_mailMember1|null
    */
    public function getDetailsPostRequestBodyGroupsMailMember1(): ?DetailsPostRequestBody_groups_mailMember1 {
        return $this->detailsPostRequestBody_groups_mailMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDetailsPostRequestBodyGroupsMailMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDetailsPostRequestBodyGroupsMailMember1());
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
            $writer->writeObjectValue(null, $this->getDetailsPostRequestBodyGroupsMailMember1());
        }
    }

    /**
     * Sets the detailsPostRequestBody_groups_mailMember1 property value. Composed type representation for type DetailsPostRequestBody_groups_mailMember1
     * @param DetailsPostRequestBody_groups_mailMember1|null $value Value to set for the detailsPostRequestBody_groups_mailMember1 property.
    */
    public function setDetailsPostRequestBodyGroupsMailMember1(?DetailsPostRequestBody_groups_mailMember1 $value): void {
        $this->detailsPostRequestBody_groups_mailMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
