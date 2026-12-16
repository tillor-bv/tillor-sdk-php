<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationPatchRequestBody_websiteMember1, string
*/
class OrganizationPatchRequestBody_website implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationPatchRequestBody_websiteMember1|null $organizationPatchRequestBody_websiteMember1 Composed type representation for type OrganizationPatchRequestBody_websiteMember1
    */
    private ?OrganizationPatchRequestBody_websiteMember1 $organizationPatchRequestBody_websiteMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchRequestBody_website
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchRequestBody_website {
        $result = new OrganizationPatchRequestBody_website();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationPatchRequestBodyWebsiteMember1(new OrganizationPatchRequestBody_websiteMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationPatchRequestBodyWebsiteMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationPatchRequestBodyWebsiteMember1());
        }
        return [];
    }

    /**
     * Gets the organizationPatchRequestBody_websiteMember1 property value. Composed type representation for type OrganizationPatchRequestBody_websiteMember1
     * @return OrganizationPatchRequestBody_websiteMember1|null
    */
    public function getOrganizationPatchRequestBodyWebsiteMember1(): ?OrganizationPatchRequestBody_websiteMember1 {
        return $this->organizationPatchRequestBody_websiteMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationPatchRequestBodyWebsiteMember1());
        }
    }

    /**
     * Sets the organizationPatchRequestBody_websiteMember1 property value. Composed type representation for type OrganizationPatchRequestBody_websiteMember1
     * @param OrganizationPatchRequestBody_websiteMember1|null $value Value to set for the organizationPatchRequestBody_websiteMember1 property.
    */
    public function setOrganizationPatchRequestBodyWebsiteMember1(?OrganizationPatchRequestBody_websiteMember1 $value): void {
        $this->organizationPatchRequestBody_websiteMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
