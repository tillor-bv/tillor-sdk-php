<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AccessMethodsPutRequestBody_periodFromMember1, DateTime
*/
class AccessMethodsPutRequestBody_periodFrom implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AccessMethodsPutRequestBody_periodFromMember1|null $accessMethodsPutRequestBody_periodFromMember1 Composed type representation for type AccessMethodsPutRequestBody_periodFromMember1
    */
    private ?AccessMethodsPutRequestBody_periodFromMember1 $accessMethodsPutRequestBody_periodFromMember1 = null;
    
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodsPutRequestBody_periodFrom
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodsPutRequestBody_periodFrom {
        $result = new AccessMethodsPutRequestBody_periodFrom();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setAccessMethodsPutRequestBodyPeriodFromMember1(new AccessMethodsPutRequestBody_periodFromMember1());
        }
        return $result;
    }

    /**
     * Gets the AccessMethodsPutRequestBody_periodFromMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_periodFromMember1
     * @return AccessMethodsPutRequestBody_periodFromMember1|null
    */
    public function getAccessMethodsPutRequestBodyPeriodFromMember1(): ?AccessMethodsPutRequestBody_periodFromMember1 {
        return $this->accessMethodsPutRequestBody_periodFromMember1;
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
        if ($this->getAccessMethodsPutRequestBodyPeriodFromMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAccessMethodsPutRequestBodyPeriodFromMember1());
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
            $writer->writeObjectValue(null, $this->getAccessMethodsPutRequestBodyPeriodFromMember1());
        }
    }

    /**
     * Sets the AccessMethodsPutRequestBody_periodFromMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_periodFromMember1
     * @param AccessMethodsPutRequestBody_periodFromMember1|null $value Value to set for the AccessMethodsPutRequestBody_periodFromMember1 property.
    */
    public function setAccessMethodsPutRequestBodyPeriodFromMember1(?AccessMethodsPutRequestBody_periodFromMember1 $value): void {
        $this->accessMethodsPutRequestBody_periodFromMember1 = $value;
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

}
