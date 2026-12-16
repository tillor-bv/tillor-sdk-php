<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Favorite;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes FavoriteGetResponse_definitionMember1_lanes_colorMember1, string
*/
class FavoriteGetResponse_definitionMember1_lanes_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var FavoriteGetResponse_definitionMember1_lanes_colorMember1|null $favoriteGetResponse_definitionMember1_lanes_colorMember1 Composed type representation for type FavoriteGetResponse_definitionMember1_lanes_colorMember1
    */
    private ?FavoriteGetResponse_definitionMember1_lanes_colorMember1 $favoriteGetResponse_definitionMember1_lanes_colorMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FavoriteGetResponse_definitionMember1_lanes_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FavoriteGetResponse_definitionMember1_lanes_color {
        $result = new FavoriteGetResponse_definitionMember1_lanes_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setFavoriteGetResponseDefinitionMember1LanesColorMember1(new FavoriteGetResponse_definitionMember1_lanes_colorMember1());
        }
        return $result;
    }

    /**
     * Gets the favoriteGetResponse_definitionMember1_lanes_colorMember1 property value. Composed type representation for type FavoriteGetResponse_definitionMember1_lanes_colorMember1
     * @return FavoriteGetResponse_definitionMember1_lanes_colorMember1|null
    */
    public function getFavoriteGetResponseDefinitionMember1LanesColorMember1(): ?FavoriteGetResponse_definitionMember1_lanes_colorMember1 {
        return $this->favoriteGetResponse_definitionMember1_lanes_colorMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getFavoriteGetResponseDefinitionMember1LanesColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getFavoriteGetResponseDefinitionMember1LanesColorMember1());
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
            $writer->writeObjectValue(null, $this->getFavoriteGetResponseDefinitionMember1LanesColorMember1());
        }
    }

    /**
     * Sets the favoriteGetResponse_definitionMember1_lanes_colorMember1 property value. Composed type representation for type FavoriteGetResponse_definitionMember1_lanes_colorMember1
     * @param FavoriteGetResponse_definitionMember1_lanes_colorMember1|null $value Value to set for the favoriteGetResponse_definitionMember1_lanes_colorMember1 property.
    */
    public function setFavoriteGetResponseDefinitionMember1LanesColorMember1(?FavoriteGetResponse_definitionMember1_lanes_colorMember1 $value): void {
        $this->favoriteGetResponse_definitionMember1_lanes_colorMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
