<?php

namespace Tillor\Generated\Orgs\Item\PrintQueue\Pause;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PausePostRequestBody_durationMember1, string
*/
class PausePostRequestBody_duration implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PausePostRequestBody_durationMember1|null $pausePostRequestBody_durationMember1 Composed type representation for type PausePostRequestBody_durationMember1
    */
    private ?PausePostRequestBody_durationMember1 $pausePostRequestBody_durationMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PausePostRequestBody_duration
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PausePostRequestBody_duration {
        $result = new PausePostRequestBody_duration();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPausePostRequestBodyDurationMember1(new PausePostRequestBody_durationMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPausePostRequestBodyDurationMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPausePostRequestBodyDurationMember1());
        }
        return [];
    }

    /**
     * Gets the pausePostRequestBody_durationMember1 property value. Composed type representation for type PausePostRequestBody_durationMember1
     * @return PausePostRequestBody_durationMember1|null
    */
    public function getPausePostRequestBodyDurationMember1(): ?PausePostRequestBody_durationMember1 {
        return $this->pausePostRequestBody_durationMember1;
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
            $writer->writeObjectValue(null, $this->getPausePostRequestBodyDurationMember1());
        }
    }

    /**
     * Sets the pausePostRequestBody_durationMember1 property value. Composed type representation for type PausePostRequestBody_durationMember1
     * @param PausePostRequestBody_durationMember1|null $value Value to set for the pausePostRequestBody_durationMember1 property.
    */
    public function setPausePostRequestBodyDurationMember1(?PausePostRequestBody_durationMember1 $value): void {
        $this->pausePostRequestBody_durationMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
