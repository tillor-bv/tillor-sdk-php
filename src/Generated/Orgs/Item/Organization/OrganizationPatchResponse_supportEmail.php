<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationPatchResponse_supportEmailMember1, string
*/
class OrganizationPatchResponse_supportEmail implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationPatchResponse_supportEmailMember1|null $organizationPatchResponse_supportEmailMember1 Composed type representation for type OrganizationPatchResponse_supportEmailMember1
    */
    private ?OrganizationPatchResponse_supportEmailMember1 $organizationPatchResponse_supportEmailMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchResponse_supportEmail
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchResponse_supportEmail {
        $result = new OrganizationPatchResponse_supportEmail();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationPatchResponseSupportEmailMember1(new OrganizationPatchResponse_supportEmailMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationPatchResponseSupportEmailMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationPatchResponseSupportEmailMember1());
        }
        return [];
    }

    /**
     * Gets the organizationPatchResponse_supportEmailMember1 property value. Composed type representation for type OrganizationPatchResponse_supportEmailMember1
     * @return OrganizationPatchResponse_supportEmailMember1|null
    */
    public function getOrganizationPatchResponseSupportEmailMember1(): ?OrganizationPatchResponse_supportEmailMember1 {
        return $this->organizationPatchResponse_supportEmailMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationPatchResponseSupportEmailMember1());
        }
    }

    /**
     * Sets the organizationPatchResponse_supportEmailMember1 property value. Composed type representation for type OrganizationPatchResponse_supportEmailMember1
     * @param OrganizationPatchResponse_supportEmailMember1|null $value Value to set for the organizationPatchResponse_supportEmailMember1 property.
    */
    public function setOrganizationPatchResponseSupportEmailMember1(?OrganizationPatchResponse_supportEmailMember1 $value): void {
        $this->organizationPatchResponse_supportEmailMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
