<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationPatchResponse_emailMember1, string
*/
class OrganizationPatchResponse_email implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationPatchResponse_emailMember1|null $organizationPatchResponse_emailMember1 Composed type representation for type OrganizationPatchResponse_emailMember1
    */
    private ?OrganizationPatchResponse_emailMember1 $organizationPatchResponse_emailMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchResponse_email
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchResponse_email {
        $result = new OrganizationPatchResponse_email();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationPatchResponseEmailMember1(new OrganizationPatchResponse_emailMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationPatchResponseEmailMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationPatchResponseEmailMember1());
        }
        return [];
    }

    /**
     * Gets the organizationPatchResponse_emailMember1 property value. Composed type representation for type OrganizationPatchResponse_emailMember1
     * @return OrganizationPatchResponse_emailMember1|null
    */
    public function getOrganizationPatchResponseEmailMember1(): ?OrganizationPatchResponse_emailMember1 {
        return $this->organizationPatchResponse_emailMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationPatchResponseEmailMember1());
        }
    }

    /**
     * Sets the organizationPatchResponse_emailMember1 property value. Composed type representation for type OrganizationPatchResponse_emailMember1
     * @param OrganizationPatchResponse_emailMember1|null $value Value to set for the organizationPatchResponse_emailMember1 property.
    */
    public function setOrganizationPatchResponseEmailMember1(?OrganizationPatchResponse_emailMember1 $value): void {
        $this->organizationPatchResponse_emailMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
