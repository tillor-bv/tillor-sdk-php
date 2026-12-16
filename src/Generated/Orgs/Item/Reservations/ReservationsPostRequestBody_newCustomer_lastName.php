<?php

namespace Tillor\Generated\Orgs\Item\Reservations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ReservationsPostRequestBody_newCustomer_lastNameMember1, string
*/
class ReservationsPostRequestBody_newCustomer_lastName implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ReservationsPostRequestBody_newCustomer_lastNameMember1|null $reservationsPostRequestBody_newCustomer_lastNameMember1 Composed type representation for type ReservationsPostRequestBody_newCustomer_lastNameMember1
    */
    private ?ReservationsPostRequestBody_newCustomer_lastNameMember1 $reservationsPostRequestBody_newCustomer_lastNameMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationsPostRequestBody_newCustomer_lastName
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationsPostRequestBody_newCustomer_lastName {
        $result = new ReservationsPostRequestBody_newCustomer_lastName();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setReservationsPostRequestBodyNewCustomerLastNameMember1(new ReservationsPostRequestBody_newCustomer_lastNameMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getReservationsPostRequestBodyNewCustomerLastNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getReservationsPostRequestBodyNewCustomerLastNameMember1());
        }
        return [];
    }

    /**
     * Gets the reservationsPostRequestBody_newCustomer_lastNameMember1 property value. Composed type representation for type ReservationsPostRequestBody_newCustomer_lastNameMember1
     * @return ReservationsPostRequestBody_newCustomer_lastNameMember1|null
    */
    public function getReservationsPostRequestBodyNewCustomerLastNameMember1(): ?ReservationsPostRequestBody_newCustomer_lastNameMember1 {
        return $this->reservationsPostRequestBody_newCustomer_lastNameMember1;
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
            $writer->writeObjectValue(null, $this->getReservationsPostRequestBodyNewCustomerLastNameMember1());
        }
    }

    /**
     * Sets the reservationsPostRequestBody_newCustomer_lastNameMember1 property value. Composed type representation for type ReservationsPostRequestBody_newCustomer_lastNameMember1
     * @param ReservationsPostRequestBody_newCustomer_lastNameMember1|null $value Value to set for the reservationsPostRequestBody_newCustomer_lastNameMember1 property.
    */
    public function setReservationsPostRequestBodyNewCustomerLastNameMember1(?ReservationsPostRequestBody_newCustomer_lastNameMember1 $value): void {
        $this->reservationsPostRequestBody_newCustomer_lastNameMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
