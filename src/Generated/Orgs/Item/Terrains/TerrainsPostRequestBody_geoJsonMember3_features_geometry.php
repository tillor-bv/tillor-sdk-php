<?php

namespace Tillor\Generated\Orgs\Item\Terrains;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1, TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2, TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3, TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4, TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5, TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6, TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7
*/
class TerrainsPostRequestBody_geoJsonMember3_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1|null $terrainsPostRequestBody_geoJsonMember3_features_geometryMember1 Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1
    */
    private ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1 $terrainsPostRequestBody_geoJsonMember3_features_geometryMember1 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2|null $terrainsPostRequestBody_geoJsonMember3_features_geometryMember2 Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2
    */
    private ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2 $terrainsPostRequestBody_geoJsonMember3_features_geometryMember2 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3|null $terrainsPostRequestBody_geoJsonMember3_features_geometryMember3 Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3
    */
    private ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3 $terrainsPostRequestBody_geoJsonMember3_features_geometryMember3 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4|null $terrainsPostRequestBody_geoJsonMember3_features_geometryMember4 Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4
    */
    private ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4 $terrainsPostRequestBody_geoJsonMember3_features_geometryMember4 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5|null $terrainsPostRequestBody_geoJsonMember3_features_geometryMember5 Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5
    */
    private ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5 $terrainsPostRequestBody_geoJsonMember3_features_geometryMember5 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6|null $terrainsPostRequestBody_geoJsonMember3_features_geometryMember6 Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6
    */
    private ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6 $terrainsPostRequestBody_geoJsonMember3_features_geometryMember6 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7|null $terrainsPostRequestBody_geoJsonMember3_features_geometryMember7 Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7
    */
    private ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7 $terrainsPostRequestBody_geoJsonMember3_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPostRequestBody_geoJsonMember3_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPostRequestBody_geoJsonMember3_features_geometry {
        $result = new TerrainsPostRequestBody_geoJsonMember3_features_geometry();
        $result->setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember1(new TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1());
        $result->setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember2(new TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2());
        $result->setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember3(new TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3());
        $result->setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember4(new TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4());
        $result->setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember5(new TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5());
        $result->setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember6(new TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6());
        $result->setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember7(new TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember1() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember2() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember3() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember4() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember5() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember6() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember1(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember2(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember3(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember4(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember5(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember6(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember1 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1
     * @return TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember1(): ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1 {
        return $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember1;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember2 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2
     * @return TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember2(): ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2 {
        return $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember2;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember3 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3
     * @return TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember3(): ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3 {
        return $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember3;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember4 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4
     * @return TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember4(): ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4 {
        return $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember4;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember5 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5
     * @return TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember5(): ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5 {
        return $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember5;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember6 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6
     * @return TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember6(): ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6 {
        return $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember6;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember7 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7
     * @return TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember7(): ?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7 {
        return $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember1(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember2(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember3(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember4(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember5(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember6(), $this->getTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember7());
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember1 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1
     * @param TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1|null $value Value to set for the terrainsPostRequestBody_geoJsonMember3_features_geometryMember1 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember1(?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember1 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember1 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember2 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2
     * @param TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2|null $value Value to set for the terrainsPostRequestBody_geoJsonMember3_features_geometryMember2 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember2(?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember2 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember2 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember3 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3
     * @param TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3|null $value Value to set for the terrainsPostRequestBody_geoJsonMember3_features_geometryMember3 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember3(?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember3 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember3 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember4 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4
     * @param TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4|null $value Value to set for the terrainsPostRequestBody_geoJsonMember3_features_geometryMember4 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember4(?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember4 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember4 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember5 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5
     * @param TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5|null $value Value to set for the terrainsPostRequestBody_geoJsonMember3_features_geometryMember5 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember5(?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember5 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember5 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember6 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6
     * @param TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6|null $value Value to set for the terrainsPostRequestBody_geoJsonMember3_features_geometryMember6 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember6(?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember6 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember6 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember3_features_geometryMember7 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7
     * @param TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7|null $value Value to set for the terrainsPostRequestBody_geoJsonMember3_features_geometryMember7 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember3FeaturesGeometryMember7(?TerrainsPostRequestBody_geoJsonMember3_features_geometryMember7 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember3_features_geometryMember7 = $value;
    }

}
