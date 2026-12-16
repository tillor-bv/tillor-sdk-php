<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\CardLink;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CardLinkGetResponse_ndefUrlSeenAtMember1, DateTime
*/
class CardLinkGetResponse_ndefUrlSeenAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CardLinkGetResponse_ndefUrlSeenAtMember1|null $cardLinkGetResponse_ndefUrlSeenAtMember1 Composed type representation for type CardLinkGetResponse_ndefUrlSeenAtMember1
    */
    private ?CardLinkGetResponse_ndefUrlSeenAtMember1 $cardLinkGetResponse_ndefUrlSeenAtMember1 = null;
    
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CardLinkGetResponse_ndefUrlSeenAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CardLinkGetResponse_ndefUrlSeenAt {
        $result = new CardLinkGetResponse_ndefUrlSeenAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setCardLinkGetResponseNdefUrlSeenAtMember1(new CardLinkGetResponse_ndefUrlSeenAtMember1());
        }
        return $result;
    }

    /**
     * Gets the cardLinkGetResponse_ndefUrlSeenAtMember1 property value. Composed type representation for type CardLinkGetResponse_ndefUrlSeenAtMember1
     * @return CardLinkGetResponse_ndefUrlSeenAtMember1|null
    */
    public function getCardLinkGetResponseNdefUrlSeenAtMember1(): ?CardLinkGetResponse_ndefUrlSeenAtMember1 {
        return $this->cardLinkGetResponse_ndefUrlSeenAtMember1;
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
        if ($this->getCardLinkGetResponseNdefUrlSeenAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCardLinkGetResponseNdefUrlSeenAtMember1());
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
            $writer->writeObjectValue(null, $this->getCardLinkGetResponseNdefUrlSeenAtMember1());
        }
    }

    /**
     * Sets the cardLinkGetResponse_ndefUrlSeenAtMember1 property value. Composed type representation for type CardLinkGetResponse_ndefUrlSeenAtMember1
     * @param CardLinkGetResponse_ndefUrlSeenAtMember1|null $value Value to set for the cardLinkGetResponse_ndefUrlSeenAtMember1 property.
    */
    public function setCardLinkGetResponseNdefUrlSeenAtMember1(?CardLinkGetResponse_ndefUrlSeenAtMember1 $value): void {
        $this->cardLinkGetResponse_ndefUrlSeenAtMember1 = $value;
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

}
