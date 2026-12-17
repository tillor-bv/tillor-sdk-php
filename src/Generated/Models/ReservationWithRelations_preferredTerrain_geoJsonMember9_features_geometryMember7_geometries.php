<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5, ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6
*/
class ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometries {
        $result = new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometries();
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(new ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = $value;
    }

}
