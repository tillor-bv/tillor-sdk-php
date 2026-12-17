<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ReservationWithRelations_preferredTerrain_geoJsonMember1, ReservationWithRelations_preferredTerrain_geoJsonMember2, ReservationWithRelations_preferredTerrain_geoJsonMember3, ReservationWithRelations_preferredTerrain_geoJsonMember4, ReservationWithRelations_preferredTerrain_geoJsonMember5, ReservationWithRelations_preferredTerrain_geoJsonMember6, ReservationWithRelations_preferredTerrain_geoJsonMember7, ReservationWithRelations_preferredTerrain_geoJsonMember8, ReservationWithRelations_preferredTerrain_geoJsonMember9
*/
class ReservationWithRelations_preferredTerrain_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember1|null $reservationWithRelations_preferredTerrain_geoJsonMember1 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember1
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember1 $reservationWithRelations_preferredTerrain_geoJsonMember1 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember2|null $reservationWithRelations_preferredTerrain_geoJsonMember2 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember2
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember2 $reservationWithRelations_preferredTerrain_geoJsonMember2 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember3|null $reservationWithRelations_preferredTerrain_geoJsonMember3 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember3
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember3 $reservationWithRelations_preferredTerrain_geoJsonMember3 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember4|null $reservationWithRelations_preferredTerrain_geoJsonMember4 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember4
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember4 $reservationWithRelations_preferredTerrain_geoJsonMember4 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember5|null $reservationWithRelations_preferredTerrain_geoJsonMember5 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember5
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember5 $reservationWithRelations_preferredTerrain_geoJsonMember5 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember6|null $reservationWithRelations_preferredTerrain_geoJsonMember6 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember6
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember6 $reservationWithRelations_preferredTerrain_geoJsonMember6 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember7|null $reservationWithRelations_preferredTerrain_geoJsonMember7 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember7
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember7 $reservationWithRelations_preferredTerrain_geoJsonMember7 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember8|null $reservationWithRelations_preferredTerrain_geoJsonMember8 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember8
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember8 $reservationWithRelations_preferredTerrain_geoJsonMember8 = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9|null $reservationWithRelations_preferredTerrain_geoJsonMember9 Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9 $reservationWithRelations_preferredTerrain_geoJsonMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationWithRelations_preferredTerrain_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationWithRelations_preferredTerrain_geoJson {
        $result = new ReservationWithRelations_preferredTerrain_geoJson();
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember1(new ReservationWithRelations_preferredTerrain_geoJsonMember1());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember2(new ReservationWithRelations_preferredTerrain_geoJsonMember2());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember3(new ReservationWithRelations_preferredTerrain_geoJsonMember3());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember4(new ReservationWithRelations_preferredTerrain_geoJsonMember4());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember5(new ReservationWithRelations_preferredTerrain_geoJsonMember5());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember6(new ReservationWithRelations_preferredTerrain_geoJsonMember6());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember7(new ReservationWithRelations_preferredTerrain_geoJsonMember7());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember8(new ReservationWithRelations_preferredTerrain_geoJsonMember8());
        $result->setReservationWithRelationsPreferredTerrainGeoJsonMember9(new ReservationWithRelations_preferredTerrain_geoJsonMember9());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getReservationWithRelationsPreferredTerrainGeoJsonMember1() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember2() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember3() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember4() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember5() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember6() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember7() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember8() !== null || $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getReservationWithRelationsPreferredTerrainGeoJsonMember1(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember2(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember3(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember4(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember5(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember6(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember7(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember8(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9());
        }
        return [];
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember1 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember1
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember1|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember1(): ?ReservationWithRelations_preferredTerrain_geoJsonMember1 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember1;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember2 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember2
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember2|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember2(): ?ReservationWithRelations_preferredTerrain_geoJsonMember2 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember2;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember3 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember3
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember3|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember3(): ?ReservationWithRelations_preferredTerrain_geoJsonMember3 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember3;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember4 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember4
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember4|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember4(): ?ReservationWithRelations_preferredTerrain_geoJsonMember4 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember4;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember5 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember5
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember5|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember5(): ?ReservationWithRelations_preferredTerrain_geoJsonMember5 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember5;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember6 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember6
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember6|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember6(): ?ReservationWithRelations_preferredTerrain_geoJsonMember6 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember6;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember7 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember7
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember7|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember7(): ?ReservationWithRelations_preferredTerrain_geoJsonMember7 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember7;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember8 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember8
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember8|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember8(): ?ReservationWithRelations_preferredTerrain_geoJsonMember8 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember8;
    }

    /**
     * Gets the ReservationWithRelations_preferredTerrain_geoJsonMember9 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9|null
    */
    public function getReservationWithRelationsPreferredTerrainGeoJsonMember9(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9 {
        return $this->reservationWithRelations_preferredTerrain_geoJsonMember9;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getReservationWithRelationsPreferredTerrainGeoJsonMember1(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember2(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember3(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember4(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember5(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember6(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember7(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember8(), $this->getReservationWithRelationsPreferredTerrainGeoJsonMember9());
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember1 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember1
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember1|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember1 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember1(?ReservationWithRelations_preferredTerrain_geoJsonMember1 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember1 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember2 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember2
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember2|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember2 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember2(?ReservationWithRelations_preferredTerrain_geoJsonMember2 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember2 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember3 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember3
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember3|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember3 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember3(?ReservationWithRelations_preferredTerrain_geoJsonMember3 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember3 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember4 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember4
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember4|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember4 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember4(?ReservationWithRelations_preferredTerrain_geoJsonMember4 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember4 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember5 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember5
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember5|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember5 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember5(?ReservationWithRelations_preferredTerrain_geoJsonMember5 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember5 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember6 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember6
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember6|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember6 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember6(?ReservationWithRelations_preferredTerrain_geoJsonMember6 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember6 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember7 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember7
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember7|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember7 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember7(?ReservationWithRelations_preferredTerrain_geoJsonMember7 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember7 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember8 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember8
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember8|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember8 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember8(?ReservationWithRelations_preferredTerrain_geoJsonMember8 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember8 = $value;
    }

    /**
     * Sets the ReservationWithRelations_preferredTerrain_geoJsonMember9 property value. Composed type representation for type ReservationWithRelations_preferredTerrain_geoJsonMember9
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9|null $value Value to set for the ReservationWithRelations_preferredTerrain_geoJsonMember9 property.
    */
    public function setReservationWithRelationsPreferredTerrainGeoJsonMember9(?ReservationWithRelations_preferredTerrain_geoJsonMember9 $value): void {
        $this->reservationWithRelations_preferredTerrain_geoJsonMember9 = $value;
    }

}
