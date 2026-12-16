<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Favorite;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes FavoriteGetResponse_definitionMember1, FavoriteGetResponse_definitionMember2
*/
class FavoriteGetResponse_definition implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var FavoriteGetResponse_definitionMember1|null $favoriteGetResponse_definitionMember1 Composed type representation for type FavoriteGetResponse_definitionMember1
    */
    private ?FavoriteGetResponse_definitionMember1 $favoriteGetResponse_definitionMember1 = null;
    
    /**
     * @var FavoriteGetResponse_definitionMember2|null $favoriteGetResponse_definitionMember2 Composed type representation for type FavoriteGetResponse_definitionMember2
    */
    private ?FavoriteGetResponse_definitionMember2 $favoriteGetResponse_definitionMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FavoriteGetResponse_definition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FavoriteGetResponse_definition {
        $result = new FavoriteGetResponse_definition();
        $result->setFavoriteGetResponseDefinitionMember1(new FavoriteGetResponse_definitionMember1());
        $result->setFavoriteGetResponseDefinitionMember2(new FavoriteGetResponse_definitionMember2());
        return $result;
    }

    /**
     * Gets the favoriteGetResponse_definitionMember1 property value. Composed type representation for type FavoriteGetResponse_definitionMember1
     * @return FavoriteGetResponse_definitionMember1|null
    */
    public function getFavoriteGetResponseDefinitionMember1(): ?FavoriteGetResponse_definitionMember1 {
        return $this->favoriteGetResponse_definitionMember1;
    }

    /**
     * Gets the favoriteGetResponse_definitionMember2 property value. Composed type representation for type FavoriteGetResponse_definitionMember2
     * @return FavoriteGetResponse_definitionMember2|null
    */
    public function getFavoriteGetResponseDefinitionMember2(): ?FavoriteGetResponse_definitionMember2 {
        return $this->favoriteGetResponse_definitionMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getFavoriteGetResponseDefinitionMember1() !== null || $this->getFavoriteGetResponseDefinitionMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getFavoriteGetResponseDefinitionMember1(), $this->getFavoriteGetResponseDefinitionMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getFavoriteGetResponseDefinitionMember1(), $this->getFavoriteGetResponseDefinitionMember2());
    }

    /**
     * Sets the favoriteGetResponse_definitionMember1 property value. Composed type representation for type FavoriteGetResponse_definitionMember1
     * @param FavoriteGetResponse_definitionMember1|null $value Value to set for the favoriteGetResponse_definitionMember1 property.
    */
    public function setFavoriteGetResponseDefinitionMember1(?FavoriteGetResponse_definitionMember1 $value): void {
        $this->favoriteGetResponse_definitionMember1 = $value;
    }

    /**
     * Sets the favoriteGetResponse_definitionMember2 property value. Composed type representation for type FavoriteGetResponse_definitionMember2
     * @param FavoriteGetResponse_definitionMember2|null $value Value to set for the favoriteGetResponse_definitionMember2 property.
    */
    public function setFavoriteGetResponseDefinitionMember2(?FavoriteGetResponse_definitionMember2 $value): void {
        $this->favoriteGetResponse_definitionMember2 = $value;
    }

}
