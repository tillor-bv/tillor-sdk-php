<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7
*/
class ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry {
        $result = new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry();
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember1(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember2(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember3(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember4(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember5(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember6(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember1() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember2() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember3() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember4() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember5() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember6() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember1(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember2(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember3(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember4(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember5(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember6(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7());
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember1(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember1 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember2(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember2 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember3(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember3 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember4(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember4 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember5(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember5 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember6(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember6 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7 = $value;
    }

}
