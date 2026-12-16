<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Favorite;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes FavoritePutResponse_definitionMember1_lanes_colorMember1, string
*/
class FavoritePutResponse_definitionMember1_lanes_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var FavoritePutResponse_definitionMember1_lanes_colorMember1|null $favoritePutResponse_definitionMember1_lanes_colorMember1 Composed type representation for type FavoritePutResponse_definitionMember1_lanes_colorMember1
    */
    private ?FavoritePutResponse_definitionMember1_lanes_colorMember1 $favoritePutResponse_definitionMember1_lanes_colorMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FavoritePutResponse_definitionMember1_lanes_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FavoritePutResponse_definitionMember1_lanes_color {
        $result = new FavoritePutResponse_definitionMember1_lanes_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setFavoritePutResponseDefinitionMember1LanesColorMember1(new FavoritePutResponse_definitionMember1_lanes_colorMember1());
        }
        return $result;
    }

    /**
     * Gets the favoritePutResponse_definitionMember1_lanes_colorMember1 property value. Composed type representation for type FavoritePutResponse_definitionMember1_lanes_colorMember1
     * @return FavoritePutResponse_definitionMember1_lanes_colorMember1|null
    */
    public function getFavoritePutResponseDefinitionMember1LanesColorMember1(): ?FavoritePutResponse_definitionMember1_lanes_colorMember1 {
        return $this->favoritePutResponse_definitionMember1_lanes_colorMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getFavoritePutResponseDefinitionMember1LanesColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getFavoritePutResponseDefinitionMember1LanesColorMember1());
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
            $writer->writeObjectValue(null, $this->getFavoritePutResponseDefinitionMember1LanesColorMember1());
        }
    }

    /**
     * Sets the favoritePutResponse_definitionMember1_lanes_colorMember1 property value. Composed type representation for type FavoritePutResponse_definitionMember1_lanes_colorMember1
     * @param FavoritePutResponse_definitionMember1_lanes_colorMember1|null $value Value to set for the favoritePutResponse_definitionMember1_lanes_colorMember1 property.
    */
    public function setFavoritePutResponseDefinitionMember1LanesColorMember1(?FavoritePutResponse_definitionMember1_lanes_colorMember1 $value): void {
        $this->favoritePutResponse_definitionMember1_lanes_colorMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
