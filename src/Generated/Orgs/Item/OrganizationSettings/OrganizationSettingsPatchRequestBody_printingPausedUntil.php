<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, OrganizationSettingsPatchRequestBody_printingPausedUntilMember1
*/
class OrganizationSettingsPatchRequestBody_printingPausedUntil implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_printingPausedUntilMember1|null $organizationSettingsPatchRequestBody_printingPausedUntilMember1 Composed type representation for type OrganizationSettingsPatchRequestBody_printingPausedUntilMember1
    */
    private ?OrganizationSettingsPatchRequestBody_printingPausedUntilMember1 $organizationSettingsPatchRequestBody_printingPausedUntilMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_printingPausedUntil
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_printingPausedUntil {
        $result = new OrganizationSettingsPatchRequestBody_printingPausedUntil();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setOrganizationSettingsPatchRequestBodyPrintingPausedUntilMember1(new OrganizationSettingsPatchRequestBody_printingPausedUntilMember1());
        }
        return $result;
    }

    /**
     * Gets the DateTimeOffset property value. Composed type representation for type DateTime
     * @return DateTime|null
    */
    public function getDateTimeOffset(): ?DateTime {
        return $this->dateTimeOffset;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOrganizationSettingsPatchRequestBodyPrintingPausedUntilMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOrganizationSettingsPatchRequestBodyPrintingPausedUntilMember1());
        }
        return [];
    }

    /**
     * Gets the organizationSettingsPatchRequestBody_printingPausedUntilMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_printingPausedUntilMember1
     * @return OrganizationSettingsPatchRequestBody_printingPausedUntilMember1|null
    */
    public function getOrganizationSettingsPatchRequestBodyPrintingPausedUntilMember1(): ?OrganizationSettingsPatchRequestBody_printingPausedUntilMember1 {
        return $this->organizationSettingsPatchRequestBody_printingPausedUntilMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getOrganizationSettingsPatchRequestBodyPrintingPausedUntilMember1());
        }
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

    /**
     * Sets the organizationSettingsPatchRequestBody_printingPausedUntilMember1 property value. Composed type representation for type OrganizationSettingsPatchRequestBody_printingPausedUntilMember1
     * @param OrganizationSettingsPatchRequestBody_printingPausedUntilMember1|null $value Value to set for the organizationSettingsPatchRequestBody_printingPausedUntilMember1 property.
    */
    public function setOrganizationSettingsPatchRequestBodyPrintingPausedUntilMember1(?OrganizationSettingsPatchRequestBody_printingPausedUntilMember1 $value): void {
        $this->organizationSettingsPatchRequestBody_printingPausedUntilMember1 = $value;
    }

}
