<?php

namespace Tillor\Generated\Orgs\Item\Reservations\Item\Extras;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, ExtrasPostRequestBody_endsOnMember1
*/
class ExtrasPostRequestBody_endsOn implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var ExtrasPostRequestBody_endsOnMember1|null $extrasPostRequestBody_endsOnMember1 Composed type representation for type ExtrasPostRequestBody_endsOnMember1
    */
    private ?ExtrasPostRequestBody_endsOnMember1 $extrasPostRequestBody_endsOnMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtrasPostRequestBody_endsOn
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtrasPostRequestBody_endsOn {
        $result = new ExtrasPostRequestBody_endsOn();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setExtrasPostRequestBodyEndsOnMember1(new ExtrasPostRequestBody_endsOnMember1());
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
     * Gets the extrasPostRequestBody_endsOnMember1 property value. Composed type representation for type ExtrasPostRequestBody_endsOnMember1
     * @return ExtrasPostRequestBody_endsOnMember1|null
    */
    public function getExtrasPostRequestBodyEndsOnMember1(): ?ExtrasPostRequestBody_endsOnMember1 {
        return $this->extrasPostRequestBody_endsOnMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExtrasPostRequestBodyEndsOnMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExtrasPostRequestBodyEndsOnMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getExtrasPostRequestBodyEndsOnMember1());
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
     * Sets the extrasPostRequestBody_endsOnMember1 property value. Composed type representation for type ExtrasPostRequestBody_endsOnMember1
     * @param ExtrasPostRequestBody_endsOnMember1|null $value Value to set for the extrasPostRequestBody_endsOnMember1 property.
    */
    public function setExtrasPostRequestBodyEndsOnMember1(?ExtrasPostRequestBody_endsOnMember1 $value): void {
        $this->extrasPostRequestBody_endsOnMember1 = $value;
    }

}
