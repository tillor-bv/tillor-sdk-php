<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationPatchRequestBody_ibanMember1, string
*/
class OrganizationPatchRequestBody_iban implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationPatchRequestBody_ibanMember1|null $organizationPatchRequestBody_ibanMember1 Composed type representation for type OrganizationPatchRequestBody_ibanMember1
    */
    private ?OrganizationPatchRequestBody_ibanMember1 $organizationPatchRequestBody_ibanMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchRequestBody_iban
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchRequestBody_iban {
        $result = new OrganizationPatchRequestBody_iban();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationPatchRequestBodyIbanMember1(new OrganizationPatchRequestBody_ibanMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationPatchRequestBodyIbanMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationPatchRequestBodyIbanMember1());
        }
        return [];
    }

    /**
     * Gets the organizationPatchRequestBody_ibanMember1 property value. Composed type representation for type OrganizationPatchRequestBody_ibanMember1
     * @return OrganizationPatchRequestBody_ibanMember1|null
    */
    public function getOrganizationPatchRequestBodyIbanMember1(): ?OrganizationPatchRequestBody_ibanMember1 {
        return $this->organizationPatchRequestBody_ibanMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationPatchRequestBodyIbanMember1());
        }
    }

    /**
     * Sets the organizationPatchRequestBody_ibanMember1 property value. Composed type representation for type OrganizationPatchRequestBody_ibanMember1
     * @param OrganizationPatchRequestBody_ibanMember1|null $value Value to set for the organizationPatchRequestBody_ibanMember1 property.
    */
    public function setOrganizationPatchRequestBodyIbanMember1(?OrganizationPatchRequestBody_ibanMember1 $value): void {
        $this->organizationPatchRequestBody_ibanMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
