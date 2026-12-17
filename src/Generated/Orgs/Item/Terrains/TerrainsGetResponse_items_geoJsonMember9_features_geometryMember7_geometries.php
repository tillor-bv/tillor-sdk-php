<?php

namespace Tillor\Generated\Orgs\Item\Terrains;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1, TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2, TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3, TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4, TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5, TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6
*/
class TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1|null $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1 Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1
    */
    private ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1 $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2|null $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2 Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2
    */
    private ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2 $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3|null $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3 Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3
    */
    private ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3 $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4|null $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4 Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4
    */
    private ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4 $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5|null $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5 Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5
    */
    private ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5 $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6|null $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6 Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6
    */
    private ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6 $terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometries {
        $result = new TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometries();
        $result->setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(new TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1());
        $result->setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(new TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2());
        $result->setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(new TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3());
        $result->setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(new TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4());
        $result->setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(new TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5());
        $result->setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(new TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @return TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(): ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1 {
        return $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @return TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(): ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2 {
        return $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @return TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(): ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3 {
        return $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @return TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(): ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4 {
        return $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @return TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(): ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5 {
        return $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @return TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(): ?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6 {
        return $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @param TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1|null $value Value to set for the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @param TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2|null $value Value to set for the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @param TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3|null $value Value to set for the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @param TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4|null $value Value to set for the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @param TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5|null $value Value to set for the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @param TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6|null $value Value to set for the terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(?TerrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember9_features_geometryMember7_geometriesMember6 = $value;
    }

}
