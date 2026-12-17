<?php

namespace Tillor\Generated\Orgs\Item\Terrains;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPostRequestBody_geoJsonMember2_geometryMember1, TerrainsPostRequestBody_geoJsonMember2_geometryMember2, TerrainsPostRequestBody_geoJsonMember2_geometryMember3, TerrainsPostRequestBody_geoJsonMember2_geometryMember4, TerrainsPostRequestBody_geoJsonMember2_geometryMember5, TerrainsPostRequestBody_geoJsonMember2_geometryMember6, TerrainsPostRequestBody_geoJsonMember2_geometryMember7
*/
class TerrainsPostRequestBody_geoJsonMember2_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPostRequestBody_geoJsonMember2_geometryMember1|null $terrainsPostRequestBody_geoJsonMember2_geometryMember1 Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember1
    */
    private ?TerrainsPostRequestBody_geoJsonMember2_geometryMember1 $terrainsPostRequestBody_geoJsonMember2_geometryMember1 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember2_geometryMember2|null $terrainsPostRequestBody_geoJsonMember2_geometryMember2 Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember2
    */
    private ?TerrainsPostRequestBody_geoJsonMember2_geometryMember2 $terrainsPostRequestBody_geoJsonMember2_geometryMember2 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember2_geometryMember3|null $terrainsPostRequestBody_geoJsonMember2_geometryMember3 Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember3
    */
    private ?TerrainsPostRequestBody_geoJsonMember2_geometryMember3 $terrainsPostRequestBody_geoJsonMember2_geometryMember3 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember2_geometryMember4|null $terrainsPostRequestBody_geoJsonMember2_geometryMember4 Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember4
    */
    private ?TerrainsPostRequestBody_geoJsonMember2_geometryMember4 $terrainsPostRequestBody_geoJsonMember2_geometryMember4 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember2_geometryMember5|null $terrainsPostRequestBody_geoJsonMember2_geometryMember5 Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember5
    */
    private ?TerrainsPostRequestBody_geoJsonMember2_geometryMember5 $terrainsPostRequestBody_geoJsonMember2_geometryMember5 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember2_geometryMember6|null $terrainsPostRequestBody_geoJsonMember2_geometryMember6 Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember6
    */
    private ?TerrainsPostRequestBody_geoJsonMember2_geometryMember6 $terrainsPostRequestBody_geoJsonMember2_geometryMember6 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember2_geometryMember7|null $terrainsPostRequestBody_geoJsonMember2_geometryMember7 Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember7
    */
    private ?TerrainsPostRequestBody_geoJsonMember2_geometryMember7 $terrainsPostRequestBody_geoJsonMember2_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPostRequestBody_geoJsonMember2_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPostRequestBody_geoJsonMember2_geometry {
        $result = new TerrainsPostRequestBody_geoJsonMember2_geometry();
        $result->setTerrainsPostRequestBodyGeoJsonMember2GeometryMember1(new TerrainsPostRequestBody_geoJsonMember2_geometryMember1());
        $result->setTerrainsPostRequestBodyGeoJsonMember2GeometryMember2(new TerrainsPostRequestBody_geoJsonMember2_geometryMember2());
        $result->setTerrainsPostRequestBodyGeoJsonMember2GeometryMember3(new TerrainsPostRequestBody_geoJsonMember2_geometryMember3());
        $result->setTerrainsPostRequestBodyGeoJsonMember2GeometryMember4(new TerrainsPostRequestBody_geoJsonMember2_geometryMember4());
        $result->setTerrainsPostRequestBodyGeoJsonMember2GeometryMember5(new TerrainsPostRequestBody_geoJsonMember2_geometryMember5());
        $result->setTerrainsPostRequestBodyGeoJsonMember2GeometryMember6(new TerrainsPostRequestBody_geoJsonMember2_geometryMember6());
        $result->setTerrainsPostRequestBodyGeoJsonMember2GeometryMember7(new TerrainsPostRequestBody_geoJsonMember2_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember1() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember2() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember3() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember4() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember5() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember6() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember1(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember2(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember3(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember4(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember5(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember6(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember7());
        }
        return [];
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember2_geometryMember1 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember1
     * @return TerrainsPostRequestBody_geoJsonMember2_geometryMember1|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember2GeometryMember1(): ?TerrainsPostRequestBody_geoJsonMember2_geometryMember1 {
        return $this->terrainsPostRequestBody_geoJsonMember2_geometryMember1;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember2_geometryMember2 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember2
     * @return TerrainsPostRequestBody_geoJsonMember2_geometryMember2|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember2GeometryMember2(): ?TerrainsPostRequestBody_geoJsonMember2_geometryMember2 {
        return $this->terrainsPostRequestBody_geoJsonMember2_geometryMember2;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember2_geometryMember3 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember3
     * @return TerrainsPostRequestBody_geoJsonMember2_geometryMember3|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember2GeometryMember3(): ?TerrainsPostRequestBody_geoJsonMember2_geometryMember3 {
        return $this->terrainsPostRequestBody_geoJsonMember2_geometryMember3;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember2_geometryMember4 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember4
     * @return TerrainsPostRequestBody_geoJsonMember2_geometryMember4|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember2GeometryMember4(): ?TerrainsPostRequestBody_geoJsonMember2_geometryMember4 {
        return $this->terrainsPostRequestBody_geoJsonMember2_geometryMember4;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember2_geometryMember5 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember5
     * @return TerrainsPostRequestBody_geoJsonMember2_geometryMember5|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember2GeometryMember5(): ?TerrainsPostRequestBody_geoJsonMember2_geometryMember5 {
        return $this->terrainsPostRequestBody_geoJsonMember2_geometryMember5;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember2_geometryMember6 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember6
     * @return TerrainsPostRequestBody_geoJsonMember2_geometryMember6|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember2GeometryMember6(): ?TerrainsPostRequestBody_geoJsonMember2_geometryMember6 {
        return $this->terrainsPostRequestBody_geoJsonMember2_geometryMember6;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember2_geometryMember7 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember7
     * @return TerrainsPostRequestBody_geoJsonMember2_geometryMember7|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember2GeometryMember7(): ?TerrainsPostRequestBody_geoJsonMember2_geometryMember7 {
        return $this->terrainsPostRequestBody_geoJsonMember2_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember1(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember2(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember3(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember4(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember5(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember6(), $this->getTerrainsPostRequestBodyGeoJsonMember2GeometryMember7());
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember2_geometryMember1 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember1
     * @param TerrainsPostRequestBody_geoJsonMember2_geometryMember1|null $value Value to set for the terrainsPostRequestBody_geoJsonMember2_geometryMember1 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember2GeometryMember1(?TerrainsPostRequestBody_geoJsonMember2_geometryMember1 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember2_geometryMember1 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember2_geometryMember2 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember2
     * @param TerrainsPostRequestBody_geoJsonMember2_geometryMember2|null $value Value to set for the terrainsPostRequestBody_geoJsonMember2_geometryMember2 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember2GeometryMember2(?TerrainsPostRequestBody_geoJsonMember2_geometryMember2 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember2_geometryMember2 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember2_geometryMember3 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember3
     * @param TerrainsPostRequestBody_geoJsonMember2_geometryMember3|null $value Value to set for the terrainsPostRequestBody_geoJsonMember2_geometryMember3 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember2GeometryMember3(?TerrainsPostRequestBody_geoJsonMember2_geometryMember3 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember2_geometryMember3 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember2_geometryMember4 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember4
     * @param TerrainsPostRequestBody_geoJsonMember2_geometryMember4|null $value Value to set for the terrainsPostRequestBody_geoJsonMember2_geometryMember4 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember2GeometryMember4(?TerrainsPostRequestBody_geoJsonMember2_geometryMember4 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember2_geometryMember4 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember2_geometryMember5 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember5
     * @param TerrainsPostRequestBody_geoJsonMember2_geometryMember5|null $value Value to set for the terrainsPostRequestBody_geoJsonMember2_geometryMember5 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember2GeometryMember5(?TerrainsPostRequestBody_geoJsonMember2_geometryMember5 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember2_geometryMember5 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember2_geometryMember6 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember6
     * @param TerrainsPostRequestBody_geoJsonMember2_geometryMember6|null $value Value to set for the terrainsPostRequestBody_geoJsonMember2_geometryMember6 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember2GeometryMember6(?TerrainsPostRequestBody_geoJsonMember2_geometryMember6 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember2_geometryMember6 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember2_geometryMember7 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2_geometryMember7
     * @param TerrainsPostRequestBody_geoJsonMember2_geometryMember7|null $value Value to set for the terrainsPostRequestBody_geoJsonMember2_geometryMember7 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember2GeometryMember7(?TerrainsPostRequestBody_geoJsonMember2_geometryMember7 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember2_geometryMember7 = $value;
    }

}
