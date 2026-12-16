<?php

namespace Tillor\Generated\Orgs\Item\Reservations;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, ReservationsPostRequestBody_checkOutMember1
*/
class ReservationsPostRequestBody_checkOut implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var ReservationsPostRequestBody_checkOutMember1|null $reservationsPostRequestBody_checkOutMember1 Composed type representation for type ReservationsPostRequestBody_checkOutMember1
    */
    private ?ReservationsPostRequestBody_checkOutMember1 $reservationsPostRequestBody_checkOutMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationsPostRequestBody_checkOut
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationsPostRequestBody_checkOut {
        $result = new ReservationsPostRequestBody_checkOut();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setReservationsPostRequestBodyCheckOutMember1(new ReservationsPostRequestBody_checkOutMember1());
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
        if ($this->getReservationsPostRequestBodyCheckOutMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getReservationsPostRequestBodyCheckOutMember1());
        }
        return [];
    }

    /**
     * Gets the reservationsPostRequestBody_checkOutMember1 property value. Composed type representation for type ReservationsPostRequestBody_checkOutMember1
     * @return ReservationsPostRequestBody_checkOutMember1|null
    */
    public function getReservationsPostRequestBodyCheckOutMember1(): ?ReservationsPostRequestBody_checkOutMember1 {
        return $this->reservationsPostRequestBody_checkOutMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getReservationsPostRequestBodyCheckOutMember1());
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
     * Sets the reservationsPostRequestBody_checkOutMember1 property value. Composed type representation for type ReservationsPostRequestBody_checkOutMember1
     * @param ReservationsPostRequestBody_checkOutMember1|null $value Value to set for the reservationsPostRequestBody_checkOutMember1 property.
    */
    public function setReservationsPostRequestBodyCheckOutMember1(?ReservationsPostRequestBody_checkOutMember1 $value): void {
        $this->reservationsPostRequestBody_checkOutMember1 = $value;
    }

}
