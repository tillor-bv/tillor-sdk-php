<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7
*/
class CommentWithRelations_terrain_geoJsonMember9_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember1 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember1 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember2 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember2 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember3 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember3 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember4 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember4 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember5 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember5 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember6 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember6 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommentWithRelations_terrain_geoJsonMember9_features_geometry {
        $result = new CommentWithRelations_terrain_geoJsonMember9_features_geometry();
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7());
        return $result;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember1;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember2;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember3;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember4;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember5;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember6;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7());
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember1 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember1 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember2 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember2 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember3 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember3 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember4 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember4 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember5 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember5 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember6 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember6 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7 = $value;
    }

}
