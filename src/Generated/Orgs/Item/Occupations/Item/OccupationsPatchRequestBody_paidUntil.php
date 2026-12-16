<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, OccupationsPatchRequestBody_paidUntilMember1
*/
class OccupationsPatchRequestBody_paidUntil implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var OccupationsPatchRequestBody_paidUntilMember1|null $occupationsPatchRequestBody_paidUntilMember1 Composed type representation for type OccupationsPatchRequestBody_paidUntilMember1
    */
    private ?OccupationsPatchRequestBody_paidUntilMember1 $occupationsPatchRequestBody_paidUntilMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsPatchRequestBody_paidUntil
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsPatchRequestBody_paidUntil {
        $result = new OccupationsPatchRequestBody_paidUntil();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setOccupationsPatchRequestBodyPaidUntilMember1(new OccupationsPatchRequestBody_paidUntilMember1());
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
        if ($this->getOccupationsPatchRequestBodyPaidUntilMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsPatchRequestBodyPaidUntilMember1());
        }
        return [];
    }

    /**
     * Gets the OccupationsPatchRequestBody_paidUntilMember1 property value. Composed type representation for type OccupationsPatchRequestBody_paidUntilMember1
     * @return OccupationsPatchRequestBody_paidUntilMember1|null
    */
    public function getOccupationsPatchRequestBodyPaidUntilMember1(): ?OccupationsPatchRequestBody_paidUntilMember1 {
        return $this->occupationsPatchRequestBody_paidUntilMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getOccupationsPatchRequestBodyPaidUntilMember1());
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
     * Sets the OccupationsPatchRequestBody_paidUntilMember1 property value. Composed type representation for type OccupationsPatchRequestBody_paidUntilMember1
     * @param OccupationsPatchRequestBody_paidUntilMember1|null $value Value to set for the OccupationsPatchRequestBody_paidUntilMember1 property.
    */
    public function setOccupationsPatchRequestBodyPaidUntilMember1(?OccupationsPatchRequestBody_paidUntilMember1 $value): void {
        $this->occupationsPatchRequestBody_paidUntilMember1 = $value;
    }

}
