<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationSettingsPatchRequestBody_accessPointLocationMember1, OrganizationSettingsPatchRequestBody_accessPointLocationMember2
*/
class OrganizationSettingsPatchRequestBody_accessPointLocation implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationSettingsPatchRequestBody_accessPointLocationMember1|null $organizationSettingsPatchRequestBody_accessPointLocationMember1 Composed type representation for type OrganizationSettingsPatchRequestBody_accessPointLocationMember1
    */
    private ?OrganizationSettingsPatchRequestBody_accessPointLocationMember1 $organizationSettingsPatchRequestBody_accessPointLocationMember1 = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_accessPointLocationMember2|null $organizationSettingsPatchRequestBody_accessPointLocationMember2 Composed type representation for type OrganizationSettingsPatchRequestBody_accessPointLocationMember2
    */
    private ?OrganizationSettingsPatchRequestBody_accessPointLocationMember2 $organizationSettingsPatchRequestBody_accessPointLocationMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_accessPointLocation
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_accessPointLocation {
        $result = new OrganizationSettingsPatchRequestBody_accessPointLocation();
        $result->setOrganizationSettingsPatchRequestBodyAccessPointLocationMember1(new OrganizationSettingsPatchRequestBody_accessPointLocationMember1());
        $result->setOrganizationSettingsPatchRequestBodyAccessPointLocationMember2(new OrganizationSettingsPatchRequestBody_accessPointLocationMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationSettingsPatchRequestBodyAccessPointLocationMember1() !== null || $this->getOrganizationSettingsPatchRequestBodyAccessPointLocationMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationSettingsPatchRequestBodyAccessPointLocationMember1(), $this->getOrganizationSettingsPatchRequestBodyAccessPointLocationMember2());
        }
        return [];
    }

    /**
     * Gets the organizationSettingsPatchRequestBody_accessPointLocationMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_accessPointLocationMember1
     * @return OrganizationSettingsPatchRequestBody_accessPointLocationMember1|null
    */
    public function getOrganizationSettingsPatchRequestBodyAccessPointLocationMember1(): ?OrganizationSettingsPatchRequestBody_accessPointLocationMember1 {
        return $this->organizationSettingsPatchRequestBody_accessPointLocationMember1;
    }

    /**
     * Gets the organizationSettingsPatchRequestBody_accessPointLocationMember2 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_accessPointLocationMember2
     * @return OrganizationSettingsPatchRequestBody_accessPointLocationMember2|null
    */
    public function getOrganizationSettingsPatchRequestBodyAccessPointLocationMember2(): ?OrganizationSettingsPatchRequestBody_accessPointLocationMember2 {
        return $this->organizationSettingsPatchRequestBody_accessPointLocationMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOrganizationSettingsPatchRequestBodyAccessPointLocationMember1(), $this->getOrganizationSettingsPatchRequestBodyAccessPointLocationMember2());
    }

    /**
     * Sets the organizationSettingsPatchRequestBody_accessPointLocationMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_accessPointLocationMember1
     * @param OrganizationSettingsPatchRequestBody_accessPointLocationMember1|null $value Value to set for the organizationSettingsPatchRequestBody_accessPointLocationMember1 property.
    */
    public function setOrganizationSettingsPatchRequestBodyAccessPointLocationMember1(?OrganizationSettingsPatchRequestBody_accessPointLocationMember1 $value): void {
        $this->organizationSettingsPatchRequestBody_accessPointLocationMember1 = $value;
    }

    /**
     * Sets the organizationSettingsPatchRequestBody_accessPointLocationMember2 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_accessPointLocationMember2
     * @param OrganizationSettingsPatchRequestBody_accessPointLocationMember2|null $value Value to set for the organizationSettingsPatchRequestBody_accessPointLocationMember2 property.
    */
    public function setOrganizationSettingsPatchRequestBodyAccessPointLocationMember2(?OrganizationSettingsPatchRequestBody_accessPointLocationMember2 $value): void {
        $this->organizationSettingsPatchRequestBody_accessPointLocationMember2 = $value;
    }

}
