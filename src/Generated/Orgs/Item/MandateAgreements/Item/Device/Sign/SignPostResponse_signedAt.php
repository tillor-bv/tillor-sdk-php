<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device\Sign;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, SignPostResponse_signedAtMember1
*/
class SignPostResponse_signedAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var SignPostResponse_signedAtMember1|null $signPostResponse_signedAtMember1 Composed type representation for type SignPostResponse_signedAtMember1
    */
    private ?SignPostResponse_signedAtMember1 $signPostResponse_signedAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SignPostResponse_signedAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SignPostResponse_signedAt {
        $result = new SignPostResponse_signedAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setSignPostResponseSignedAtMember1(new SignPostResponse_signedAtMember1());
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
        if ($this->getSignPostResponseSignedAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSignPostResponseSignedAtMember1());
        }
        return [];
    }

    /**
     * Gets the signPostResponse_signedAtMember1 property value. Composed type representation for type SignPostResponse_signedAtMember1
     * @return SignPostResponse_signedAtMember1|null
    */
    public function getSignPostResponseSignedAtMember1(): ?SignPostResponse_signedAtMember1 {
        return $this->signPostResponse_signedAtMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getSignPostResponseSignedAtMember1());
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
     * Sets the signPostResponse_signedAtMember1 property value. Composed type representation for type SignPostResponse_signedAtMember1
     * @param SignPostResponse_signedAtMember1|null $value Value to set for the signPostResponse_signedAtMember1 property.
    */
    public function setSignPostResponseSignedAtMember1(?SignPostResponse_signedAtMember1 $value): void {
        $this->signPostResponse_signedAtMember1 = $value;
    }

}
