<?php

namespace Tillor\Generated\Orgs\Item\Reservations\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, PutRequestBody_checkOutMember1
*/
class PutRequestBody_checkOut implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var PutRequestBody_checkOutMember1|null $putRequestBody_checkOutMember1 Composed type representation for type PutRequestBody_checkOutMember1
    */
    private ?PutRequestBody_checkOutMember1 $putRequestBody_checkOutMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody_checkOut
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody_checkOut {
        $result = new PutRequestBody_checkOut();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setPutRequestBodyCheckOutMember1(new PutRequestBody_checkOutMember1());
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
        if ($this->getPutRequestBodyCheckOutMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPutRequestBodyCheckOutMember1());
        }
        return [];
    }

    /**
     * Gets the PutRequestBody_checkOutMember1 property value. Composed type representation for type PutRequestBody_checkOutMember1
     * @return PutRequestBody_checkOutMember1|null
    */
    public function getPutRequestBodyCheckOutMember1(): ?PutRequestBody_checkOutMember1 {
        return $this->putRequestBody_checkOutMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getPutRequestBodyCheckOutMember1());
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
     * Sets the PutRequestBody_checkOutMember1 property value. Composed type representation for type PutRequestBody_checkOutMember1
     * @param PutRequestBody_checkOutMember1|null $value Value to set for the PutRequestBody_checkOutMember1 property.
    */
    public function setPutRequestBodyCheckOutMember1(?PutRequestBody_checkOutMember1 $value): void {
        $this->putRequestBody_checkOutMember1 = $value;
    }

}
