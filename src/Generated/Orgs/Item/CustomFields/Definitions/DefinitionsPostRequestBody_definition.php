<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPostRequestBody_definitionMember1, DefinitionsPostRequestBody_definitionMember10, DefinitionsPostRequestBody_definitionMember11, DefinitionsPostRequestBody_definitionMember12, DefinitionsPostRequestBody_definitionMember13, DefinitionsPostRequestBody_definitionMember2, DefinitionsPostRequestBody_definitionMember3, DefinitionsPostRequestBody_definitionMember4, DefinitionsPostRequestBody_definitionMember5, DefinitionsPostRequestBody_definitionMember6, DefinitionsPostRequestBody_definitionMember7, DefinitionsPostRequestBody_definitionMember8, DefinitionsPostRequestBody_definitionMember9
*/
class DefinitionsPostRequestBody_definition implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DefinitionsPostRequestBody_definitionMember1|null $definitionsPostRequestBody_definitionMember1 Composed type representation for type DefinitionsPostRequestBody_definitionMember1
    */
    private ?DefinitionsPostRequestBody_definitionMember1 $definitionsPostRequestBody_definitionMember1 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember10|null $definitionsPostRequestBody_definitionMember10 Composed type representation for type DefinitionsPostRequestBody_definitionMember10
    */
    private ?DefinitionsPostRequestBody_definitionMember10 $definitionsPostRequestBody_definitionMember10 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember11|null $definitionsPostRequestBody_definitionMember11 Composed type representation for type DefinitionsPostRequestBody_definitionMember11
    */
    private ?DefinitionsPostRequestBody_definitionMember11 $definitionsPostRequestBody_definitionMember11 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember12|null $definitionsPostRequestBody_definitionMember12 Composed type representation for type DefinitionsPostRequestBody_definitionMember12
    */
    private ?DefinitionsPostRequestBody_definitionMember12 $definitionsPostRequestBody_definitionMember12 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember13|null $definitionsPostRequestBody_definitionMember13 Composed type representation for type DefinitionsPostRequestBody_definitionMember13
    */
    private ?DefinitionsPostRequestBody_definitionMember13 $definitionsPostRequestBody_definitionMember13 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember2|null $definitionsPostRequestBody_definitionMember2 Composed type representation for type DefinitionsPostRequestBody_definitionMember2
    */
    private ?DefinitionsPostRequestBody_definitionMember2 $definitionsPostRequestBody_definitionMember2 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember3|null $definitionsPostRequestBody_definitionMember3 Composed type representation for type DefinitionsPostRequestBody_definitionMember3
    */
    private ?DefinitionsPostRequestBody_definitionMember3 $definitionsPostRequestBody_definitionMember3 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember4|null $definitionsPostRequestBody_definitionMember4 Composed type representation for type DefinitionsPostRequestBody_definitionMember4
    */
    private ?DefinitionsPostRequestBody_definitionMember4 $definitionsPostRequestBody_definitionMember4 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember5|null $definitionsPostRequestBody_definitionMember5 Composed type representation for type DefinitionsPostRequestBody_definitionMember5
    */
    private ?DefinitionsPostRequestBody_definitionMember5 $definitionsPostRequestBody_definitionMember5 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember6|null $definitionsPostRequestBody_definitionMember6 Composed type representation for type DefinitionsPostRequestBody_definitionMember6
    */
    private ?DefinitionsPostRequestBody_definitionMember6 $definitionsPostRequestBody_definitionMember6 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember7|null $definitionsPostRequestBody_definitionMember7 Composed type representation for type DefinitionsPostRequestBody_definitionMember7
    */
    private ?DefinitionsPostRequestBody_definitionMember7 $definitionsPostRequestBody_definitionMember7 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember8|null $definitionsPostRequestBody_definitionMember8 Composed type representation for type DefinitionsPostRequestBody_definitionMember8
    */
    private ?DefinitionsPostRequestBody_definitionMember8 $definitionsPostRequestBody_definitionMember8 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember9|null $definitionsPostRequestBody_definitionMember9 Composed type representation for type DefinitionsPostRequestBody_definitionMember9
    */
    private ?DefinitionsPostRequestBody_definitionMember9 $definitionsPostRequestBody_definitionMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPostRequestBody_definition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPostRequestBody_definition {
        $result = new DefinitionsPostRequestBody_definition();
        $result->setDefinitionsPostRequestBodyDefinitionMember1(new DefinitionsPostRequestBody_definitionMember1());
        $result->setDefinitionsPostRequestBodyDefinitionMember10(new DefinitionsPostRequestBody_definitionMember10());
        $result->setDefinitionsPostRequestBodyDefinitionMember11(new DefinitionsPostRequestBody_definitionMember11());
        $result->setDefinitionsPostRequestBodyDefinitionMember12(new DefinitionsPostRequestBody_definitionMember12());
        $result->setDefinitionsPostRequestBodyDefinitionMember13(new DefinitionsPostRequestBody_definitionMember13());
        $result->setDefinitionsPostRequestBodyDefinitionMember2(new DefinitionsPostRequestBody_definitionMember2());
        $result->setDefinitionsPostRequestBodyDefinitionMember3(new DefinitionsPostRequestBody_definitionMember3());
        $result->setDefinitionsPostRequestBodyDefinitionMember4(new DefinitionsPostRequestBody_definitionMember4());
        $result->setDefinitionsPostRequestBodyDefinitionMember5(new DefinitionsPostRequestBody_definitionMember5());
        $result->setDefinitionsPostRequestBodyDefinitionMember6(new DefinitionsPostRequestBody_definitionMember6());
        $result->setDefinitionsPostRequestBodyDefinitionMember7(new DefinitionsPostRequestBody_definitionMember7());
        $result->setDefinitionsPostRequestBodyDefinitionMember8(new DefinitionsPostRequestBody_definitionMember8());
        $result->setDefinitionsPostRequestBodyDefinitionMember9(new DefinitionsPostRequestBody_definitionMember9());
        return $result;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember1
     * @return DefinitionsPostRequestBody_definitionMember1|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember1(): ?DefinitionsPostRequestBody_definitionMember1 {
        return $this->definitionsPostRequestBody_definitionMember1;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember10 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember10
     * @return DefinitionsPostRequestBody_definitionMember10|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember10(): ?DefinitionsPostRequestBody_definitionMember10 {
        return $this->definitionsPostRequestBody_definitionMember10;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember11 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember11
     * @return DefinitionsPostRequestBody_definitionMember11|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember11(): ?DefinitionsPostRequestBody_definitionMember11 {
        return $this->definitionsPostRequestBody_definitionMember11;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember12 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember12
     * @return DefinitionsPostRequestBody_definitionMember12|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember12(): ?DefinitionsPostRequestBody_definitionMember12 {
        return $this->definitionsPostRequestBody_definitionMember12;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember13 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember13
     * @return DefinitionsPostRequestBody_definitionMember13|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember13(): ?DefinitionsPostRequestBody_definitionMember13 {
        return $this->definitionsPostRequestBody_definitionMember13;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember2 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember2
     * @return DefinitionsPostRequestBody_definitionMember2|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember2(): ?DefinitionsPostRequestBody_definitionMember2 {
        return $this->definitionsPostRequestBody_definitionMember2;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember3 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember3
     * @return DefinitionsPostRequestBody_definitionMember3|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember3(): ?DefinitionsPostRequestBody_definitionMember3 {
        return $this->definitionsPostRequestBody_definitionMember3;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember4 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember4
     * @return DefinitionsPostRequestBody_definitionMember4|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember4(): ?DefinitionsPostRequestBody_definitionMember4 {
        return $this->definitionsPostRequestBody_definitionMember4;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember5 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember5
     * @return DefinitionsPostRequestBody_definitionMember5|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember5(): ?DefinitionsPostRequestBody_definitionMember5 {
        return $this->definitionsPostRequestBody_definitionMember5;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember6 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember6
     * @return DefinitionsPostRequestBody_definitionMember6|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember6(): ?DefinitionsPostRequestBody_definitionMember6 {
        return $this->definitionsPostRequestBody_definitionMember6;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember7 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember7
     * @return DefinitionsPostRequestBody_definitionMember7|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember7(): ?DefinitionsPostRequestBody_definitionMember7 {
        return $this->definitionsPostRequestBody_definitionMember7;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember8 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember8
     * @return DefinitionsPostRequestBody_definitionMember8|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember8(): ?DefinitionsPostRequestBody_definitionMember8 {
        return $this->definitionsPostRequestBody_definitionMember8;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember9 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember9
     * @return DefinitionsPostRequestBody_definitionMember9|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember9(): ?DefinitionsPostRequestBody_definitionMember9 {
        return $this->definitionsPostRequestBody_definitionMember9;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPostRequestBodyDefinitionMember1() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember10() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember11() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember12() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember13() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember2() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember3() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember4() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember5() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember6() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember7() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember8() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPostRequestBodyDefinitionMember1(), $this->getDefinitionsPostRequestBodyDefinitionMember10(), $this->getDefinitionsPostRequestBodyDefinitionMember11(), $this->getDefinitionsPostRequestBodyDefinitionMember12(), $this->getDefinitionsPostRequestBodyDefinitionMember13(), $this->getDefinitionsPostRequestBodyDefinitionMember2(), $this->getDefinitionsPostRequestBodyDefinitionMember3(), $this->getDefinitionsPostRequestBodyDefinitionMember4(), $this->getDefinitionsPostRequestBodyDefinitionMember5(), $this->getDefinitionsPostRequestBodyDefinitionMember6(), $this->getDefinitionsPostRequestBodyDefinitionMember7(), $this->getDefinitionsPostRequestBodyDefinitionMember8(), $this->getDefinitionsPostRequestBodyDefinitionMember9());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDefinitionsPostRequestBodyDefinitionMember1(), $this->getDefinitionsPostRequestBodyDefinitionMember10(), $this->getDefinitionsPostRequestBodyDefinitionMember11(), $this->getDefinitionsPostRequestBodyDefinitionMember12(), $this->getDefinitionsPostRequestBodyDefinitionMember13(), $this->getDefinitionsPostRequestBodyDefinitionMember2(), $this->getDefinitionsPostRequestBodyDefinitionMember3(), $this->getDefinitionsPostRequestBodyDefinitionMember4(), $this->getDefinitionsPostRequestBodyDefinitionMember5(), $this->getDefinitionsPostRequestBodyDefinitionMember6(), $this->getDefinitionsPostRequestBodyDefinitionMember7(), $this->getDefinitionsPostRequestBodyDefinitionMember8(), $this->getDefinitionsPostRequestBodyDefinitionMember9());
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember1
     * @param DefinitionsPostRequestBody_definitionMember1|null $value Value to set for the definitionsPostRequestBody_definitionMember1 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember1(?DefinitionsPostRequestBody_definitionMember1 $value): void {
        $this->definitionsPostRequestBody_definitionMember1 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember10 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember10
     * @param DefinitionsPostRequestBody_definitionMember10|null $value Value to set for the definitionsPostRequestBody_definitionMember10 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember10(?DefinitionsPostRequestBody_definitionMember10 $value): void {
        $this->definitionsPostRequestBody_definitionMember10 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember11 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember11
     * @param DefinitionsPostRequestBody_definitionMember11|null $value Value to set for the definitionsPostRequestBody_definitionMember11 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember11(?DefinitionsPostRequestBody_definitionMember11 $value): void {
        $this->definitionsPostRequestBody_definitionMember11 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember12 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember12
     * @param DefinitionsPostRequestBody_definitionMember12|null $value Value to set for the definitionsPostRequestBody_definitionMember12 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember12(?DefinitionsPostRequestBody_definitionMember12 $value): void {
        $this->definitionsPostRequestBody_definitionMember12 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember13 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember13
     * @param DefinitionsPostRequestBody_definitionMember13|null $value Value to set for the definitionsPostRequestBody_definitionMember13 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember13(?DefinitionsPostRequestBody_definitionMember13 $value): void {
        $this->definitionsPostRequestBody_definitionMember13 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember2 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember2
     * @param DefinitionsPostRequestBody_definitionMember2|null $value Value to set for the definitionsPostRequestBody_definitionMember2 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember2(?DefinitionsPostRequestBody_definitionMember2 $value): void {
        $this->definitionsPostRequestBody_definitionMember2 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember3 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember3
     * @param DefinitionsPostRequestBody_definitionMember3|null $value Value to set for the definitionsPostRequestBody_definitionMember3 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember3(?DefinitionsPostRequestBody_definitionMember3 $value): void {
        $this->definitionsPostRequestBody_definitionMember3 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember4 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember4
     * @param DefinitionsPostRequestBody_definitionMember4|null $value Value to set for the definitionsPostRequestBody_definitionMember4 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember4(?DefinitionsPostRequestBody_definitionMember4 $value): void {
        $this->definitionsPostRequestBody_definitionMember4 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember5 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember5
     * @param DefinitionsPostRequestBody_definitionMember5|null $value Value to set for the definitionsPostRequestBody_definitionMember5 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember5(?DefinitionsPostRequestBody_definitionMember5 $value): void {
        $this->definitionsPostRequestBody_definitionMember5 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember6 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember6
     * @param DefinitionsPostRequestBody_definitionMember6|null $value Value to set for the definitionsPostRequestBody_definitionMember6 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember6(?DefinitionsPostRequestBody_definitionMember6 $value): void {
        $this->definitionsPostRequestBody_definitionMember6 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember7 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember7
     * @param DefinitionsPostRequestBody_definitionMember7|null $value Value to set for the definitionsPostRequestBody_definitionMember7 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember7(?DefinitionsPostRequestBody_definitionMember7 $value): void {
        $this->definitionsPostRequestBody_definitionMember7 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember8 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember8
     * @param DefinitionsPostRequestBody_definitionMember8|null $value Value to set for the definitionsPostRequestBody_definitionMember8 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember8(?DefinitionsPostRequestBody_definitionMember8 $value): void {
        $this->definitionsPostRequestBody_definitionMember8 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember9 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember9
     * @param DefinitionsPostRequestBody_definitionMember9|null $value Value to set for the definitionsPostRequestBody_definitionMember9 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember9(?DefinitionsPostRequestBody_definitionMember9 $value): void {
        $this->definitionsPostRequestBody_definitionMember9 = $value;
    }

}
