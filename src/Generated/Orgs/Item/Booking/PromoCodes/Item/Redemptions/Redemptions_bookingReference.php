<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes\Item\Redemptions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Redemptions_bookingReferenceMember1, string
*/
class Redemptions_bookingReference implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Redemptions_bookingReferenceMember1|null $redemptions_bookingReferenceMember1 Composed type representation for type Redemptions_bookingReferenceMember1
    */
    private ?Redemptions_bookingReferenceMember1 $redemptions_bookingReferenceMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Redemptions_bookingReference
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Redemptions_bookingReference {
        $result = new Redemptions_bookingReference();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setRedemptionsBookingReferenceMember1(new Redemptions_bookingReferenceMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getRedemptionsBookingReferenceMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getRedemptionsBookingReferenceMember1());
        }
        return [];
    }

    /**
     * Gets the redemptions_bookingReferenceMember1 property value. Composed type representation for type Redemptions_bookingReferenceMember1
     * @return Redemptions_bookingReferenceMember1|null
    */
    public function getRedemptionsBookingReferenceMember1(): ?Redemptions_bookingReferenceMember1 {
        return $this->redemptions_bookingReferenceMember1;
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
            $writer->writeObjectValue(null, $this->getRedemptionsBookingReferenceMember1());
        }
    }

    /**
     * Sets the redemptions_bookingReferenceMember1 property value. Composed type representation for type Redemptions_bookingReferenceMember1
     * @param Redemptions_bookingReferenceMember1|null $value Value to set for the redemptions_bookingReferenceMember1 property.
    */
    public function setRedemptionsBookingReferenceMember1(?Redemptions_bookingReferenceMember1 $value): void {
        $this->redemptions_bookingReferenceMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
