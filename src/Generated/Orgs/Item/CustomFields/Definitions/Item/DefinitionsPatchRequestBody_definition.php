<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPatchRequestBody_definitionMember1, DefinitionsPatchRequestBody_definitionMember10, DefinitionsPatchRequestBody_definitionMember11, DefinitionsPatchRequestBody_definitionMember12, DefinitionsPatchRequestBody_definitionMember13, DefinitionsPatchRequestBody_definitionMember2, DefinitionsPatchRequestBody_definitionMember3, DefinitionsPatchRequestBody_definitionMember4, DefinitionsPatchRequestBody_definitionMember5, DefinitionsPatchRequestBody_definitionMember6, DefinitionsPatchRequestBody_definitionMember7, DefinitionsPatchRequestBody_definitionMember8, DefinitionsPatchRequestBody_definitionMember9
*/
class DefinitionsPatchRequestBody_definition implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DefinitionsPatchRequestBody_definitionMember1|null $definitionsPatchRequestBody_definitionMember1 Composed type representation for type DefinitionsPatchRequestBody_definitionMember1
    */
    private ?DefinitionsPatchRequestBody_definitionMember1 $definitionsPatchRequestBody_definitionMember1 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember10|null $definitionsPatchRequestBody_definitionMember10 Composed type representation for type DefinitionsPatchRequestBody_definitionMember10
    */
    private ?DefinitionsPatchRequestBody_definitionMember10 $definitionsPatchRequestBody_definitionMember10 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember11|null $definitionsPatchRequestBody_definitionMember11 Composed type representation for type DefinitionsPatchRequestBody_definitionMember11
    */
    private ?DefinitionsPatchRequestBody_definitionMember11 $definitionsPatchRequestBody_definitionMember11 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember12|null $definitionsPatchRequestBody_definitionMember12 Composed type representation for type DefinitionsPatchRequestBody_definitionMember12
    */
    private ?DefinitionsPatchRequestBody_definitionMember12 $definitionsPatchRequestBody_definitionMember12 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember13|null $definitionsPatchRequestBody_definitionMember13 Composed type representation for type DefinitionsPatchRequestBody_definitionMember13
    */
    private ?DefinitionsPatchRequestBody_definitionMember13 $definitionsPatchRequestBody_definitionMember13 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember2|null $definitionsPatchRequestBody_definitionMember2 Composed type representation for type DefinitionsPatchRequestBody_definitionMember2
    */
    private ?DefinitionsPatchRequestBody_definitionMember2 $definitionsPatchRequestBody_definitionMember2 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember3|null $definitionsPatchRequestBody_definitionMember3 Composed type representation for type DefinitionsPatchRequestBody_definitionMember3
    */
    private ?DefinitionsPatchRequestBody_definitionMember3 $definitionsPatchRequestBody_definitionMember3 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember4|null $definitionsPatchRequestBody_definitionMember4 Composed type representation for type DefinitionsPatchRequestBody_definitionMember4
    */
    private ?DefinitionsPatchRequestBody_definitionMember4 $definitionsPatchRequestBody_definitionMember4 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember5|null $definitionsPatchRequestBody_definitionMember5 Composed type representation for type DefinitionsPatchRequestBody_definitionMember5
    */
    private ?DefinitionsPatchRequestBody_definitionMember5 $definitionsPatchRequestBody_definitionMember5 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember6|null $definitionsPatchRequestBody_definitionMember6 Composed type representation for type DefinitionsPatchRequestBody_definitionMember6
    */
    private ?DefinitionsPatchRequestBody_definitionMember6 $definitionsPatchRequestBody_definitionMember6 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember7|null $definitionsPatchRequestBody_definitionMember7 Composed type representation for type DefinitionsPatchRequestBody_definitionMember7
    */
    private ?DefinitionsPatchRequestBody_definitionMember7 $definitionsPatchRequestBody_definitionMember7 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember8|null $definitionsPatchRequestBody_definitionMember8 Composed type representation for type DefinitionsPatchRequestBody_definitionMember8
    */
    private ?DefinitionsPatchRequestBody_definitionMember8 $definitionsPatchRequestBody_definitionMember8 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember9|null $definitionsPatchRequestBody_definitionMember9 Composed type representation for type DefinitionsPatchRequestBody_definitionMember9
    */
    private ?DefinitionsPatchRequestBody_definitionMember9 $definitionsPatchRequestBody_definitionMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definition {
        $result = new DefinitionsPatchRequestBody_definition();
        $result->setDefinitionsPatchRequestBodyDefinitionMember1(new DefinitionsPatchRequestBody_definitionMember1());
        $result->setDefinitionsPatchRequestBodyDefinitionMember10(new DefinitionsPatchRequestBody_definitionMember10());
        $result->setDefinitionsPatchRequestBodyDefinitionMember11(new DefinitionsPatchRequestBody_definitionMember11());
        $result->setDefinitionsPatchRequestBodyDefinitionMember12(new DefinitionsPatchRequestBody_definitionMember12());
        $result->setDefinitionsPatchRequestBodyDefinitionMember13(new DefinitionsPatchRequestBody_definitionMember13());
        $result->setDefinitionsPatchRequestBodyDefinitionMember2(new DefinitionsPatchRequestBody_definitionMember2());
        $result->setDefinitionsPatchRequestBodyDefinitionMember3(new DefinitionsPatchRequestBody_definitionMember3());
        $result->setDefinitionsPatchRequestBodyDefinitionMember4(new DefinitionsPatchRequestBody_definitionMember4());
        $result->setDefinitionsPatchRequestBodyDefinitionMember5(new DefinitionsPatchRequestBody_definitionMember5());
        $result->setDefinitionsPatchRequestBodyDefinitionMember6(new DefinitionsPatchRequestBody_definitionMember6());
        $result->setDefinitionsPatchRequestBodyDefinitionMember7(new DefinitionsPatchRequestBody_definitionMember7());
        $result->setDefinitionsPatchRequestBodyDefinitionMember8(new DefinitionsPatchRequestBody_definitionMember8());
        $result->setDefinitionsPatchRequestBodyDefinitionMember9(new DefinitionsPatchRequestBody_definitionMember9());
        return $result;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember1
     * @return DefinitionsPatchRequestBody_definitionMember1|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember1(): ?DefinitionsPatchRequestBody_definitionMember1 {
        return $this->definitionsPatchRequestBody_definitionMember1;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember10 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember10
     * @return DefinitionsPatchRequestBody_definitionMember10|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember10(): ?DefinitionsPatchRequestBody_definitionMember10 {
        return $this->definitionsPatchRequestBody_definitionMember10;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember11 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember11
     * @return DefinitionsPatchRequestBody_definitionMember11|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember11(): ?DefinitionsPatchRequestBody_definitionMember11 {
        return $this->definitionsPatchRequestBody_definitionMember11;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember12 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12
     * @return DefinitionsPatchRequestBody_definitionMember12|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember12(): ?DefinitionsPatchRequestBody_definitionMember12 {
        return $this->definitionsPatchRequestBody_definitionMember12;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember13 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember13
     * @return DefinitionsPatchRequestBody_definitionMember13|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember13(): ?DefinitionsPatchRequestBody_definitionMember13 {
        return $this->definitionsPatchRequestBody_definitionMember13;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember2
     * @return DefinitionsPatchRequestBody_definitionMember2|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember2(): ?DefinitionsPatchRequestBody_definitionMember2 {
        return $this->definitionsPatchRequestBody_definitionMember2;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember3 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember3
     * @return DefinitionsPatchRequestBody_definitionMember3|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember3(): ?DefinitionsPatchRequestBody_definitionMember3 {
        return $this->definitionsPatchRequestBody_definitionMember3;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember4 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember4
     * @return DefinitionsPatchRequestBody_definitionMember4|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember4(): ?DefinitionsPatchRequestBody_definitionMember4 {
        return $this->definitionsPatchRequestBody_definitionMember4;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember5 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember5
     * @return DefinitionsPatchRequestBody_definitionMember5|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember5(): ?DefinitionsPatchRequestBody_definitionMember5 {
        return $this->definitionsPatchRequestBody_definitionMember5;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember6 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember6
     * @return DefinitionsPatchRequestBody_definitionMember6|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember6(): ?DefinitionsPatchRequestBody_definitionMember6 {
        return $this->definitionsPatchRequestBody_definitionMember6;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember7 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember7
     * @return DefinitionsPatchRequestBody_definitionMember7|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember7(): ?DefinitionsPatchRequestBody_definitionMember7 {
        return $this->definitionsPatchRequestBody_definitionMember7;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember8 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember8
     * @return DefinitionsPatchRequestBody_definitionMember8|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember8(): ?DefinitionsPatchRequestBody_definitionMember8 {
        return $this->definitionsPatchRequestBody_definitionMember8;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember9 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember9
     * @return DefinitionsPatchRequestBody_definitionMember9|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember9(): ?DefinitionsPatchRequestBody_definitionMember9 {
        return $this->definitionsPatchRequestBody_definitionMember9;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPatchRequestBodyDefinitionMember1() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember10() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember11() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember12() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember13() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember2() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember3() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember4() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember5() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember6() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember7() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember8() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPatchRequestBodyDefinitionMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember10(), $this->getDefinitionsPatchRequestBodyDefinitionMember11(), $this->getDefinitionsPatchRequestBodyDefinitionMember12(), $this->getDefinitionsPatchRequestBodyDefinitionMember13(), $this->getDefinitionsPatchRequestBodyDefinitionMember2(), $this->getDefinitionsPatchRequestBodyDefinitionMember3(), $this->getDefinitionsPatchRequestBodyDefinitionMember4(), $this->getDefinitionsPatchRequestBodyDefinitionMember5(), $this->getDefinitionsPatchRequestBodyDefinitionMember6(), $this->getDefinitionsPatchRequestBodyDefinitionMember7(), $this->getDefinitionsPatchRequestBodyDefinitionMember8(), $this->getDefinitionsPatchRequestBodyDefinitionMember9());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDefinitionsPatchRequestBodyDefinitionMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember10(), $this->getDefinitionsPatchRequestBodyDefinitionMember11(), $this->getDefinitionsPatchRequestBodyDefinitionMember12(), $this->getDefinitionsPatchRequestBodyDefinitionMember13(), $this->getDefinitionsPatchRequestBodyDefinitionMember2(), $this->getDefinitionsPatchRequestBodyDefinitionMember3(), $this->getDefinitionsPatchRequestBodyDefinitionMember4(), $this->getDefinitionsPatchRequestBodyDefinitionMember5(), $this->getDefinitionsPatchRequestBodyDefinitionMember6(), $this->getDefinitionsPatchRequestBodyDefinitionMember7(), $this->getDefinitionsPatchRequestBodyDefinitionMember8(), $this->getDefinitionsPatchRequestBodyDefinitionMember9());
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember1
     * @param DefinitionsPatchRequestBody_definitionMember1|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember1 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember1(?DefinitionsPatchRequestBody_definitionMember1 $value): void {
        $this->definitionsPatchRequestBody_definitionMember1 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember10 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember10
     * @param DefinitionsPatchRequestBody_definitionMember10|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember10 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember10(?DefinitionsPatchRequestBody_definitionMember10 $value): void {
        $this->definitionsPatchRequestBody_definitionMember10 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember11 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember11
     * @param DefinitionsPatchRequestBody_definitionMember11|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember11 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember11(?DefinitionsPatchRequestBody_definitionMember11 $value): void {
        $this->definitionsPatchRequestBody_definitionMember11 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember12 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12
     * @param DefinitionsPatchRequestBody_definitionMember12|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember12 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember12(?DefinitionsPatchRequestBody_definitionMember12 $value): void {
        $this->definitionsPatchRequestBody_definitionMember12 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember13 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember13
     * @param DefinitionsPatchRequestBody_definitionMember13|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember13 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember13(?DefinitionsPatchRequestBody_definitionMember13 $value): void {
        $this->definitionsPatchRequestBody_definitionMember13 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember2
     * @param DefinitionsPatchRequestBody_definitionMember2|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember2 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember2(?DefinitionsPatchRequestBody_definitionMember2 $value): void {
        $this->definitionsPatchRequestBody_definitionMember2 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember3 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember3
     * @param DefinitionsPatchRequestBody_definitionMember3|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember3 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember3(?DefinitionsPatchRequestBody_definitionMember3 $value): void {
        $this->definitionsPatchRequestBody_definitionMember3 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember4 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember4
     * @param DefinitionsPatchRequestBody_definitionMember4|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember4 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember4(?DefinitionsPatchRequestBody_definitionMember4 $value): void {
        $this->definitionsPatchRequestBody_definitionMember4 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember5 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember5
     * @param DefinitionsPatchRequestBody_definitionMember5|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember5 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember5(?DefinitionsPatchRequestBody_definitionMember5 $value): void {
        $this->definitionsPatchRequestBody_definitionMember5 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember6 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember6
     * @param DefinitionsPatchRequestBody_definitionMember6|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember6 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember6(?DefinitionsPatchRequestBody_definitionMember6 $value): void {
        $this->definitionsPatchRequestBody_definitionMember6 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember7 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember7
     * @param DefinitionsPatchRequestBody_definitionMember7|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember7 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember7(?DefinitionsPatchRequestBody_definitionMember7 $value): void {
        $this->definitionsPatchRequestBody_definitionMember7 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember8 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember8
     * @param DefinitionsPatchRequestBody_definitionMember8|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember8 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember8(?DefinitionsPatchRequestBody_definitionMember8 $value): void {
        $this->definitionsPatchRequestBody_definitionMember8 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember9 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember9
     * @param DefinitionsPatchRequestBody_definitionMember9|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember9 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember9(?DefinitionsPatchRequestBody_definitionMember9 $value): void {
        $this->definitionsPatchRequestBody_definitionMember9 = $value;
    }

}
