<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationPatchRequestBody_vatNumberMember1, string
*/
class OrganizationPatchRequestBody_vatNumber implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationPatchRequestBody_vatNumberMember1|null $organizationPatchRequestBody_vatNumberMember1 Composed type representation for type OrganizationPatchRequestBody_vatNumberMember1
    */
    private ?OrganizationPatchRequestBody_vatNumberMember1 $organizationPatchRequestBody_vatNumberMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchRequestBody_vatNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchRequestBody_vatNumber {
        $result = new OrganizationPatchRequestBody_vatNumber();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationPatchRequestBodyVatNumberMember1(new OrganizationPatchRequestBody_vatNumberMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationPatchRequestBodyVatNumberMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationPatchRequestBodyVatNumberMember1());
        }
        return [];
    }

    /**
     * Gets the organizationPatchRequestBody_vatNumberMember1 property value. Composed type representation for type OrganizationPatchRequestBody_vatNumberMember1
     * @return OrganizationPatchRequestBody_vatNumberMember1|null
    */
    public function getOrganizationPatchRequestBodyVatNumberMember1(): ?OrganizationPatchRequestBody_vatNumberMember1 {
        return $this->organizationPatchRequestBody_vatNumberMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationPatchRequestBodyVatNumberMember1());
        }
    }

    /**
     * Sets the organizationPatchRequestBody_vatNumberMember1 property value. Composed type representation for type OrganizationPatchRequestBody_vatNumberMember1
     * @param OrganizationPatchRequestBody_vatNumberMember1|null $value Value to set for the organizationPatchRequestBody_vatNumberMember1 property.
    */
    public function setOrganizationPatchRequestBodyVatNumberMember1(?OrganizationPatchRequestBody_vatNumberMember1 $value): void {
        $this->organizationPatchRequestBody_vatNumberMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
