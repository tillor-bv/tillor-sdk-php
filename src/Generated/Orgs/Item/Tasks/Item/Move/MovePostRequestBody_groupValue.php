<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\Move;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MovePostRequestBody_groupValueMember1, string
*/
class MovePostRequestBody_groupValue implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MovePostRequestBody_groupValueMember1|null $movePostRequestBody_groupValueMember1 Composed type representation for type MovePostRequestBody_groupValueMember1
    */
    private ?MovePostRequestBody_groupValueMember1 $movePostRequestBody_groupValueMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MovePostRequestBody_groupValue
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MovePostRequestBody_groupValue {
        $result = new MovePostRequestBody_groupValue();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setMovePostRequestBodyGroupValueMember1(new MovePostRequestBody_groupValueMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMovePostRequestBodyGroupValueMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMovePostRequestBodyGroupValueMember1());
        }
        return [];
    }

    /**
     * Gets the movePostRequestBody_groupValueMember1 property value. Composed type representation for type MovePostRequestBody_groupValueMember1
     * @return MovePostRequestBody_groupValueMember1|null
    */
    public function getMovePostRequestBodyGroupValueMember1(): ?MovePostRequestBody_groupValueMember1 {
        return $this->movePostRequestBody_groupValueMember1;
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
            $writer->writeObjectValue(null, $this->getMovePostRequestBodyGroupValueMember1());
        }
    }

    /**
     * Sets the movePostRequestBody_groupValueMember1 property value. Composed type representation for type MovePostRequestBody_groupValueMember1
     * @param MovePostRequestBody_groupValueMember1|null $value Value to set for the movePostRequestBody_groupValueMember1 property.
    */
    public function setMovePostRequestBodyGroupValueMember1(?MovePostRequestBody_groupValueMember1 $value): void {
        $this->movePostRequestBody_groupValueMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
