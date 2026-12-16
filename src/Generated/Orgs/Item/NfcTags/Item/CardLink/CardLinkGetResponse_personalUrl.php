<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\CardLink;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CardLinkGetResponse_personalUrlMember1, string
*/
class CardLinkGetResponse_personalUrl implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CardLinkGetResponse_personalUrlMember1|null $cardLinkGetResponse_personalUrlMember1 Composed type representation for type CardLinkGetResponse_personalUrlMember1
    */
    private ?CardLinkGetResponse_personalUrlMember1 $cardLinkGetResponse_personalUrlMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CardLinkGetResponse_personalUrl
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CardLinkGetResponse_personalUrl {
        $result = new CardLinkGetResponse_personalUrl();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCardLinkGetResponsePersonalUrlMember1(new CardLinkGetResponse_personalUrlMember1());
        }
        return $result;
    }

    /**
     * Gets the cardLinkGetResponse_personalUrlMember1 property value. Composed type representation for type CardLinkGetResponse_personalUrlMember1
     * @return CardLinkGetResponse_personalUrlMember1|null
    */
    public function getCardLinkGetResponsePersonalUrlMember1(): ?CardLinkGetResponse_personalUrlMember1 {
        return $this->cardLinkGetResponse_personalUrlMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCardLinkGetResponsePersonalUrlMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCardLinkGetResponsePersonalUrlMember1());
        }
        return [];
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
            $writer->writeObjectValue(null, $this->getCardLinkGetResponsePersonalUrlMember1());
        }
    }

    /**
     * Sets the cardLinkGetResponse_personalUrlMember1 property value. Composed type representation for type CardLinkGetResponse_personalUrlMember1
     * @param CardLinkGetResponse_personalUrlMember1|null $value Value to set for the cardLinkGetResponse_personalUrlMember1 property.
    */
    public function setCardLinkGetResponsePersonalUrlMember1(?CardLinkGetResponse_personalUrlMember1 $value): void {
        $this->cardLinkGetResponse_personalUrlMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
