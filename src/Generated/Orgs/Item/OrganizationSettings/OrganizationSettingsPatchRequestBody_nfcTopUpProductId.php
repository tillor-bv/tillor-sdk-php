<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1, string
*/
class OrganizationSettingsPatchRequestBody_nfcTopUpProductId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1|null $organizationSettingsPatchRequestBody_nfcTopUpProductIdMember1 Composed type representation for type OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1
    */
    private ?OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1 $organizationSettingsPatchRequestBody_nfcTopUpProductIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_nfcTopUpProductId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_nfcTopUpProductId {
        $result = new OrganizationSettingsPatchRequestBody_nfcTopUpProductId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationSettingsPatchRequestBodyNfcTopUpProductIdMember1(new OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationSettingsPatchRequestBodyNfcTopUpProductIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationSettingsPatchRequestBodyNfcTopUpProductIdMember1());
        }
        return [];
    }

    /**
     * Gets the organizationSettingsPatchRequestBody_nfcTopUpProductIdMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1
     * @return OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1|null
    */
    public function getOrganizationSettingsPatchRequestBodyNfcTopUpProductIdMember1(): ?OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1 {
        return $this->organizationSettingsPatchRequestBody_nfcTopUpProductIdMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationSettingsPatchRequestBodyNfcTopUpProductIdMember1());
        }
    }

    /**
     * Sets the organizationSettingsPatchRequestBody_nfcTopUpProductIdMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1
     * @param OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1|null $value Value to set for the organizationSettingsPatchRequestBody_nfcTopUpProductIdMember1 property.
    */
    public function setOrganizationSettingsPatchRequestBodyNfcTopUpProductIdMember1(?OrganizationSettingsPatchRequestBody_nfcTopUpProductIdMember1 $value): void {
        $this->organizationSettingsPatchRequestBody_nfcTopUpProductIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
