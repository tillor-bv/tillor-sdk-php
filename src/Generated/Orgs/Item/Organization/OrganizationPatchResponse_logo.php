<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationPatchResponse_logoMember1, string
*/
class OrganizationPatchResponse_logo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationPatchResponse_logoMember1|null $organizationPatchResponse_logoMember1 Composed type representation for type OrganizationPatchResponse_logoMember1
    */
    private ?OrganizationPatchResponse_logoMember1 $organizationPatchResponse_logoMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchResponse_logo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchResponse_logo {
        $result = new OrganizationPatchResponse_logo();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationPatchResponseLogoMember1(new OrganizationPatchResponse_logoMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationPatchResponseLogoMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationPatchResponseLogoMember1());
        }
        return [];
    }

    /**
     * Gets the organizationPatchResponse_logoMember1 property value. Composed type representation for type OrganizationPatchResponse_logoMember1
     * @return OrganizationPatchResponse_logoMember1|null
    */
    public function getOrganizationPatchResponseLogoMember1(): ?OrganizationPatchResponse_logoMember1 {
        return $this->organizationPatchResponse_logoMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationPatchResponseLogoMember1());
        }
    }

    /**
     * Sets the organizationPatchResponse_logoMember1 property value. Composed type representation for type OrganizationPatchResponse_logoMember1
     * @param OrganizationPatchResponse_logoMember1|null $value Value to set for the organizationPatchResponse_logoMember1 property.
    */
    public function setOrganizationPatchResponseLogoMember1(?OrganizationPatchResponse_logoMember1 $value): void {
        $this->organizationPatchResponse_logoMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
