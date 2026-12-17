<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5, CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
*/
class CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
    */
    private ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries {
        $result = new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries();
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5());
        $result->setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(new CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @return CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(): ?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 {
        return $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @param CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(?CommentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = $value;
    }

}
