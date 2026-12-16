<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\RegisterProvision;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, RegisterProvisionPostResponse_tag_blockedAtMember1
*/
class RegisterProvisionPostResponse_tag_blockedAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var RegisterProvisionPostResponse_tag_blockedAtMember1|null $registerProvisionPostResponse_tag_blockedAtMember1 Composed type representation for type RegisterProvisionPostResponse_tag_blockedAtMember1
    */
    private ?RegisterProvisionPostResponse_tag_blockedAtMember1 $registerProvisionPostResponse_tag_blockedAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RegisterProvisionPostResponse_tag_blockedAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RegisterProvisionPostResponse_tag_blockedAt {
        $result = new RegisterProvisionPostResponse_tag_blockedAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setRegisterProvisionPostResponseTagBlockedAtMember1(new RegisterProvisionPostResponse_tag_blockedAtMember1());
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
        if ($this->getRegisterProvisionPostResponseTagBlockedAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getRegisterProvisionPostResponseTagBlockedAtMember1());
        }
        return [];
    }

    /**
     * Gets the registerProvisionPostResponse_tag_blockedAtMember1 property value. Composed type representation for type RegisterProvisionPostResponse_tag_blockedAtMember1
     * @return RegisterProvisionPostResponse_tag_blockedAtMember1|null
    */
    public function getRegisterProvisionPostResponseTagBlockedAtMember1(): ?RegisterProvisionPostResponse_tag_blockedAtMember1 {
        return $this->registerProvisionPostResponse_tag_blockedAtMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getRegisterProvisionPostResponseTagBlockedAtMember1());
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
     * Sets the registerProvisionPostResponse_tag_blockedAtMember1 property value. Composed type representation for type RegisterProvisionPostResponse_tag_blockedAtMember1
     * @param RegisterProvisionPostResponse_tag_blockedAtMember1|null $value Value to set for the registerProvisionPostResponse_tag_blockedAtMember1 property.
    */
    public function setRegisterProvisionPostResponseTagBlockedAtMember1(?RegisterProvisionPostResponse_tag_blockedAtMember1 $value): void {
        $this->registerProvisionPostResponse_tag_blockedAtMember1 = $value;
    }

}
