<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MetersPostRequestBodyMember1, MetersPostRequestBodyMember2, MetersPostRequestBodyMember3, MetersPostRequestBodyMember4
*/
class MetersPostRequestBody implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var MetersPostRequestBodyMember1|null $metersPostRequestBodyMember1 Composed type representation for type MetersPostRequestBodyMember1
    */
    private ?MetersPostRequestBodyMember1 $metersPostRequestBodyMember1 = null;
    
    /**
     * @var MetersPostRequestBodyMember2|null $metersPostRequestBodyMember2 Composed type representation for type MetersPostRequestBodyMember2
    */
    private ?MetersPostRequestBodyMember2 $metersPostRequestBodyMember2 = null;
    
    /**
     * @var MetersPostRequestBodyMember3|null $metersPostRequestBodyMember3 Composed type representation for type MetersPostRequestBodyMember3
    */
    private ?MetersPostRequestBodyMember3 $metersPostRequestBodyMember3 = null;
    
    /**
     * @var MetersPostRequestBodyMember4|null $metersPostRequestBodyMember4 Composed type representation for type MetersPostRequestBodyMember4
    */
    private ?MetersPostRequestBodyMember4 $metersPostRequestBodyMember4 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersPostRequestBody {
        $result = new MetersPostRequestBody();
        $result->setMetersPostRequestBodyMember1(new MetersPostRequestBodyMember1());
        $result->setMetersPostRequestBodyMember2(new MetersPostRequestBodyMember2());
        $result->setMetersPostRequestBodyMember3(new MetersPostRequestBodyMember3());
        $result->setMetersPostRequestBodyMember4(new MetersPostRequestBodyMember4());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMetersPostRequestBodyMember1() !== null || $this->getMetersPostRequestBodyMember2() !== null || $this->getMetersPostRequestBodyMember3() !== null || $this->getMetersPostRequestBodyMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMetersPostRequestBodyMember1(), $this->getMetersPostRequestBodyMember2(), $this->getMetersPostRequestBodyMember3(), $this->getMetersPostRequestBodyMember4());
        }
        return [];
    }

    /**
     * Gets the metersPostRequestBodyMember1 property value. Composed type representation for type MetersPostRequestBodyMember1
     * @return MetersPostRequestBodyMember1|null
    */
    public function getMetersPostRequestBodyMember1(): ?MetersPostRequestBodyMember1 {
        return $this->metersPostRequestBodyMember1;
    }

    /**
     * Gets the metersPostRequestBodyMember2 property value. Composed type representation for type MetersPostRequestBodyMember2
     * @return MetersPostRequestBodyMember2|null
    */
    public function getMetersPostRequestBodyMember2(): ?MetersPostRequestBodyMember2 {
        return $this->metersPostRequestBodyMember2;
    }

    /**
     * Gets the metersPostRequestBodyMember3 property value. Composed type representation for type MetersPostRequestBodyMember3
     * @return MetersPostRequestBodyMember3|null
    */
    public function getMetersPostRequestBodyMember3(): ?MetersPostRequestBodyMember3 {
        return $this->metersPostRequestBodyMember3;
    }

    /**
     * Gets the metersPostRequestBodyMember4 property value. Composed type representation for type MetersPostRequestBodyMember4
     * @return MetersPostRequestBodyMember4|null
    */
    public function getMetersPostRequestBodyMember4(): ?MetersPostRequestBodyMember4 {
        return $this->metersPostRequestBodyMember4;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMetersPostRequestBodyMember1(), $this->getMetersPostRequestBodyMember2(), $this->getMetersPostRequestBodyMember3(), $this->getMetersPostRequestBodyMember4());
    }

    /**
     * Sets the metersPostRequestBodyMember1 property value. Composed type representation for type MetersPostRequestBodyMember1
     * @param MetersPostRequestBodyMember1|null $value Value to set for the metersPostRequestBodyMember1 property.
    */
    public function setMetersPostRequestBodyMember1(?MetersPostRequestBodyMember1 $value): void {
        $this->metersPostRequestBodyMember1 = $value;
    }

    /**
     * Sets the metersPostRequestBodyMember2 property value. Composed type representation for type MetersPostRequestBodyMember2
     * @param MetersPostRequestBodyMember2|null $value Value to set for the metersPostRequestBodyMember2 property.
    */
    public function setMetersPostRequestBodyMember2(?MetersPostRequestBodyMember2 $value): void {
        $this->metersPostRequestBodyMember2 = $value;
    }

    /**
     * Sets the metersPostRequestBodyMember3 property value. Composed type representation for type MetersPostRequestBodyMember3
     * @param MetersPostRequestBodyMember3|null $value Value to set for the metersPostRequestBodyMember3 property.
    */
    public function setMetersPostRequestBodyMember3(?MetersPostRequestBodyMember3 $value): void {
        $this->metersPostRequestBodyMember3 = $value;
    }

    /**
     * Sets the metersPostRequestBodyMember4 property value. Composed type representation for type MetersPostRequestBodyMember4
     * @param MetersPostRequestBodyMember4|null $value Value to set for the metersPostRequestBodyMember4 property.
    */
    public function setMetersPostRequestBodyMember4(?MetersPostRequestBodyMember4 $value): void {
        $this->metersPostRequestBodyMember4 = $value;
    }

}
