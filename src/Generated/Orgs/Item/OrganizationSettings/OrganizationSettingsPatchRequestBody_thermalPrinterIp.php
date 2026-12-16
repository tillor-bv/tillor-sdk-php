<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1, string
*/
class OrganizationSettingsPatchRequestBody_thermalPrinterIp implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1|null $organizationSettingsPatchRequestBody_thermalPrinterIpMember1 Composed type representation for type OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1
    */
    private ?OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1 $organizationSettingsPatchRequestBody_thermalPrinterIpMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_thermalPrinterIp
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_thermalPrinterIp {
        $result = new OrganizationSettingsPatchRequestBody_thermalPrinterIp();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOrganizationSettingsPatchRequestBodyThermalPrinterIpMember1(new OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationSettingsPatchRequestBodyThermalPrinterIpMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationSettingsPatchRequestBodyThermalPrinterIpMember1());
        }
        return [];
    }

    /**
     * Gets the organizationSettingsPatchRequestBody_thermalPrinterIpMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1
     * @return OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1|null
    */
    public function getOrganizationSettingsPatchRequestBodyThermalPrinterIpMember1(): ?OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1 {
        return $this->organizationSettingsPatchRequestBody_thermalPrinterIpMember1;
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
            $writer->writeObjectValue(null, $this->getOrganizationSettingsPatchRequestBodyThermalPrinterIpMember1());
        }
    }

    /**
     * Sets the organizationSettingsPatchRequestBody_thermalPrinterIpMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1
     * @param OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1|null $value Value to set for the organizationSettingsPatchRequestBody_thermalPrinterIpMember1 property.
    */
    public function setOrganizationSettingsPatchRequestBodyThermalPrinterIpMember1(?OrganizationSettingsPatchRequestBody_thermalPrinterIpMember1 $value): void {
        $this->organizationSettingsPatchRequestBody_thermalPrinterIpMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
