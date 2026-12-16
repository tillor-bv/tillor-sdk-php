<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Groups;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes GroupsGetResponse_view_definitionMember1_lanes_colorMember1, string
*/
class GroupsGetResponse_view_definitionMember1_lanes_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var GroupsGetResponse_view_definitionMember1_lanes_colorMember1|null $groupsGetResponse_view_definitionMember1_lanes_colorMember1 Composed type representation for type GroupsGetResponse_view_definitionMember1_lanes_colorMember1
    */
    private ?GroupsGetResponse_view_definitionMember1_lanes_colorMember1 $groupsGetResponse_view_definitionMember1_lanes_colorMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GroupsGetResponse_view_definitionMember1_lanes_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GroupsGetResponse_view_definitionMember1_lanes_color {
        $result = new GroupsGetResponse_view_definitionMember1_lanes_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setGroupsGetResponseViewDefinitionMember1LanesColorMember1(new GroupsGetResponse_view_definitionMember1_lanes_colorMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getGroupsGetResponseViewDefinitionMember1LanesColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getGroupsGetResponseViewDefinitionMember1LanesColorMember1());
        }
        return [];
    }

    /**
     * Gets the groupsGetResponse_view_definitionMember1_lanes_colorMember1 property value. Composed type representation for type GroupsGetResponse_view_definitionMember1_lanes_colorMember1
     * @return GroupsGetResponse_view_definitionMember1_lanes_colorMember1|null
    */
    public function getGroupsGetResponseViewDefinitionMember1LanesColorMember1(): ?GroupsGetResponse_view_definitionMember1_lanes_colorMember1 {
        return $this->groupsGetResponse_view_definitionMember1_lanes_colorMember1;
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
            $writer->writeObjectValue(null, $this->getGroupsGetResponseViewDefinitionMember1LanesColorMember1());
        }
    }

    /**
     * Sets the groupsGetResponse_view_definitionMember1_lanes_colorMember1 property value. Composed type representation for type GroupsGetResponse_view_definitionMember1_lanes_colorMember1
     * @param GroupsGetResponse_view_definitionMember1_lanes_colorMember1|null $value Value to set for the groupsGetResponse_view_definitionMember1_lanes_colorMember1 property.
    */
    public function setGroupsGetResponseViewDefinitionMember1LanesColorMember1(?GroupsGetResponse_view_definitionMember1_lanes_colorMember1 $value): void {
        $this->groupsGetResponse_view_definitionMember1_lanes_colorMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
