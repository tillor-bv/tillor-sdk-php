<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1
*/
class OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1|null $organizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1 Composed type representation for type OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1
    */
    private ?OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1 $organizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount {
        $result = new OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setOrganizationSettingsPatchRequestBodyAutoGenerateUtilityInvoicesMinimumAmountMember1(new OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1());
        }
        return $result;
    }

    /**
     * Gets the double property value. Composed type representation for type float
     * @return float|null
    */
    public function getDouble(): ?float {
        return $this->double;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationSettingsPatchRequestBodyAutoGenerateUtilityInvoicesMinimumAmountMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationSettingsPatchRequestBodyAutoGenerateUtilityInvoicesMinimumAmountMember1());
        }
        return [];
    }

    /**
     * Gets the organizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1
     * @return OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1|null
    */
    public function getOrganizationSettingsPatchRequestBodyAutoGenerateUtilityInvoicesMinimumAmountMember1(): ?OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1 {
        return $this->organizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getOrganizationSettingsPatchRequestBodyAutoGenerateUtilityInvoicesMinimumAmountMember1());
        }
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

    /**
     * Sets the organizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1
     * @param OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1|null $value Value to set for the organizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1 property.
    */
    public function setOrganizationSettingsPatchRequestBodyAutoGenerateUtilityInvoicesMinimumAmountMember1(?OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1 $value): void {
        $this->organizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmountMember1 = $value;
    }

}
