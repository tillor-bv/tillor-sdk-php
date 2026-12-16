<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AccessMethodsPutRequestBody_periodToMember1, DateTime
*/
class AccessMethodsPutRequestBody_periodTo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AccessMethodsPutRequestBody_periodToMember1|null $accessMethodsPutRequestBody_periodToMember1 Composed type representation for type AccessMethodsPutRequestBody_periodToMember1
    */
    private ?AccessMethodsPutRequestBody_periodToMember1 $accessMethodsPutRequestBody_periodToMember1 = null;
    
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodsPutRequestBody_periodTo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodsPutRequestBody_periodTo {
        $result = new AccessMethodsPutRequestBody_periodTo();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setAccessMethodsPutRequestBodyPeriodToMember1(new AccessMethodsPutRequestBody_periodToMember1());
        }
        return $result;
    }

    /**
     * Gets the AccessMethodsPutRequestBody_periodToMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_periodToMember1
     * @return AccessMethodsPutRequestBody_periodToMember1|null
    */
    public function getAccessMethodsPutRequestBodyPeriodToMember1(): ?AccessMethodsPutRequestBody_periodToMember1 {
        return $this->accessMethodsPutRequestBody_periodToMember1;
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
        if ($this->getAccessMethodsPutRequestBodyPeriodToMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAccessMethodsPutRequestBodyPeriodToMember1());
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
            $writer->writeObjectValue(null, $this->getAccessMethodsPutRequestBodyPeriodToMember1());
        }
    }

    /**
     * Sets the AccessMethodsPutRequestBody_periodToMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_periodToMember1
     * @param AccessMethodsPutRequestBody_periodToMember1|null $value Value to set for the AccessMethodsPutRequestBody_periodToMember1 property.
    */
    public function setAccessMethodsPutRequestBodyPeriodToMember1(?AccessMethodsPutRequestBody_periodToMember1 $value): void {
        $this->accessMethodsPutRequestBody_periodToMember1 = $value;
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

}
