<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationPatchRequestBody_cityMember1, string
*/
class OrganizationPatchRequestBody_city implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationPatchRequestBody_cityMember1|null $organizationPatchRequestBody_cityMember1 Composed type representation for type OrganizationPatchRequestBody_cityMember1
    */
    private ?OrganizationPatchRequestBody_cityMember1 $organizationPatchRequestBody_cityMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchRequestBody_city
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchRequestBody_city {
        $result = new OrganizationPatchRequestBody_city();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationPatchRequestBodyCityMember1(new OrganizationPatchRequestBody_cityMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationPatchRequestBodyCityMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationPatchRequestBodyCityMember1());
        }
        return [];
    }

    /**
     * Gets the organizationPatchRequestBody_cityMember1 property value. Composed type representation for type OrganizationPatchRequestBody_cityMember1
     * @return OrganizationPatchRequestBody_cityMember1|null
    */
    public function getOrganizationPatchRequestBodyCityMember1(): ?OrganizationPatchRequestBody_cityMember1 {
        return $this->organizationPatchRequestBody_cityMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationPatchRequestBodyCityMember1());
        }
    }

    /**
     * Sets the organizationPatchRequestBody_cityMember1 property value. Composed type representation for type OrganizationPatchRequestBody_cityMember1
     * @param OrganizationPatchRequestBody_cityMember1|null $value Value to set for the organizationPatchRequestBody_cityMember1 property.
    */
    public function setOrganizationPatchRequestBodyCityMember1(?OrganizationPatchRequestBody_cityMember1 $value): void {
        $this->organizationPatchRequestBody_cityMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
