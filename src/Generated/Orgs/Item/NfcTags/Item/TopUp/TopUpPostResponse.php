<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\TopUp;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TopUpPostResponseMember1, TopUpPostResponseMember2
*/
class TopUpPostResponse implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var TopUpPostResponseMember1|null $topUpPostResponseMember1 Composed type representation for type TopUpPostResponseMember1
    */
    private ?TopUpPostResponseMember1 $topUpPostResponseMember1 = null;
    
    /**
     * @var TopUpPostResponseMember2|null $topUpPostResponseMember2 Composed type representation for type TopUpPostResponseMember2
    */
    private ?TopUpPostResponseMember2 $topUpPostResponseMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TopUpPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TopUpPostResponse {
        $result = new TopUpPostResponse();
        $result->setTopUpPostResponseMember1(new TopUpPostResponseMember1());
        $result->setTopUpPostResponseMember2(new TopUpPostResponseMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTopUpPostResponseMember1() !== null || $this->getTopUpPostResponseMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTopUpPostResponseMember1(), $this->getTopUpPostResponseMember2());
        }
        return [];
    }

    /**
     * Gets the topUpPostResponseMember1 property value. Composed type representation for type TopUpPostResponseMember1
     * @return TopUpPostResponseMember1|null
    */
    public function getTopUpPostResponseMember1(): ?TopUpPostResponseMember1 {
        return $this->topUpPostResponseMember1;
    }

    /**
     * Gets the topUpPostResponseMember2 property value. Composed type representation for type TopUpPostResponseMember2
     * @return TopUpPostResponseMember2|null
    */
    public function getTopUpPostResponseMember2(): ?TopUpPostResponseMember2 {
        return $this->topUpPostResponseMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTopUpPostResponseMember1(), $this->getTopUpPostResponseMember2());
    }

    /**
     * Sets the topUpPostResponseMember1 property value. Composed type representation for type TopUpPostResponseMember1
     * @param TopUpPostResponseMember1|null $value Value to set for the topUpPostResponseMember1 property.
    */
    public function setTopUpPostResponseMember1(?TopUpPostResponseMember1 $value): void {
        $this->topUpPostResponseMember1 = $value;
    }

    /**
     * Sets the topUpPostResponseMember2 property value. Composed type representation for type TopUpPostResponseMember2
     * @param TopUpPostResponseMember2|null $value Value to set for the topUpPostResponseMember2 property.
    */
    public function setTopUpPostResponseMember2(?TopUpPostResponseMember2 $value): void {
        $this->topUpPostResponseMember2 = $value;
    }

}
