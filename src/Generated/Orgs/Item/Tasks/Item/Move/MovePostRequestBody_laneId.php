<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\Move;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MovePostRequestBody_laneIdMember1, string
*/
class MovePostRequestBody_laneId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MovePostRequestBody_laneIdMember1|null $movePostRequestBody_laneIdMember1 Composed type representation for type MovePostRequestBody_laneIdMember1
    */
    private ?MovePostRequestBody_laneIdMember1 $movePostRequestBody_laneIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MovePostRequestBody_laneId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MovePostRequestBody_laneId {
        $result = new MovePostRequestBody_laneId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setMovePostRequestBodyLaneIdMember1(new MovePostRequestBody_laneIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMovePostRequestBodyLaneIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMovePostRequestBodyLaneIdMember1());
        }
        return [];
    }

    /**
     * Gets the movePostRequestBody_laneIdMember1 property value. Composed type representation for type MovePostRequestBody_laneIdMember1
     * @return MovePostRequestBody_laneIdMember1|null
    */
    public function getMovePostRequestBodyLaneIdMember1(): ?MovePostRequestBody_laneIdMember1 {
        return $this->movePostRequestBody_laneIdMember1;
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
            $writer->writeObjectValue(null, $this->getMovePostRequestBodyLaneIdMember1());
        }
    }

    /**
     * Sets the movePostRequestBody_laneIdMember1 property value. Composed type representation for type MovePostRequestBody_laneIdMember1
     * @param MovePostRequestBody_laneIdMember1|null $value Value to set for the movePostRequestBody_laneIdMember1 property.
    */
    public function setMovePostRequestBodyLaneIdMember1(?MovePostRequestBody_laneIdMember1 $value): void {
        $this->movePostRequestBody_laneIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
