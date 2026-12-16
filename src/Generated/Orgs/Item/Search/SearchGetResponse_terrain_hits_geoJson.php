<?php

namespace Tillor\Generated\Orgs\Item\Search;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes SearchGetResponse_terrain_hits_geoJsonMember1, SearchGetResponse_terrain_hits_geoJsonMember2, SearchGetResponse_terrain_hits_geoJsonMember3, SearchGetResponse_terrain_hits_geoJsonMember4
*/
class SearchGetResponse_terrain_hits_geoJson implements ComposedTypeWrapper, Parsable 
{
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
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSearchGetResponseTerrainHitsGeoJsonMember1() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember2() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember3() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSearchGetResponseTerrainHitsGeoJsonMember1(), $this->getSearchGetResponseTerrainHitsGeoJsonMember2(), $this->getSearchGetResponseTerrainHitsGeoJsonMember3(), $this->getSearchGetResponseTerrainHitsGeoJsonMember4());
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getSearchGetResponseTerrainHitsGeoJsonMember1(), $this->getSearchGetResponseTerrainHitsGeoJsonMember2(), $this->getSearchGetResponseTerrainHitsGeoJsonMember3(), $this->getSearchGetResponseTerrainHitsGeoJsonMember4());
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

}
