<?php

namespace Tillor\Generated\Orgs\Item\Search;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5, SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6
*/
class SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6|null $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6 Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6
    */
    private ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6 $searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometries {
        $result = new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometries();
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5());
        $result->setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(new SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5() !== null || $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @return SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6|null
    */
    public function getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(): ?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6 {
        return $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @param SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6|null $value Value to set for the searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6 property.
    */
    public function setSearchGetResponseTerrainHitsGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(?SearchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6 $value): void {
        $this->searchGetResponse_terrain_hits_geoJsonMember9_features_geometryMember7_geometriesMember6 = $value;
    }

}
