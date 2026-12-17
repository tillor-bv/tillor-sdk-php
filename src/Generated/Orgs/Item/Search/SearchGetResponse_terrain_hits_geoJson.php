<?php

namespace Tillor\Generated\Orgs\Item\Search;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes SearchGetResponse_terrain_hits_geoJsonMember1, SearchGetResponse_terrain_hits_geoJsonMember2, SearchGetResponse_terrain_hits_geoJsonMember3, SearchGetResponse_terrain_hits_geoJsonMember4, SearchGetResponse_terrain_hits_geoJsonMember5, SearchGetResponse_terrain_hits_geoJsonMember6, SearchGetResponse_terrain_hits_geoJsonMember7, SearchGetResponse_terrain_hits_geoJsonMember8, SearchGetResponse_terrain_hits_geoJsonMember9
*/
class SearchGetResponse_terrain_hits_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember1|null $searchGetResponse_terrain_hits_geoJsonMember1 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember1
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember1 $searchGetResponse_terrain_hits_geoJsonMember1 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember2|null $searchGetResponse_terrain_hits_geoJsonMember2 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember2
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember2 $searchGetResponse_terrain_hits_geoJsonMember2 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember3|null $searchGetResponse_terrain_hits_geoJsonMember3 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember3
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember3 $searchGetResponse_terrain_hits_geoJsonMember3 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember4|null $searchGetResponse_terrain_hits_geoJsonMember4 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember4
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember4 $searchGetResponse_terrain_hits_geoJsonMember4 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember5|null $searchGetResponse_terrain_hits_geoJsonMember5 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember5
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember5 $searchGetResponse_terrain_hits_geoJsonMember5 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember6|null $searchGetResponse_terrain_hits_geoJsonMember6 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember6
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember6 $searchGetResponse_terrain_hits_geoJsonMember6 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember7|null $searchGetResponse_terrain_hits_geoJsonMember7 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember7
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember7 $searchGetResponse_terrain_hits_geoJsonMember7 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember8|null $searchGetResponse_terrain_hits_geoJsonMember8 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember8
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember8 $searchGetResponse_terrain_hits_geoJsonMember8 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9|null $searchGetResponse_terrain_hits_geoJsonMember9 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9 $searchGetResponse_terrain_hits_geoJsonMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_terrain_hits_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_terrain_hits_geoJson {
        $result = new SearchGetResponse_terrain_hits_geoJson();
        $result->setSearchGetResponseTerrainHitsGeoJsonMember1(new SearchGetResponse_terrain_hits_geoJsonMember1());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember2(new SearchGetResponse_terrain_hits_geoJsonMember2());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember3(new SearchGetResponse_terrain_hits_geoJsonMember3());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember4(new SearchGetResponse_terrain_hits_geoJsonMember4());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember5(new SearchGetResponse_terrain_hits_geoJsonMember5());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember6(new SearchGetResponse_terrain_hits_geoJsonMember6());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember7(new SearchGetResponse_terrain_hits_geoJsonMember7());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember8(new SearchGetResponse_terrain_hits_geoJsonMember8());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9(new SearchGetResponse_terrain_hits_geoJsonMember9());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSearchGetResponseTerrainHitsGeoJsonMember1() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember2() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember3() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember4() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember5() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember6() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember7() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember8() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSearchGetResponseTerrainHitsGeoJsonMember1(), $this->getSearchGetResponseTerrainHitsGeoJsonMember2(), $this->getSearchGetResponseTerrainHitsGeoJsonMember3(), $this->getSearchGetResponseTerrainHitsGeoJsonMember4(), $this->getSearchGetResponseTerrainHitsGeoJsonMember5(), $this->getSearchGetResponseTerrainHitsGeoJsonMember6(), $this->getSearchGetResponseTerrainHitsGeoJsonMember7(), $this->getSearchGetResponseTerrainHitsGeoJsonMember8(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9());
        }
        return [];
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember1 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember1
     * @return SearchGetResponse_terrain_hits_geoJsonMember1|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember1(): ?SearchGetResponse_terrain_hits_geoJsonMember1 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember1;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember2 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember2
     * @return SearchGetResponse_terrain_hits_geoJsonMember2|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember2(): ?SearchGetResponse_terrain_hits_geoJsonMember2 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember2;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember3 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember3
     * @return SearchGetResponse_terrain_hits_geoJsonMember3|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember3(): ?SearchGetResponse_terrain_hits_geoJsonMember3 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember3;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember4 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember4
     * @return SearchGetResponse_terrain_hits_geoJsonMember4|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember4(): ?SearchGetResponse_terrain_hits_geoJsonMember4 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember4;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember5 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember5
     * @return SearchGetResponse_terrain_hits_geoJsonMember5|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember5(): ?SearchGetResponse_terrain_hits_geoJsonMember5 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember5;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember6 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember6
     * @return SearchGetResponse_terrain_hits_geoJsonMember6|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember6(): ?SearchGetResponse_terrain_hits_geoJsonMember6 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember6;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember7 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember7
     * @return SearchGetResponse_terrain_hits_geoJsonMember7|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember7(): ?SearchGetResponse_terrain_hits_geoJsonMember7 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember7;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember8 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember8
     * @return SearchGetResponse_terrain_hits_geoJsonMember8|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember8(): ?SearchGetResponse_terrain_hits_geoJsonMember8 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember8;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9
     * @return SearchGetResponse_terrain_hits_geoJsonMember9|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9(): ?SearchGetResponse_terrain_hits_geoJsonMember9 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getSearchGetResponseTerrainHitsGeoJsonMember1(), $this->getSearchGetResponseTerrainHitsGeoJsonMember2(), $this->getSearchGetResponseTerrainHitsGeoJsonMember3(), $this->getSearchGetResponseTerrainHitsGeoJsonMember4(), $this->getSearchGetResponseTerrainHitsGeoJsonMember5(), $this->getSearchGetResponseTerrainHitsGeoJsonMember6(), $this->getSearchGetResponseTerrainHitsGeoJsonMember7(), $this->getSearchGetResponseTerrainHitsGeoJsonMember8(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9());
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember1 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember1
     * @param SearchGetResponse_terrain_hits_geoJsonMember1|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember1 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember1(?SearchGetResponse_terrain_hits_geoJsonMember1 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember1 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember2 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember2
     * @param SearchGetResponse_terrain_hits_geoJsonMember2|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember2 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember2(?SearchGetResponse_terrain_hits_geoJsonMember2 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember2 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember3 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember3
     * @param SearchGetResponse_terrain_hits_geoJsonMember3|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember3 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember3(?SearchGetResponse_terrain_hits_geoJsonMember3 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember3 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember4 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember4
     * @param SearchGetResponse_terrain_hits_geoJsonMember4|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember4 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember4(?SearchGetResponse_terrain_hits_geoJsonMember4 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember4 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember5 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember5
     * @param SearchGetResponse_terrain_hits_geoJsonMember5|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember5 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember5(?SearchGetResponse_terrain_hits_geoJsonMember5 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember5 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember6 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember6
     * @param SearchGetResponse_terrain_hits_geoJsonMember6|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember6 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember6(?SearchGetResponse_terrain_hits_geoJsonMember6 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember6 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember7 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember7
     * @param SearchGetResponse_terrain_hits_geoJsonMember7|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember7 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember7(?SearchGetResponse_terrain_hits_geoJsonMember7 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember7 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember8 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember8
     * @param SearchGetResponse_terrain_hits_geoJsonMember8|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember8 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember8(?SearchGetResponse_terrain_hits_geoJsonMember8 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember8 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9
     * @param SearchGetResponse_terrain_hits_geoJsonMember9|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9(?SearchGetResponse_terrain_hits_geoJsonMember9 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9 = $value;
    }

}
