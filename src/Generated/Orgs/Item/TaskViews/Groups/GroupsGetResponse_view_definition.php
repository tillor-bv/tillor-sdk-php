<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Groups;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes GroupsGetResponse_view_definitionMember1, GroupsGetResponse_view_definitionMember2
*/
class GroupsGetResponse_view_definition implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var GroupsGetResponse_view_definitionMember1|null $groupsGetResponse_view_definitionMember1 Composed type representation for type GroupsGetResponse_view_definitionMember1
    */
    private ?GroupsGetResponse_view_definitionMember1 $groupsGetResponse_view_definitionMember1 = null;
    
    /**
     * @var GroupsGetResponse_view_definitionMember2|null $groupsGetResponse_view_definitionMember2 Composed type representation for type GroupsGetResponse_view_definitionMember2
    */
    private ?GroupsGetResponse_view_definitionMember2 $groupsGetResponse_view_definitionMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GroupsGetResponse_view_definition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GroupsGetResponse_view_definition {
        $result = new GroupsGetResponse_view_definition();
        $result->setGroupsGetResponseViewDefinitionMember1(new GroupsGetResponse_view_definitionMember1());
        $result->setGroupsGetResponseViewDefinitionMember2(new GroupsGetResponse_view_definitionMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getGroupsGetResponseViewDefinitionMember1() !== null || $this->getGroupsGetResponseViewDefinitionMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getGroupsGetResponseViewDefinitionMember1(), $this->getGroupsGetResponseViewDefinitionMember2());
        }
        return [];
    }

    /**
     * Gets the groupsGetResponse_view_definitionMember1 property value. Composed type representation for type GroupsGetResponse_view_definitionMember1
     * @return GroupsGetResponse_view_definitionMember1|null
    */
    public function getGroupsGetResponseViewDefinitionMember1(): ?GroupsGetResponse_view_definitionMember1 {
        return $this->groupsGetResponse_view_definitionMember1;
    }

    /**
     * Gets the groupsGetResponse_view_definitionMember2 property value. Composed type representation for type GroupsGetResponse_view_definitionMember2
     * @return GroupsGetResponse_view_definitionMember2|null
    */
    public function getGroupsGetResponseViewDefinitionMember2(): ?GroupsGetResponse_view_definitionMember2 {
        return $this->groupsGetResponse_view_definitionMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getGroupsGetResponseViewDefinitionMember1(), $this->getGroupsGetResponseViewDefinitionMember2());
    }

    /**
     * Sets the groupsGetResponse_view_definitionMember1 property value. Composed type representation for type GroupsGetResponse_view_definitionMember1
     * @param GroupsGetResponse_view_definitionMember1|null $value Value to set for the groupsGetResponse_view_definitionMember1 property.
    */
    public function setGroupsGetResponseViewDefinitionMember1(?GroupsGetResponse_view_definitionMember1 $value): void {
        $this->groupsGetResponse_view_definitionMember1 = $value;
    }

    /**
     * Sets the groupsGetResponse_view_definitionMember2 property value. Composed type representation for type GroupsGetResponse_view_definitionMember2
     * @param GroupsGetResponse_view_definitionMember2|null $value Value to set for the groupsGetResponse_view_definitionMember2 property.
    */
    public function setGroupsGetResponseViewDefinitionMember2(?GroupsGetResponse_view_definitionMember2 $value): void {
        $this->groupsGetResponse_view_definitionMember2 = $value;
    }

}
