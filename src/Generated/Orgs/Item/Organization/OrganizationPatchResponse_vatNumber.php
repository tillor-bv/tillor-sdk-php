<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationPatchResponse_vatNumberMember1, string
*/
class OrganizationPatchResponse_vatNumber implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationPatchResponse_vatNumberMember1|null $organizationPatchResponse_vatNumberMember1 Composed type representation for type OrganizationPatchResponse_vatNumberMember1
    */
    private ?OrganizationPatchResponse_vatNumberMember1 $organizationPatchResponse_vatNumberMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchResponse_vatNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchResponse_vatNumber {
        $result = new OrganizationPatchResponse_vatNumber();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationPatchResponseVatNumberMember1(new OrganizationPatchResponse_vatNumberMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationPatchResponseVatNumberMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationPatchResponseVatNumberMember1());
        }
        return [];
    }

    /**
     * Gets the organizationPatchResponse_vatNumberMember1 property value. Composed type representation for type OrganizationPatchResponse_vatNumberMember1
     * @return OrganizationPatchResponse_vatNumberMember1|null
    */
    public function getOrganizationPatchResponseVatNumberMember1(): ?OrganizationPatchResponse_vatNumberMember1 {
        return $this->organizationPatchResponse_vatNumberMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationPatchResponseVatNumberMember1());
        }
    }

    /**
     * Sets the organizationPatchResponse_vatNumberMember1 property value. Composed type representation for type OrganizationPatchResponse_vatNumberMember1
     * @param OrganizationPatchResponse_vatNumberMember1|null $value Value to set for the organizationPatchResponse_vatNumberMember1 property.
    */
    public function setOrganizationPatchResponseVatNumberMember1(?OrganizationPatchResponse_vatNumberMember1 $value): void {
        $this->organizationPatchResponse_vatNumberMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
