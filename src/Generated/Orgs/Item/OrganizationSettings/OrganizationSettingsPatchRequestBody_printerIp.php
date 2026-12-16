<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationSettingsPatchRequestBody_printerIpMember1, string
*/
class OrganizationSettingsPatchRequestBody_printerIp implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationSettingsPatchRequestBody_printerIpMember1|null $organizationSettingsPatchRequestBody_printerIpMember1 Composed type representation for type OrganizationSettingsPatchRequestBody_printerIpMember1
    */
    private ?OrganizationSettingsPatchRequestBody_printerIpMember1 $organizationSettingsPatchRequestBody_printerIpMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_printerIp
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_printerIp {
        $result = new OrganizationSettingsPatchRequestBody_printerIp();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationSettingsPatchRequestBodyPrinterIpMember1(new OrganizationSettingsPatchRequestBody_printerIpMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationSettingsPatchRequestBodyPrinterIpMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationSettingsPatchRequestBodyPrinterIpMember1());
        }
        return [];
    }

    /**
     * Gets the organizationSettingsPatchRequestBody_printerIpMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_printerIpMember1
     * @return OrganizationSettingsPatchRequestBody_printerIpMember1|null
    */
    public function getOrganizationSettingsPatchRequestBodyPrinterIpMember1(): ?OrganizationSettingsPatchRequestBody_printerIpMember1 {
        return $this->organizationSettingsPatchRequestBody_printerIpMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationSettingsPatchRequestBodyPrinterIpMember1());
        }
    }

    /**
     * Sets the organizationSettingsPatchRequestBody_printerIpMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_printerIpMember1
     * @param OrganizationSettingsPatchRequestBody_printerIpMember1|null $value Value to set for the organizationSettingsPatchRequestBody_printerIpMember1 property.
    */
    public function setOrganizationSettingsPatchRequestBodyPrinterIpMember1(?OrganizationSettingsPatchRequestBody_printerIpMember1 $value): void {
        $this->organizationSettingsPatchRequestBody_printerIpMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
