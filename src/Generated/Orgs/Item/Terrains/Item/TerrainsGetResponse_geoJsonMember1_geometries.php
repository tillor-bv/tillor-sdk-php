<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsGetResponse_geoJsonMember1_geometriesMember1, TerrainsGetResponse_geoJsonMember1_geometriesMember2, TerrainsGetResponse_geoJsonMember1_geometriesMember3, TerrainsGetResponse_geoJsonMember1_geometriesMember4, TerrainsGetResponse_geoJsonMember1_geometriesMember5, TerrainsGetResponse_geoJsonMember1_geometriesMember6
*/
class TerrainsGetResponse_geoJsonMember1_geometries implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var TerrainsGetResponse_geoJsonMember1_geometriesMember1|null $terrainsGetResponse_geoJsonMember1_geometriesMember1 Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember1
    */
    private ?TerrainsGetResponse_geoJsonMember1_geometriesMember1 $terrainsGetResponse_geoJsonMember1_geometriesMember1 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember1_geometriesMember2|null $terrainsGetResponse_geoJsonMember1_geometriesMember2 Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember2
    */
    private ?TerrainsGetResponse_geoJsonMember1_geometriesMember2 $terrainsGetResponse_geoJsonMember1_geometriesMember2 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember1_geometriesMember3|null $terrainsGetResponse_geoJsonMember1_geometriesMember3 Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember3
    */
    private ?TerrainsGetResponse_geoJsonMember1_geometriesMember3 $terrainsGetResponse_geoJsonMember1_geometriesMember3 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember1_geometriesMember4|null $terrainsGetResponse_geoJsonMember1_geometriesMember4 Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember4
    */
    private ?TerrainsGetResponse_geoJsonMember1_geometriesMember4 $terrainsGetResponse_geoJsonMember1_geometriesMember4 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember1_geometriesMember5|null $terrainsGetResponse_geoJsonMember1_geometriesMember5 Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember5
    */
    private ?TerrainsGetResponse_geoJsonMember1_geometriesMember5 $terrainsGetResponse_geoJsonMember1_geometriesMember5 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember1_geometriesMember6|null $terrainsGetResponse_geoJsonMember1_geometriesMember6 Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember6
    */
    private ?TerrainsGetResponse_geoJsonMember1_geometriesMember6 $terrainsGetResponse_geoJsonMember1_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsGetResponse_geoJsonMember1_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsGetResponse_geoJsonMember1_geometries {
        $result = new TerrainsGetResponse_geoJsonMember1_geometries();
        $result->setTerrainsGetResponseGeoJsonMember1GeometriesMember1(new TerrainsGetResponse_geoJsonMember1_geometriesMember1());
        $result->setTerrainsGetResponseGeoJsonMember1GeometriesMember2(new TerrainsGetResponse_geoJsonMember1_geometriesMember2());
        $result->setTerrainsGetResponseGeoJsonMember1GeometriesMember3(new TerrainsGetResponse_geoJsonMember1_geometriesMember3());
        $result->setTerrainsGetResponseGeoJsonMember1GeometriesMember4(new TerrainsGetResponse_geoJsonMember1_geometriesMember4());
        $result->setTerrainsGetResponseGeoJsonMember1GeometriesMember5(new TerrainsGetResponse_geoJsonMember1_geometriesMember5());
        $result->setTerrainsGetResponseGeoJsonMember1GeometriesMember6(new TerrainsGetResponse_geoJsonMember1_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsGetResponseGeoJsonMember1GeometriesMember1() !== null || $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember2() !== null || $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember3() !== null || $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember4() !== null || $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember5() !== null || $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsGetResponseGeoJsonMember1GeometriesMember1(), $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember2(), $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember3(), $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember4(), $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember5(), $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember1_geometriesMember1 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember1
     * @return TerrainsGetResponse_geoJsonMember1_geometriesMember1|null
    */
    public function getTerrainsGetResponseGeoJsonMember1GeometriesMember1(): ?TerrainsGetResponse_geoJsonMember1_geometriesMember1 {
        return $this->terrainsGetResponse_geoJsonMember1_geometriesMember1;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember1_geometriesMember2 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember2
     * @return TerrainsGetResponse_geoJsonMember1_geometriesMember2|null
    */
    public function getTerrainsGetResponseGeoJsonMember1GeometriesMember2(): ?TerrainsGetResponse_geoJsonMember1_geometriesMember2 {
        return $this->terrainsGetResponse_geoJsonMember1_geometriesMember2;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember1_geometriesMember3 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember3
     * @return TerrainsGetResponse_geoJsonMember1_geometriesMember3|null
    */
    public function getTerrainsGetResponseGeoJsonMember1GeometriesMember3(): ?TerrainsGetResponse_geoJsonMember1_geometriesMember3 {
        return $this->terrainsGetResponse_geoJsonMember1_geometriesMember3;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember1_geometriesMember4 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember4
     * @return TerrainsGetResponse_geoJsonMember1_geometriesMember4|null
    */
    public function getTerrainsGetResponseGeoJsonMember1GeometriesMember4(): ?TerrainsGetResponse_geoJsonMember1_geometriesMember4 {
        return $this->terrainsGetResponse_geoJsonMember1_geometriesMember4;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember1_geometriesMember5 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember5
     * @return TerrainsGetResponse_geoJsonMember1_geometriesMember5|null
    */
    public function getTerrainsGetResponseGeoJsonMember1GeometriesMember5(): ?TerrainsGetResponse_geoJsonMember1_geometriesMember5 {
        return $this->terrainsGetResponse_geoJsonMember1_geometriesMember5;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember1_geometriesMember6 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember6
     * @return TerrainsGetResponse_geoJsonMember1_geometriesMember6|null
    */
    public function getTerrainsGetResponseGeoJsonMember1GeometriesMember6(): ?TerrainsGetResponse_geoJsonMember1_geometriesMember6 {
        return $this->terrainsGetResponse_geoJsonMember1_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember1(), $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember2(), $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember3(), $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember4(), $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember5(), $this->getTerrainsGetResponseGeoJsonMember1GeometriesMember6());
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember1_geometriesMember1 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember1
     * @param TerrainsGetResponse_geoJsonMember1_geometriesMember1|null $value Value to set for the TerrainsGetResponse_geoJsonMember1_geometriesMember1 property.
    */
    public function setTerrainsGetResponseGeoJsonMember1GeometriesMember1(?TerrainsGetResponse_geoJsonMember1_geometriesMember1 $value): void {
        $this->terrainsGetResponse_geoJsonMember1_geometriesMember1 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember1_geometriesMember2 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember2
     * @param TerrainsGetResponse_geoJsonMember1_geometriesMember2|null $value Value to set for the TerrainsGetResponse_geoJsonMember1_geometriesMember2 property.
    */
    public function setTerrainsGetResponseGeoJsonMember1GeometriesMember2(?TerrainsGetResponse_geoJsonMember1_geometriesMember2 $value): void {
        $this->terrainsGetResponse_geoJsonMember1_geometriesMember2 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember1_geometriesMember3 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember3
     * @param TerrainsGetResponse_geoJsonMember1_geometriesMember3|null $value Value to set for the TerrainsGetResponse_geoJsonMember1_geometriesMember3 property.
    */
    public function setTerrainsGetResponseGeoJsonMember1GeometriesMember3(?TerrainsGetResponse_geoJsonMember1_geometriesMember3 $value): void {
        $this->terrainsGetResponse_geoJsonMember1_geometriesMember3 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember1_geometriesMember4 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember4
     * @param TerrainsGetResponse_geoJsonMember1_geometriesMember4|null $value Value to set for the TerrainsGetResponse_geoJsonMember1_geometriesMember4 property.
    */
    public function setTerrainsGetResponseGeoJsonMember1GeometriesMember4(?TerrainsGetResponse_geoJsonMember1_geometriesMember4 $value): void {
        $this->terrainsGetResponse_geoJsonMember1_geometriesMember4 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember1_geometriesMember5 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember5
     * @param TerrainsGetResponse_geoJsonMember1_geometriesMember5|null $value Value to set for the TerrainsGetResponse_geoJsonMember1_geometriesMember5 property.
    */
    public function setTerrainsGetResponseGeoJsonMember1GeometriesMember5(?TerrainsGetResponse_geoJsonMember1_geometriesMember5 $value): void {
        $this->terrainsGetResponse_geoJsonMember1_geometriesMember5 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember1_geometriesMember6 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1_geometriesMember6
     * @param TerrainsGetResponse_geoJsonMember1_geometriesMember6|null $value Value to set for the TerrainsGetResponse_geoJsonMember1_geometriesMember6 property.
    */
    public function setTerrainsGetResponseGeoJsonMember1GeometriesMember6(?TerrainsGetResponse_geoJsonMember1_geometriesMember6 $value): void {
        $this->terrainsGetResponse_geoJsonMember1_geometriesMember6 = $value;
    }

}
