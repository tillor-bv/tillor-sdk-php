<?php

namespace Tillor\Generated\Orgs\Item\Search;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7
*/
class SearchGetResponse_terrain_hits_geoJsonMember9_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_terrain_hits_geoJsonMember9_features_geometry {
        $result = new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometry();
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember1(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember2(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember3(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember4(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember5(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember6(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember1() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember2() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember3() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember4() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember5() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember6() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember1(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember2(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember3(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember4(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember5(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember6(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember1(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember2(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember3(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember4(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember5(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember6(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember1(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember2(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember3(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember4(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember5(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember6(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7());
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember1(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember1 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember2(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember2 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember3(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember3 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember4(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember4 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember5(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember5 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember6(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember6 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7 = $value;
    }

}
