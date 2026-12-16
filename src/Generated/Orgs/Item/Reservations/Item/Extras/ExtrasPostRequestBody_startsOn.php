<?php

namespace Tillor\Generated\Orgs\Item\Reservations\Item\Extras;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, ExtrasPostRequestBody_startsOnMember1
*/
class ExtrasPostRequestBody_startsOn implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var ExtrasPostRequestBody_startsOnMember1|null $extrasPostRequestBody_startsOnMember1 Composed type representation for type ExtrasPostRequestBody_startsOnMember1
    */
    private ?ExtrasPostRequestBody_startsOnMember1 $extrasPostRequestBody_startsOnMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtrasPostRequestBody_startsOn
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtrasPostRequestBody_startsOn {
        $result = new ExtrasPostRequestBody_startsOn();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setExtrasPostRequestBodyStartsOnMember1(new ExtrasPostRequestBody_startsOnMember1());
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
     * Gets the extrasPostRequestBody_startsOnMember1 property value. Composed type representation for type ExtrasPostRequestBody_startsOnMember1
     * @return ExtrasPostRequestBody_startsOnMember1|null
    */
    public function getExtrasPostRequestBodyStartsOnMember1(): ?ExtrasPostRequestBody_startsOnMember1 {
        return $this->extrasPostRequestBody_startsOnMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExtrasPostRequestBodyStartsOnMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExtrasPostRequestBodyStartsOnMember1());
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
            $writer->writeObjectValue(null, $this->getExtrasPostRequestBodyStartsOnMember1());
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
     * Sets the extrasPostRequestBody_startsOnMember1 property value. Composed type representation for type ExtrasPostRequestBody_startsOnMember1
     * @param ExtrasPostRequestBody_startsOnMember1|null $value Value to set for the extrasPostRequestBody_startsOnMember1 property.
    */
    public function setExtrasPostRequestBodyStartsOnMember1(?ExtrasPostRequestBody_startsOnMember1 $value): void {
        $this->extrasPostRequestBody_startsOnMember1 = $value;
    }

}
