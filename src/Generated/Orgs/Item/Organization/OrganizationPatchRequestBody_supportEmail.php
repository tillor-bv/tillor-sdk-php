<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationPatchRequestBody_supportEmailMember1, string
*/
class OrganizationPatchRequestBody_supportEmail implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationPatchRequestBody_supportEmailMember1|null $organizationPatchRequestBody_supportEmailMember1 Composed type representation for type OrganizationPatchRequestBody_supportEmailMember1
    */
    private ?OrganizationPatchRequestBody_supportEmailMember1 $organizationPatchRequestBody_supportEmailMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchRequestBody_supportEmail
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchRequestBody_supportEmail {
        $result = new OrganizationPatchRequestBody_supportEmail();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationPatchRequestBodySupportEmailMember1(new OrganizationPatchRequestBody_supportEmailMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationPatchRequestBodySupportEmailMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationPatchRequestBodySupportEmailMember1());
        }
        return [];
    }

    /**
     * Gets the organizationPatchRequestBody_supportEmailMember1 property value. Composed type representation for type OrganizationPatchRequestBody_supportEmailMember1
     * @return OrganizationPatchRequestBody_supportEmailMember1|null
    */
    public function getOrganizationPatchRequestBodySupportEmailMember1(): ?OrganizationPatchRequestBody_supportEmailMember1 {
        return $this->organizationPatchRequestBody_supportEmailMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationPatchRequestBodySupportEmailMember1());
        }
    }

    /**
     * Sets the organizationPatchRequestBody_supportEmailMember1 property value. Composed type representation for type OrganizationPatchRequestBody_supportEmailMember1
     * @param OrganizationPatchRequestBody_supportEmailMember1|null $value Value to set for the organizationPatchRequestBody_supportEmailMember1 property.
    */
    public function setOrganizationPatchRequestBodySupportEmailMember1(?OrganizationPatchRequestBody_supportEmailMember1 $value): void {
        $this->organizationPatchRequestBody_supportEmailMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
