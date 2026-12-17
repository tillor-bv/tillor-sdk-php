<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommentWithRelations_terrain_geoJsonMember8_geometryMember1, CommentWithRelations_terrain_geoJsonMember8_geometryMember2, CommentWithRelations_terrain_geoJsonMember8_geometryMember3, CommentWithRelations_terrain_geoJsonMember8_geometryMember4, CommentWithRelations_terrain_geoJsonMember8_geometryMember5, CommentWithRelations_terrain_geoJsonMember8_geometryMember6, CommentWithRelations_terrain_geoJsonMember8_geometryMember7
*/
class CommentWithRelations_terrain_geoJsonMember8_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommentWithRelations_terrain_geoJsonMember8_geometryMember1|null $commentWithRelations_terrain_geoJsonMember8_geometryMember1 Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember1
    */
    private ?CommentWithRelations_terrain_geoJsonMember8_geometryMember1 $commentWithRelations_terrain_geoJsonMember8_geometryMember1 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember8_geometryMember2|null $commentWithRelations_terrain_geoJsonMember8_geometryMember2 Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember2
    */
    private ?CommentWithRelations_terrain_geoJsonMember8_geometryMember2 $commentWithRelations_terrain_geoJsonMember8_geometryMember2 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember8_geometryMember3|null $commentWithRelations_terrain_geoJsonMember8_geometryMember3 Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember3
    */
    private ?CommentWithRelations_terrain_geoJsonMember8_geometryMember3 $commentWithRelations_terrain_geoJsonMember8_geometryMember3 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember8_geometryMember4|null $commentWithRelations_terrain_geoJsonMember8_geometryMember4 Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember4
    */
    private ?CommentWithRelations_terrain_geoJsonMember8_geometryMember4 $commentWithRelations_terrain_geoJsonMember8_geometryMember4 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember8_geometryMember5|null $commentWithRelations_terrain_geoJsonMember8_geometryMember5 Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember5
    */
    private ?CommentWithRelations_terrain_geoJsonMember8_geometryMember5 $commentWithRelations_terrain_geoJsonMember8_geometryMember5 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember8_geometryMember6|null $commentWithRelations_terrain_geoJsonMember8_geometryMember6 Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember6
    */
    private ?CommentWithRelations_terrain_geoJsonMember8_geometryMember6 $commentWithRelations_terrain_geoJsonMember8_geometryMember6 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember8_geometryMember7|null $commentWithRelations_terrain_geoJsonMember8_geometryMember7 Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember7
    */
    private ?CommentWithRelations_terrain_geoJsonMember8_geometryMember7 $commentWithRelations_terrain_geoJsonMember8_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommentWithRelations_terrain_geoJsonMember8_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommentWithRelations_terrain_geoJsonMember8_geometry {
        $result = new CommentWithRelations_terrain_geoJsonMember8_geometry();
        $result->setCommentWithRelationsTerrainGeoJsonMember8GeometryMember1(new CommentWithRelations_terrain_geoJsonMember8_geometryMember1());
        $result->setCommentWithRelationsTerrainGeoJsonMember8GeometryMember2(new CommentWithRelations_terrain_geoJsonMember8_geometryMember2());
        $result->setCommentWithRelationsTerrainGeoJsonMember8GeometryMember3(new CommentWithRelations_terrain_geoJsonMember8_geometryMember3());
        $result->setCommentWithRelationsTerrainGeoJsonMember8GeometryMember4(new CommentWithRelations_terrain_geoJsonMember8_geometryMember4());
        $result->setCommentWithRelationsTerrainGeoJsonMember8GeometryMember5(new CommentWithRelations_terrain_geoJsonMember8_geometryMember5());
        $result->setCommentWithRelationsTerrainGeoJsonMember8GeometryMember6(new CommentWithRelations_terrain_geoJsonMember8_geometryMember6());
        $result->setCommentWithRelationsTerrainGeoJsonMember8GeometryMember7(new CommentWithRelations_terrain_geoJsonMember8_geometryMember7());
        return $result;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember8_geometryMember1 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember1
     * @return CommentWithRelations_terrain_geoJsonMember8_geometryMember1|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember8GeometryMember1(): ?CommentWithRelations_terrain_geoJsonMember8_geometryMember1 {
        return $this->commentWithRelations_terrain_geoJsonMember8_geometryMember1;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember8_geometryMember2 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember2
     * @return CommentWithRelations_terrain_geoJsonMember8_geometryMember2|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember8GeometryMember2(): ?CommentWithRelations_terrain_geoJsonMember8_geometryMember2 {
        return $this->commentWithRelations_terrain_geoJsonMember8_geometryMember2;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember8_geometryMember3 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember3
     * @return CommentWithRelations_terrain_geoJsonMember8_geometryMember3|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember8GeometryMember3(): ?CommentWithRelations_terrain_geoJsonMember8_geometryMember3 {
        return $this->commentWithRelations_terrain_geoJsonMember8_geometryMember3;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember8_geometryMember4 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember4
     * @return CommentWithRelations_terrain_geoJsonMember8_geometryMember4|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember8GeometryMember4(): ?CommentWithRelations_terrain_geoJsonMember8_geometryMember4 {
        return $this->commentWithRelations_terrain_geoJsonMember8_geometryMember4;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember8_geometryMember5 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember5
     * @return CommentWithRelations_terrain_geoJsonMember8_geometryMember5|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember8GeometryMember5(): ?CommentWithRelations_terrain_geoJsonMember8_geometryMember5 {
        return $this->commentWithRelations_terrain_geoJsonMember8_geometryMember5;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember8_geometryMember6 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember6
     * @return CommentWithRelations_terrain_geoJsonMember8_geometryMember6|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember8GeometryMember6(): ?CommentWithRelations_terrain_geoJsonMember8_geometryMember6 {
        return $this->commentWithRelations_terrain_geoJsonMember8_geometryMember6;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember8_geometryMember7 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember7
     * @return CommentWithRelations_terrain_geoJsonMember8_geometryMember7|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember8GeometryMember7(): ?CommentWithRelations_terrain_geoJsonMember8_geometryMember7 {
        return $this->commentWithRelations_terrain_geoJsonMember8_geometryMember7;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember1() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember2() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember3() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember4() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember5() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember6() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember1(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember2(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember3(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember4(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember5(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember6(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember7());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember1(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember2(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember3(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember4(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember5(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember6(), $this->getCommentWithRelationsTerrainGeoJsonMember8GeometryMember7());
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember8_geometryMember1 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember1
     * @param CommentWithRelations_terrain_geoJsonMember8_geometryMember1|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember8_geometryMember1 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember8GeometryMember1(?CommentWithRelations_terrain_geoJsonMember8_geometryMember1 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember8_geometryMember1 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember8_geometryMember2 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember2
     * @param CommentWithRelations_terrain_geoJsonMember8_geometryMember2|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember8_geometryMember2 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember8GeometryMember2(?CommentWithRelations_terrain_geoJsonMember8_geometryMember2 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember8_geometryMember2 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember8_geometryMember3 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember3
     * @param CommentWithRelations_terrain_geoJsonMember8_geometryMember3|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember8_geometryMember3 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember8GeometryMember3(?CommentWithRelations_terrain_geoJsonMember8_geometryMember3 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember8_geometryMember3 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember8_geometryMember4 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember4
     * @param CommentWithRelations_terrain_geoJsonMember8_geometryMember4|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember8_geometryMember4 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember8GeometryMember4(?CommentWithRelations_terrain_geoJsonMember8_geometryMember4 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember8_geometryMember4 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember8_geometryMember5 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember5
     * @param CommentWithRelations_terrain_geoJsonMember8_geometryMember5|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember8_geometryMember5 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember8GeometryMember5(?CommentWithRelations_terrain_geoJsonMember8_geometryMember5 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember8_geometryMember5 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember8_geometryMember6 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember6
     * @param CommentWithRelations_terrain_geoJsonMember8_geometryMember6|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember8_geometryMember6 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember8GeometryMember6(?CommentWithRelations_terrain_geoJsonMember8_geometryMember6 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember8_geometryMember6 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember8_geometryMember7 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8_geometryMember7
     * @param CommentWithRelations_terrain_geoJsonMember8_geometryMember7|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember8_geometryMember7 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember8GeometryMember7(?CommentWithRelations_terrain_geoJsonMember8_geometryMember7 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember8_geometryMember7 = $value;
    }

}
