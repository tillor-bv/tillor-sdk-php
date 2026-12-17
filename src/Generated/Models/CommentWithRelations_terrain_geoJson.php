<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommentWithRelations_terrain_geoJsonMember1, CommentWithRelations_terrain_geoJsonMember2, CommentWithRelations_terrain_geoJsonMember3, CommentWithRelations_terrain_geoJsonMember4, CommentWithRelations_terrain_geoJsonMember5, CommentWithRelations_terrain_geoJsonMember6, CommentWithRelations_terrain_geoJsonMember7, CommentWithRelations_terrain_geoJsonMember8, CommentWithRelations_terrain_geoJsonMember9
*/
class CommentWithRelations_terrain_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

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
     * @var CommentWithRelations_terrain_geoJsonMember5|null $commentWithRelations_terrain_geoJsonMember5 Composed type representation for type CommentWithRelations_terrain_geoJsonMember5
    */
    private ?CommentWithRelations_terrain_geoJsonMember5 $commentWithRelations_terrain_geoJsonMember5 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember6|null $commentWithRelations_terrain_geoJsonMember6 Composed type representation for type CommentWithRelations_terrain_geoJsonMember6
    */
    private ?CommentWithRelations_terrain_geoJsonMember6 $commentWithRelations_terrain_geoJsonMember6 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember7|null $commentWithRelations_terrain_geoJsonMember7 Composed type representation for type CommentWithRelations_terrain_geoJsonMember7
    */
    private ?CommentWithRelations_terrain_geoJsonMember7 $commentWithRelations_terrain_geoJsonMember7 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember8|null $commentWithRelations_terrain_geoJsonMember8 Composed type representation for type CommentWithRelations_terrain_geoJsonMember8
    */
    private ?CommentWithRelations_terrain_geoJsonMember8 $commentWithRelations_terrain_geoJsonMember8 = null;
    
    /**
     * @var CommentWithRelations_terrain_geoJsonMember9|null $commentWithRelations_terrain_geoJsonMember9 Composed type representation for type CommentWithRelations_terrain_geoJsonMember9
    */
    private ?CommentWithRelations_terrain_geoJsonMember9 $commentWithRelations_terrain_geoJsonMember9 = null;
    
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
        $result->setCommentWithRelationsTerrainGeoJsonMember5(new CommentWithRelations_terrain_geoJsonMember5());
        $result->setCommentWithRelationsTerrainGeoJsonMember6(new CommentWithRelations_terrain_geoJsonMember6());
        $result->setCommentWithRelationsTerrainGeoJsonMember7(new CommentWithRelations_terrain_geoJsonMember7());
        $result->setCommentWithRelationsTerrainGeoJsonMember8(new CommentWithRelations_terrain_geoJsonMember8());
        $result->setCommentWithRelationsTerrainGeoJsonMember9(new CommentWithRelations_terrain_geoJsonMember9());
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
     * Gets the CommentWithRelations_terrain_geoJsonMember5 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember5
     * @return CommentWithRelations_terrain_geoJsonMember5|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember5(): ?CommentWithRelations_terrain_geoJsonMember5 {
        return $this->commentWithRelations_terrain_geoJsonMember5;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember6 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember6
     * @return CommentWithRelations_terrain_geoJsonMember6|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember6(): ?CommentWithRelations_terrain_geoJsonMember6 {
        return $this->commentWithRelations_terrain_geoJsonMember6;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember7 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember7
     * @return CommentWithRelations_terrain_geoJsonMember7|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember7(): ?CommentWithRelations_terrain_geoJsonMember7 {
        return $this->commentWithRelations_terrain_geoJsonMember7;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember8 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8
     * @return CommentWithRelations_terrain_geoJsonMember8|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember8(): ?CommentWithRelations_terrain_geoJsonMember8 {
        return $this->commentWithRelations_terrain_geoJsonMember8;
    }

    /**
     * Gets the CommentWithRelations_terrain_geoJsonMember9 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9
     * @return CommentWithRelations_terrain_geoJsonMember9|null
    */
    public function getCommentWithRelationsTerrainGeoJsonMember9(): ?CommentWithRelations_terrain_geoJsonMember9 {
        return $this->commentWithRelations_terrain_geoJsonMember9;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommentWithRelationsTerrainGeoJsonMember1() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember2() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember3() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember4() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember5() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember6() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember7() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember8() !== null || $this->getCommentWithRelationsTerrainGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommentWithRelationsTerrainGeoJsonMember1(), $this->getCommentWithRelationsTerrainGeoJsonMember2(), $this->getCommentWithRelationsTerrainGeoJsonMember3(), $this->getCommentWithRelationsTerrainGeoJsonMember4(), $this->getCommentWithRelationsTerrainGeoJsonMember5(), $this->getCommentWithRelationsTerrainGeoJsonMember6(), $this->getCommentWithRelationsTerrainGeoJsonMember7(), $this->getCommentWithRelationsTerrainGeoJsonMember8(), $this->getCommentWithRelationsTerrainGeoJsonMember9());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCommentWithRelationsTerrainGeoJsonMember1(), $this->getCommentWithRelationsTerrainGeoJsonMember2(), $this->getCommentWithRelationsTerrainGeoJsonMember3(), $this->getCommentWithRelationsTerrainGeoJsonMember4(), $this->getCommentWithRelationsTerrainGeoJsonMember5(), $this->getCommentWithRelationsTerrainGeoJsonMember6(), $this->getCommentWithRelationsTerrainGeoJsonMember7(), $this->getCommentWithRelationsTerrainGeoJsonMember8(), $this->getCommentWithRelationsTerrainGeoJsonMember9());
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

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember5 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember5
     * @param CommentWithRelations_terrain_geoJsonMember5|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember5 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember5(?CommentWithRelations_terrain_geoJsonMember5 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember5 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember6 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember6
     * @param CommentWithRelations_terrain_geoJsonMember6|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember6 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember6(?CommentWithRelations_terrain_geoJsonMember6 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember6 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember7 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember7
     * @param CommentWithRelations_terrain_geoJsonMember7|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember7 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember7(?CommentWithRelations_terrain_geoJsonMember7 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember7 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember8 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember8
     * @param CommentWithRelations_terrain_geoJsonMember8|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember8 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember8(?CommentWithRelations_terrain_geoJsonMember8 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember8 = $value;
    }

    /**
     * Sets the CommentWithRelations_terrain_geoJsonMember9 property value. Composed type representation for type CommentWithRelations_terrain_geoJsonMember9
     * @param CommentWithRelations_terrain_geoJsonMember9|null $value Value to set for the CommentWithRelations_terrain_geoJsonMember9 property.
    */
    public function setCommentWithRelationsTerrainGeoJsonMember9(?CommentWithRelations_terrain_geoJsonMember9 $value): void {
        $this->commentWithRelations_terrain_geoJsonMember9 = $value;
    }

}
