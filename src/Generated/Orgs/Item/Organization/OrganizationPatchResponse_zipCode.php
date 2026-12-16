<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationPatchResponse_zipCodeMember1, string
*/
class OrganizationPatchResponse_zipCode implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationPatchResponse_zipCodeMember1|null $organizationPatchResponse_zipCodeMember1 Composed type representation for type OrganizationPatchResponse_zipCodeMember1
    */
    private ?OrganizationPatchResponse_zipCodeMember1 $organizationPatchResponse_zipCodeMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchResponse_zipCode
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchResponse_zipCode {
        $result = new OrganizationPatchResponse_zipCode();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationPatchResponseZipCodeMember1(new OrganizationPatchResponse_zipCodeMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationPatchResponseZipCodeMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationPatchResponseZipCodeMember1());
        }
        return [];
    }

    /**
     * Gets the organizationPatchResponse_zipCodeMember1 property value. Composed type representation for type OrganizationPatchResponse_zipCodeMember1
     * @return OrganizationPatchResponse_zipCodeMember1|null
    */
    public function getOrganizationPatchResponseZipCodeMember1(): ?OrganizationPatchResponse_zipCodeMember1 {
        return $this->organizationPatchResponse_zipCodeMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationPatchResponseZipCodeMember1());
        }
    }

    /**
     * Sets the organizationPatchResponse_zipCodeMember1 property value. Composed type representation for type OrganizationPatchResponse_zipCodeMember1
     * @param OrganizationPatchResponse_zipCodeMember1|null $value Value to set for the organizationPatchResponse_zipCodeMember1 property.
    */
    public function setOrganizationPatchResponseZipCodeMember1(?OrganizationPatchResponse_zipCodeMember1 $value): void {
        $this->organizationPatchResponse_zipCodeMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
