<?php

namespace Tillor\Generated\Orgs\Item\Terrains;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPostRequestBody_geoJsonMember1, TerrainsPostRequestBody_geoJsonMember2, TerrainsPostRequestBody_geoJsonMember3
*/
class TerrainsPostRequestBody_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPostRequestBody_geoJsonMember1|null $terrainsPostRequestBody_geoJsonMember1 Composed type representation for type TerrainsPostRequestBody_geoJsonMember1
    */
    private ?TerrainsPostRequestBody_geoJsonMember1 $terrainsPostRequestBody_geoJsonMember1 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember2|null $terrainsPostRequestBody_geoJsonMember2 Composed type representation for type TerrainsPostRequestBody_geoJsonMember2
    */
    private ?TerrainsPostRequestBody_geoJsonMember2 $terrainsPostRequestBody_geoJsonMember2 = null;
    
    /**
     * @var TerrainsPostRequestBody_geoJsonMember3|null $terrainsPostRequestBody_geoJsonMember3 Composed type representation for type TerrainsPostRequestBody_geoJsonMember3
    */
    private ?TerrainsPostRequestBody_geoJsonMember3 $terrainsPostRequestBody_geoJsonMember3 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPostRequestBody_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPostRequestBody_geoJson {
        $result = new TerrainsPostRequestBody_geoJson();
        $result->setTerrainsPostRequestBodyGeoJsonMember1(new TerrainsPostRequestBody_geoJsonMember1());
        $result->setTerrainsPostRequestBodyGeoJsonMember2(new TerrainsPostRequestBody_geoJsonMember2());
        $result->setTerrainsPostRequestBodyGeoJsonMember3(new TerrainsPostRequestBody_geoJsonMember3());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPostRequestBodyGeoJsonMember1() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember2() !== null || $this->getTerrainsPostRequestBodyGeoJsonMember3() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPostRequestBodyGeoJsonMember1(), $this->getTerrainsPostRequestBodyGeoJsonMember2(), $this->getTerrainsPostRequestBodyGeoJsonMember3());
        }
        return [];
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember1 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember1
     * @return TerrainsPostRequestBody_geoJsonMember1|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember1(): ?TerrainsPostRequestBody_geoJsonMember1 {
        return $this->terrainsPostRequestBody_geoJsonMember1;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember2 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2
     * @return TerrainsPostRequestBody_geoJsonMember2|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember2(): ?TerrainsPostRequestBody_geoJsonMember2 {
        return $this->terrainsPostRequestBody_geoJsonMember2;
    }

    /**
     * Gets the terrainsPostRequestBody_geoJsonMember3 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3
     * @return TerrainsPostRequestBody_geoJsonMember3|null
    */
    public function getTerrainsPostRequestBodyGeoJsonMember3(): ?TerrainsPostRequestBody_geoJsonMember3 {
        return $this->terrainsPostRequestBody_geoJsonMember3;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPostRequestBodyGeoJsonMember1(), $this->getTerrainsPostRequestBodyGeoJsonMember2(), $this->getTerrainsPostRequestBodyGeoJsonMember3());
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember1 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember1
     * @param TerrainsPostRequestBody_geoJsonMember1|null $value Value to set for the terrainsPostRequestBody_geoJsonMember1 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember1(?TerrainsPostRequestBody_geoJsonMember1 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember1 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember2 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember2
     * @param TerrainsPostRequestBody_geoJsonMember2|null $value Value to set for the terrainsPostRequestBody_geoJsonMember2 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember2(?TerrainsPostRequestBody_geoJsonMember2 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember2 = $value;
    }

    /**
     * Sets the terrainsPostRequestBody_geoJsonMember3 property value. Composed type representation for type TerrainsPostRequestBody_geoJsonMember3
     * @param TerrainsPostRequestBody_geoJsonMember3|null $value Value to set for the terrainsPostRequestBody_geoJsonMember3 property.
    */
    public function setTerrainsPostRequestBodyGeoJsonMember3(?TerrainsPostRequestBody_geoJsonMember3 $value): void {
        $this->terrainsPostRequestBody_geoJsonMember3 = $value;
    }

}
