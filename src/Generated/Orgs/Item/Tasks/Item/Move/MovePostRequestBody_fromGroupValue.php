<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\Move;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MovePostRequestBody_fromGroupValueMember1, string
*/
class MovePostRequestBody_fromGroupValue implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MovePostRequestBody_fromGroupValueMember1|null $movePostRequestBody_fromGroupValueMember1 Composed type representation for type MovePostRequestBody_fromGroupValueMember1
    */
    private ?MovePostRequestBody_fromGroupValueMember1 $movePostRequestBody_fromGroupValueMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MovePostRequestBody_fromGroupValue
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MovePostRequestBody_fromGroupValue {
        $result = new MovePostRequestBody_fromGroupValue();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setMovePostRequestBodyFromGroupValueMember1(new MovePostRequestBody_fromGroupValueMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMovePostRequestBodyFromGroupValueMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMovePostRequestBodyFromGroupValueMember1());
        }
        return [];
    }

    /**
     * Gets the movePostRequestBody_fromGroupValueMember1 property value. Composed type representation for type MovePostRequestBody_fromGroupValueMember1
     * @return MovePostRequestBody_fromGroupValueMember1|null
    */
    public function getMovePostRequestBodyFromGroupValueMember1(): ?MovePostRequestBody_fromGroupValueMember1 {
        return $this->movePostRequestBody_fromGroupValueMember1;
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
            $writer->writeObjectValue(null, $this->getMovePostRequestBodyFromGroupValueMember1());
        }
    }

    /**
     * Sets the movePostRequestBody_fromGroupValueMember1 property value. Composed type representation for type MovePostRequestBody_fromGroupValueMember1
     * @param MovePostRequestBody_fromGroupValueMember1|null $value Value to set for the movePostRequestBody_fromGroupValueMember1 property.
    */
    public function setMovePostRequestBodyFromGroupValueMember1(?MovePostRequestBody_fromGroupValueMember1 $value): void {
        $this->movePostRequestBody_fromGroupValueMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
