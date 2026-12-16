<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationSettingsPatchRequestBody_emailFromMember1, string
*/
class OrganizationSettingsPatchRequestBody_emailFrom implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationSettingsPatchRequestBody_emailFromMember1|null $organizationSettingsPatchRequestBody_emailFromMember1 Composed type representation for type OrganizationSettingsPatchRequestBody_emailFromMember1
    */
    private ?OrganizationSettingsPatchRequestBody_emailFromMember1 $organizationSettingsPatchRequestBody_emailFromMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_emailFrom
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_emailFrom {
        $result = new OrganizationSettingsPatchRequestBody_emailFrom();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationSettingsPatchRequestBodyEmailFromMember1(new OrganizationSettingsPatchRequestBody_emailFromMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationSettingsPatchRequestBodyEmailFromMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationSettingsPatchRequestBodyEmailFromMember1());
        }
        return [];
    }

    /**
     * Gets the organizationSettingsPatchRequestBody_emailFromMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_emailFromMember1
     * @return OrganizationSettingsPatchRequestBody_emailFromMember1|null
    */
    public function getOrganizationSettingsPatchRequestBodyEmailFromMember1(): ?OrganizationSettingsPatchRequestBody_emailFromMember1 {
        return $this->organizationSettingsPatchRequestBody_emailFromMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationSettingsPatchRequestBodyEmailFromMember1());
        }
    }

    /**
     * Sets the organizationSettingsPatchRequestBody_emailFromMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_emailFromMember1
     * @param OrganizationSettingsPatchRequestBody_emailFromMember1|null $value Value to set for the organizationSettingsPatchRequestBody_emailFromMember1 property.
    */
    public function setOrganizationSettingsPatchRequestBodyEmailFromMember1(?OrganizationSettingsPatchRequestBody_emailFromMember1 $value): void {
        $this->organizationSettingsPatchRequestBody_emailFromMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
