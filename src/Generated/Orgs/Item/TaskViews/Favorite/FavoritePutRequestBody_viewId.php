<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Favorite;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes FavoritePutRequestBody_viewIdMember1, string
*/
class FavoritePutRequestBody_viewId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var FavoritePutRequestBody_viewIdMember1|null $favoritePutRequestBody_viewIdMember1 Composed type representation for type FavoritePutRequestBody_viewIdMember1
    */
    private ?FavoritePutRequestBody_viewIdMember1 $favoritePutRequestBody_viewIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FavoritePutRequestBody_viewId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FavoritePutRequestBody_viewId {
        $result = new FavoritePutRequestBody_viewId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setFavoritePutRequestBodyViewIdMember1(new FavoritePutRequestBody_viewIdMember1());
        }
        return $result;
    }

    /**
     * Gets the favoritePutRequestBody_viewIdMember1 property value. Composed type representation for type FavoritePutRequestBody_viewIdMember1
     * @return FavoritePutRequestBody_viewIdMember1|null
    */
    public function getFavoritePutRequestBodyViewIdMember1(): ?FavoritePutRequestBody_viewIdMember1 {
        return $this->favoritePutRequestBody_viewIdMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getFavoritePutRequestBodyViewIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getFavoritePutRequestBodyViewIdMember1());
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
            $writer->writeObjectValue(null, $this->getFavoritePutRequestBodyViewIdMember1());
        }
    }

    /**
     * Sets the favoritePutRequestBody_viewIdMember1 property value. Composed type representation for type FavoritePutRequestBody_viewIdMember1
     * @param FavoritePutRequestBody_viewIdMember1|null $value Value to set for the favoritePutRequestBody_viewIdMember1 property.
    */
    public function setFavoritePutRequestBodyViewIdMember1(?FavoritePutRequestBody_viewIdMember1 $value): void {
        $this->favoritePutRequestBody_viewIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
