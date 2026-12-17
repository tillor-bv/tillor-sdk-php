<?php

namespace Tillor\Generated\Orgs\Item\Scim\Groups\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes GroupsPatchRequestBody_targetMember1, GroupsPatchRequestBody_targetMember2, GroupsPatchRequestBody_targetMember3
*/
class GroupsPatchRequestBody_target implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var GroupsPatchRequestBody_targetMember1|null $groupsPatchRequestBody_targetMember1 Composed type representation for type GroupsPatchRequestBody_targetMember1
    */
    private ?GroupsPatchRequestBody_targetMember1 $groupsPatchRequestBody_targetMember1 = null;
    
    /**
     * @var GroupsPatchRequestBody_targetMember2|null $groupsPatchRequestBody_targetMember2 Composed type representation for type GroupsPatchRequestBody_targetMember2
    */
    private ?GroupsPatchRequestBody_targetMember2 $groupsPatchRequestBody_targetMember2 = null;
    
    /**
     * @var GroupsPatchRequestBody_targetMember3|null $groupsPatchRequestBody_targetMember3 Composed type representation for type GroupsPatchRequestBody_targetMember3
    */
    private ?GroupsPatchRequestBody_targetMember3 $groupsPatchRequestBody_targetMember3 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GroupsPatchRequestBody_target
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GroupsPatchRequestBody_target {
        $result = new GroupsPatchRequestBody_target();
        $result->setGroupsPatchRequestBodyTargetMember1(new GroupsPatchRequestBody_targetMember1());
        $result->setGroupsPatchRequestBodyTargetMember2(new GroupsPatchRequestBody_targetMember2());
        $result->setGroupsPatchRequestBodyTargetMember3(new GroupsPatchRequestBody_targetMember3());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getGroupsPatchRequestBodyTargetMember1() !== null || $this->getGroupsPatchRequestBodyTargetMember2() !== null || $this->getGroupsPatchRequestBodyTargetMember3() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getGroupsPatchRequestBodyTargetMember1(), $this->getGroupsPatchRequestBodyTargetMember2(), $this->getGroupsPatchRequestBodyTargetMember3());
        }
        return [];
    }

    /**
     * Gets the GroupsPatchRequestBody_targetMember1 property value. Composed type representation for type GroupsPatchRequestBody_targetMember1
     * @return GroupsPatchRequestBody_targetMember1|null
    */
    public function getGroupsPatchRequestBodyTargetMember1(): ?GroupsPatchRequestBody_targetMember1 {
        return $this->groupsPatchRequestBody_targetMember1;
    }

    /**
     * Gets the GroupsPatchRequestBody_targetMember2 property value. Composed type representation for type GroupsPatchRequestBody_targetMember2
     * @return GroupsPatchRequestBody_targetMember2|null
    */
    public function getGroupsPatchRequestBodyTargetMember2(): ?GroupsPatchRequestBody_targetMember2 {
        return $this->groupsPatchRequestBody_targetMember2;
    }

    /**
     * Gets the GroupsPatchRequestBody_targetMember3 property value. Composed type representation for type GroupsPatchRequestBody_targetMember3
     * @return GroupsPatchRequestBody_targetMember3|null
    */
    public function getGroupsPatchRequestBodyTargetMember3(): ?GroupsPatchRequestBody_targetMember3 {
        return $this->groupsPatchRequestBody_targetMember3;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getGroupsPatchRequestBodyTargetMember1(), $this->getGroupsPatchRequestBodyTargetMember2(), $this->getGroupsPatchRequestBodyTargetMember3());
    }

    /**
     * Sets the GroupsPatchRequestBody_targetMember1 property value. Composed type representation for type GroupsPatchRequestBody_targetMember1
     * @param GroupsPatchRequestBody_targetMember1|null $value Value to set for the GroupsPatchRequestBody_targetMember1 property.
    */
    public function setGroupsPatchRequestBodyTargetMember1(?GroupsPatchRequestBody_targetMember1 $value): void {
        $this->groupsPatchRequestBody_targetMember1 = $value;
    }

    /**
     * Sets the GroupsPatchRequestBody_targetMember2 property value. Composed type representation for type GroupsPatchRequestBody_targetMember2
     * @param GroupsPatchRequestBody_targetMember2|null $value Value to set for the GroupsPatchRequestBody_targetMember2 property.
    */
    public function setGroupsPatchRequestBodyTargetMember2(?GroupsPatchRequestBody_targetMember2 $value): void {
        $this->groupsPatchRequestBody_targetMember2 = $value;
    }

    /**
     * Sets the GroupsPatchRequestBody_targetMember3 property value. Composed type representation for type GroupsPatchRequestBody_targetMember3
     * @param GroupsPatchRequestBody_targetMember3|null $value Value to set for the GroupsPatchRequestBody_targetMember3 property.
    */
    public function setGroupsPatchRequestBodyTargetMember3(?GroupsPatchRequestBody_targetMember3 $value): void {
        $this->groupsPatchRequestBody_targetMember3 = $value;
    }

}
