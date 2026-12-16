<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommentWithRelations_terrain_geoJsonMember1, CommentWithRelations_terrain_geoJsonMember2, CommentWithRelations_terrain_geoJsonMember3, CommentWithRelations_terrain_geoJsonMember4
*/
class CommentWithRelations_terrain_geoJson implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CommentWithRelations_terrain_geoJsonMember1|null $commentWithRelations_terrain_geoJsonMember1 Composed type representation for type CommentWithRelations_terrain_geoJsonMember1
    */
    private ?CommentWithRelations_terrain_geoJsonMember1 $commentWithRelations_terrain_geoJsonMember1 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember2|null $commentWithRelations_terrain_geoJsonMember2 Composed type representation for type CommentWithRelations_terrain_geoJsonMember2
    */
    private ?CommentWithRelations_terrain_geoJsonMember2 $commentWithRelations_terrain_geoJsonMember2 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember3|null $commentWithRelations_terrain_geoJsonMember3 Composed type representation for type CommentWithRelations_terrain_geoJsonMember3
    */
    private ?CommentWithRelations_terrain_geoJsonMember3 $commentWithRelations_terrain_geoJsonMember3 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember4|null $commentWithRelations_terrain_geoJsonMember4 Composed type representation for type CommentWithRelations_terrain_geoJsonMember4
    */
    private ?CommentWithRelations_terrain_geoJsonMember4 $commentWithRelations_terrain_geoJsonMember4 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommentWithRelations_terrain_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommentWithRelations_terrain_geoJson {
        $result = new CommentWithRelations_terrain_geoJson();
        $result->setCommentWithRelationsTerrainGeoJsonMember1(new CommentWithRelations_terrain_geoJsonMember1());
        $result->setCommentWithRelationsTerrainGeoJsonMember2(new CommentWithRelations_terrain_geoJsonMember2());
        $result->setCommentWithRelationsTerrainGeoJsonMember3(new CommentWithRelations_terrain_geoJsonMember3());
        $result->setCommentWithRelationsTerrainGeoJsonMember4(new CommentWithRelations_terrain_geoJsonMember4());
        return $result;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember1 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember1
     * @return CommentWithRelations_terrain_geoJsonMember1|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember1(): ?CommentWithRelations_terrain_geoJsonMember1 {
        return $this->commentWithRelations_terrain_geoJsonMember1;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember2 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember2
     * @return CommentWithRelations_terrain_geoJsonMember2|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember2(): ?CommentWithRelations_terrain_geoJsonMember2 {
        return $this->commentWithRelations_terrain_geoJsonMember2;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember3 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember3
     * @return CommentWithRelations_terrain_geoJsonMember3|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember3(): ?CommentWithRelations_terrain_geoJsonMember3 {
        return $this->commentWithRelations_terrain_geoJsonMember3;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember4 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember4
     * @return CommentWithRelations_terrain_geoJsonMember4|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember4(): ?CommentWithRelations_terrain_geoJsonMember4 {
        return $this->commentWithRelations_terrain_geoJsonMember4;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommentWithRelationsTerrainGeoJsonMember1() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember2() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember3() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommentWithRelationsTerrainGeoJsonMember1(), $this->getCommentWithRelationsTerrainGeoJsonMember2(), $this->getCommentWithRelationsTerrainGeoJsonMember3(), $this->getCommentWithRelationsTerrainGeoJsonMember4());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCommentWithRelationsTerrainGeoJsonMember1(), $this->getCommentWithRelationsTerrainGeoJsonMember2(), $this->getCommentWithRelationsTerrainGeoJsonMember3(), $this->getCommentWithRelationsTerrainGeoJsonMember4());
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember1 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember1
     * @param CommentWithRelations_terrain_geoJsonMember1|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember1 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember1(?CommentWithRelations_terrain_geoJsonMember1 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember1 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember2 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember2
     * @param CommentWithRelations_terrain_geoJsonMember2|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember2 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember2(?CommentWithRelations_terrain_geoJsonMember2 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember2 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember3 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember3
     * @param CommentWithRelations_terrain_geoJsonMember3|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember3 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember3(?CommentWithRelations_terrain_geoJsonMember3 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember3 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember4 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember4
     * @param CommentWithRelations_terrain_geoJsonMember4|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember4 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember4(?CommentWithRelations_terrain_geoJsonMember4 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember4 = $value;
    }

}
