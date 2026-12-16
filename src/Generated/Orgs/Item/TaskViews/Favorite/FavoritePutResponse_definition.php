<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Favorite;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes FavoritePutResponse_definitionMember1, FavoritePutResponse_definitionMember2
*/
class FavoritePutResponse_definition implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var FavoritePutResponse_definitionMember1|null $favoritePutResponse_definitionMember1 Composed type representation for type FavoritePutResponse_definitionMember1
    */
    private ?FavoritePutResponse_definitionMember1 $favoritePutResponse_definitionMember1 = null;
    
    /**
     * @var FavoritePutResponse_definitionMember2|null $favoritePutResponse_definitionMember2 Composed type representation for type FavoritePutResponse_definitionMember2
    */
    private ?FavoritePutResponse_definitionMember2 $favoritePutResponse_definitionMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FavoritePutResponse_definition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FavoritePutResponse_definition {
        $result = new FavoritePutResponse_definition();
        $result->setFavoritePutResponseDefinitionMember1(new FavoritePutResponse_definitionMember1());
        $result->setFavoritePutResponseDefinitionMember2(new FavoritePutResponse_definitionMember2());
        return $result;
    }

    /**
     * Gets the favoritePutResponse_definitionMember1 property value. Composed type representation for type FavoritePutResponse_definitionMember1
     * @return FavoritePutResponse_definitionMember1|null
    */
    public function getFavoritePutResponseDefinitionMember1(): ?FavoritePutResponse_definitionMember1 {
        return $this->favoritePutResponse_definitionMember1;
    }

    /**
     * Gets the favoritePutResponse_definitionMember2 property value. Composed type representation for type FavoritePutResponse_definitionMember2
     * @return FavoritePutResponse_definitionMember2|null
    */
    public function getFavoritePutResponseDefinitionMember2(): ?FavoritePutResponse_definitionMember2 {
        return $this->favoritePutResponse_definitionMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getFavoritePutResponseDefinitionMember1() !== null || $this->getFavoritePutResponseDefinitionMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getFavoritePutResponseDefinitionMember1(), $this->getFavoritePutResponseDefinitionMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getFavoritePutResponseDefinitionMember1(), $this->getFavoritePutResponseDefinitionMember2());
    }

    /**
     * Sets the favoritePutResponse_definitionMember1 property value. Composed type representation for type FavoritePutResponse_definitionMember1
     * @param FavoritePutResponse_definitionMember1|null $value Value to set for the favoritePutResponse_definitionMember1 property.
    */
    public function setFavoritePutResponseDefinitionMember1(?FavoritePutResponse_definitionMember1 $value): void {
        $this->favoritePutResponse_definitionMember1 = $value;
    }

    /**
     * Sets the favoritePutResponse_definitionMember2 property value. Composed type representation for type FavoritePutResponse_definitionMember2
     * @param FavoritePutResponse_definitionMember2|null $value Value to set for the favoritePutResponse_definitionMember2 property.
    */
    public function setFavoritePutResponseDefinitionMember2(?FavoritePutResponse_definitionMember2 $value): void {
        $this->favoritePutResponse_definitionMember2 = $value;
    }

}
