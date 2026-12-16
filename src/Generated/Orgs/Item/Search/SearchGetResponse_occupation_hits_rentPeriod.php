<?php

namespace Tillor\Generated\Orgs\Item\Search;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes SearchGetResponse_occupation_hits_rentPeriodMember1, SearchGetResponse_occupation_hits_rentPeriodMember2
*/
class SearchGetResponse_occupation_hits_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var SearchGetResponse_occupation_hits_rentPeriodMember1|null $searchGetResponse_occupation_hits_rentPeriodMember1 Composed type representation for type SearchGetResponse_occupation_hits_rentPeriodMember1
    */
    private ?SearchGetResponse_occupation_hits_rentPeriodMember1 $searchGetResponse_occupation_hits_rentPeriodMember1 = null;
    
    /**
     * @var SearchGetResponse_occupation_hits_rentPeriodMember2|null $searchGetResponse_occupation_hits_rentPeriodMember2 Composed type representation for type SearchGetResponse_occupation_hits_rentPeriodMember2
    */
    private ?SearchGetResponse_occupation_hits_rentPeriodMember2 $searchGetResponse_occupation_hits_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_occupation_hits_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_occupation_hits_rentPeriod {
        $result = new SearchGetResponse_occupation_hits_rentPeriod();
        $result->setSearchGetResponseOccupationHitsRentPeriodMember1(new SearchGetResponse_occupation_hits_rentPeriodMember1());
        $result->setSearchGetResponseOccupationHitsRentPeriodMember2(new SearchGetResponse_occupation_hits_rentPeriodMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSearchGetResponseOccupationHitsRentPeriodMember1() !== null || $this->getSearchGetResponseOccupationHitsRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSearchGetResponseOccupationHitsRentPeriodMember1(), $this->getSearchGetResponseOccupationHitsRentPeriodMember2());
        }
        return [];
    }

    /**
     * Gets the searchGetResponse_occupation_hits_rentPeriodMember1 property value. Composed type representation for type SearchGetResponse_occupation_hits_rentPeriodMember1
     * @return SearchGetResponse_occupation_hits_rentPeriodMember1|null
    */
    public function getSearchGetResponseOccupationHitsRentPeriodMember1(): ?SearchGetResponse_occupation_hits_rentPeriodMember1 {
        return $this->searchGetResponse_occupation_hits_rentPeriodMember1;
    }

    /**
     * Gets the searchGetResponse_occupation_hits_rentPeriodMember2 property value. Composed type representation for type SearchGetResponse_occupation_hits_rentPeriodMember2
     * @return SearchGetResponse_occupation_hits_rentPeriodMember2|null
    */
    public function getSearchGetResponseOccupationHitsRentPeriodMember2(): ?SearchGetResponse_occupation_hits_rentPeriodMember2 {
        return $this->searchGetResponse_occupation_hits_rentPeriodMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getSearchGetResponseOccupationHitsRentPeriodMember1(), $this->getSearchGetResponseOccupationHitsRentPeriodMember2());
    }

    /**
     * Sets the searchGetResponse_occupation_hits_rentPeriodMember1 property value. Composed type representation for type SearchGetResponse_occupation_hits_rentPeriodMember1
     * @param SearchGetResponse_occupation_hits_rentPeriodMember1|null $value Value to set for the searchGetResponse_occupation_hits_rentPeriodMember1 property.
    */
    public function setSearchGetResponseOccupationHitsRentPeriodMember1(?SearchGetResponse_occupation_hits_rentPeriodMember1 $value): void {
        $this->searchGetResponse_occupation_hits_rentPeriodMember1 = $value;
    }

    /**
     * Sets the searchGetResponse_occupation_hits_rentPeriodMember2 property value. Composed type representation for type SearchGetResponse_occupation_hits_rentPeriodMember2
     * @param SearchGetResponse_occupation_hits_rentPeriodMember2|null $value Value to set for the searchGetResponse_occupation_hits_rentPeriodMember2 property.
    */
    public function setSearchGetResponseOccupationHitsRentPeriodMember2(?SearchGetResponse_occupation_hits_rentPeriodMember2 $value): void {
        $this->searchGetResponse_occupation_hits_rentPeriodMember2 = $value;
    }

}
