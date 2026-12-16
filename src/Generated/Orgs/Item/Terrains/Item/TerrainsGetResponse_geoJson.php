<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsGetResponse_geoJsonMember1, TerrainsGetResponse_geoJsonMember2, TerrainsGetResponse_geoJsonMember3, TerrainsGetResponse_geoJsonMember4
*/
class TerrainsGetResponse_geoJson implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var TerrainsGetResponse_geoJsonMember1|null $terrainsGetResponse_geoJsonMember1 Composed type representation for type TerrainsGetResponse_geoJsonMember1
    */
    private ?TerrainsGetResponse_geoJsonMember1 $terrainsGetResponse_geoJsonMember1 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember2|null $terrainsGetResponse_geoJsonMember2 Composed type representation for type TerrainsGetResponse_geoJsonMember2
    */
    private ?TerrainsGetResponse_geoJsonMember2 $terrainsGetResponse_geoJsonMember2 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember3|null $terrainsGetResponse_geoJsonMember3 Composed type representation for type TerrainsGetResponse_geoJsonMember3
    */
    private ?TerrainsGetResponse_geoJsonMember3 $terrainsGetResponse_geoJsonMember3 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember4|null $terrainsGetResponse_geoJsonMember4 Composed type representation for type TerrainsGetResponse_geoJsonMember4
    */
    private ?TerrainsGetResponse_geoJsonMember4 $terrainsGetResponse_geoJsonMember4 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsGetResponse_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsGetResponse_geoJson {
        $result = new TerrainsGetResponse_geoJson();
        $result->setTerrainsGetResponseGeoJsonMember1(new TerrainsGetResponse_geoJsonMember1());
        $result->setTerrainsGetResponseGeoJsonMember2(new TerrainsGetResponse_geoJsonMember2());
        $result->setTerrainsGetResponseGeoJsonMember3(new TerrainsGetResponse_geoJsonMember3());
        $result->setTerrainsGetResponseGeoJsonMember4(new TerrainsGetResponse_geoJsonMember4());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsGetResponseGeoJsonMember1() !== null || $this->getTerrainsGetResponseGeoJsonMember2() !== null || $this->getTerrainsGetResponseGeoJsonMember3() !== null || $this->getTerrainsGetResponseGeoJsonMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsGetResponseGeoJsonMember1(), $this->getTerrainsGetResponseGeoJsonMember2(), $this->getTerrainsGetResponseGeoJsonMember3(), $this->getTerrainsGetResponseGeoJsonMember4());
        }
        return [];
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember1 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1
     * @return TerrainsGetResponse_geoJsonMember1|null
    */
    public function getTerrainsGetResponseGeoJsonMember1(): ?TerrainsGetResponse_geoJsonMember1 {
        return $this->terrainsGetResponse_geoJsonMember1;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember2 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember2
     * @return TerrainsGetResponse_geoJsonMember2|null
    */
    public function getTerrainsGetResponseGeoJsonMember2(): ?TerrainsGetResponse_geoJsonMember2 {
        return $this->terrainsGetResponse_geoJsonMember2;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember3 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember3
     * @return TerrainsGetResponse_geoJsonMember3|null
    */
    public function getTerrainsGetResponseGeoJsonMember3(): ?TerrainsGetResponse_geoJsonMember3 {
        return $this->terrainsGetResponse_geoJsonMember3;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember4 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember4
     * @return TerrainsGetResponse_geoJsonMember4|null
    */
    public function getTerrainsGetResponseGeoJsonMember4(): ?TerrainsGetResponse_geoJsonMember4 {
        return $this->terrainsGetResponse_geoJsonMember4;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsGetResponseGeoJsonMember1(), $this->getTerrainsGetResponseGeoJsonMember2(), $this->getTerrainsGetResponseGeoJsonMember3(), $this->getTerrainsGetResponseGeoJsonMember4());
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember1 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1
     * @param TerrainsGetResponse_geoJsonMember1|null $value Value to set for the TerrainsGetResponse_geoJsonMember1 property.
    */
    public function setTerrainsGetResponseGeoJsonMember1(?TerrainsGetResponse_geoJsonMember1 $value): void {
        $this->terrainsGetResponse_geoJsonMember1 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember2 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember2
     * @param TerrainsGetResponse_geoJsonMember2|null $value Value to set for the TerrainsGetResponse_geoJsonMember2 property.
    */
    public function setTerrainsGetResponseGeoJsonMember2(?TerrainsGetResponse_geoJsonMember2 $value): void {
        $this->terrainsGetResponse_geoJsonMember2 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember3 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember3
     * @param TerrainsGetResponse_geoJsonMember3|null $value Value to set for the TerrainsGetResponse_geoJsonMember3 property.
    */
    public function setTerrainsGetResponseGeoJsonMember3(?TerrainsGetResponse_geoJsonMember3 $value): void {
        $this->terrainsGetResponse_geoJsonMember3 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember4 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember4
     * @param TerrainsGetResponse_geoJsonMember4|null $value Value to set for the TerrainsGetResponse_geoJsonMember4 property.
    */
    public function setTerrainsGetResponseGeoJsonMember4(?TerrainsGetResponse_geoJsonMember4 $value): void {
        $this->terrainsGetResponse_geoJsonMember4 = $value;
    }

}
