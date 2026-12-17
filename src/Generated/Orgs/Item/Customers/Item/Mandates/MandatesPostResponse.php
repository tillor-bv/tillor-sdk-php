<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Mandates;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MandatesPostResponseMember1, MandatesPostResponseMember2
*/
class MandatesPostResponse implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var MandatesPostResponseMember1|null $mandatesPostResponseMember1 Composed type representation for type MandatesPostResponseMember1
    */
    private ?MandatesPostResponseMember1 $mandatesPostResponseMember1 = null;
    
    /**
     * @var MandatesPostResponseMember2|null $mandatesPostResponseMember2 Composed type representation for type MandatesPostResponseMember2
    */
    private ?MandatesPostResponseMember2 $mandatesPostResponseMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MandatesPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MandatesPostResponse {
        $result = new MandatesPostResponse();
        $result->setMandatesPostResponseMember1(new MandatesPostResponseMember1());
        $result->setMandatesPostResponseMember2(new MandatesPostResponseMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMandatesPostResponseMember1() !== null || $this->getMandatesPostResponseMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMandatesPostResponseMember1(), $this->getMandatesPostResponseMember2());
        }
        return [];
    }

    /**
     * Gets the mandatesPostResponseMember1 property value. Composed type representation for type MandatesPostResponseMember1
     * @return MandatesPostResponseMember1|null
    */
    public function getMandatesPostResponseMember1(): ?MandatesPostResponseMember1 {
        return $this->mandatesPostResponseMember1;
    }

    /**
     * Gets the mandatesPostResponseMember2 property value. Composed type representation for type MandatesPostResponseMember2
     * @return MandatesPostResponseMember2|null
    */
    public function getMandatesPostResponseMember2(): ?MandatesPostResponseMember2 {
        return $this->mandatesPostResponseMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMandatesPostResponseMember1(), $this->getMandatesPostResponseMember2());
    }

    /**
     * Sets the mandatesPostResponseMember1 property value. Composed type representation for type MandatesPostResponseMember1
     * @param MandatesPostResponseMember1|null $value Value to set for the mandatesPostResponseMember1 property.
    */
    public function setMandatesPostResponseMember1(?MandatesPostResponseMember1 $value): void {
        $this->mandatesPostResponseMember1 = $value;
    }

    /**
     * Sets the mandatesPostResponseMember2 property value. Composed type representation for type MandatesPostResponseMember2
     * @param MandatesPostResponseMember2|null $value Value to set for the mandatesPostResponseMember2 property.
    */
    public function setMandatesPostResponseMember2(?MandatesPostResponseMember2 $value): void {
        $this->mandatesPostResponseMember2 = $value;
    }

}
