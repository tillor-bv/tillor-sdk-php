<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\All;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AllPutRequestBody_definition_lanes_colorMember1, string
*/
class AllPutRequestBody_definition_lanes_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AllPutRequestBody_definition_lanes_colorMember1|null $allPutRequestBody_definition_lanes_colorMember1 Composed type representation for type AllPutRequestBody_definition_lanes_colorMember1
    */
    private ?AllPutRequestBody_definition_lanes_colorMember1 $allPutRequestBody_definition_lanes_colorMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AllPutRequestBody_definition_lanes_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AllPutRequestBody_definition_lanes_color {
        $result = new AllPutRequestBody_definition_lanes_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setAllPutRequestBodyDefinitionLanesColorMember1(new AllPutRequestBody_definition_lanes_colorMember1());
        }
        return $result;
    }

    /**
     * Gets the allPutRequestBody_definition_lanes_colorMember1 property value. Composed type representation for type AllPutRequestBody_definition_lanes_colorMember1
     * @return AllPutRequestBody_definition_lanes_colorMember1|null
    */
    public function getAllPutRequestBodyDefinitionLanesColorMember1(): ?AllPutRequestBody_definition_lanes_colorMember1 {
        return $this->allPutRequestBody_definition_lanes_colorMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getAllPutRequestBodyDefinitionLanesColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAllPutRequestBodyDefinitionLanesColorMember1());
        }
        return [];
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
            $writer->writeObjectValue(null, $this->getAllPutRequestBodyDefinitionLanesColorMember1());
        }
    }

    /**
     * Sets the allPutRequestBody_definition_lanes_colorMember1 property value. Composed type representation for type AllPutRequestBody_definition_lanes_colorMember1
     * @param AllPutRequestBody_definition_lanes_colorMember1|null $value Value to set for the allPutRequestBody_definition_lanes_colorMember1 property.
    */
    public function setAllPutRequestBodyDefinitionLanesColorMember1(?AllPutRequestBody_definition_lanes_colorMember1 $value): void {
        $this->allPutRequestBody_definition_lanes_colorMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
