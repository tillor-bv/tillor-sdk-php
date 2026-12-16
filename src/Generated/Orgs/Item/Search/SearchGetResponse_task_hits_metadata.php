<?php

namespace Tillor\Generated\Orgs\Item\Search;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes SearchGetResponse_task_hits_metadataMember1, SearchGetResponse_task_hits_metadataMember2
*/
class SearchGetResponse_task_hits_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var SearchGetResponse_task_hits_metadataMember1|null $searchGetResponse_task_hits_metadataMember1 Composed type representation for type SearchGetResponse_task_hits_metadataMember1
    */
    private ?SearchGetResponse_task_hits_metadataMember1 $searchGetResponse_task_hits_metadataMember1 = null;
    
    /**
     * @var SearchGetResponse_task_hits_metadataMember2|null $searchGetResponse_task_hits_metadataMember2 Composed type representation for type SearchGetResponse_task_hits_metadataMember2
    */
    private ?SearchGetResponse_task_hits_metadataMember2 $searchGetResponse_task_hits_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_task_hits_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_task_hits_metadata {
        $result = new SearchGetResponse_task_hits_metadata();
        $result->setSearchGetResponseTaskHitsMetadataMember1(new SearchGetResponse_task_hits_metadataMember1());
        $result->setSearchGetResponseTaskHitsMetadataMember2(new SearchGetResponse_task_hits_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSearchGetResponseTaskHitsMetadataMember1() !== null || $this->getSearchGetResponseTaskHitsMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSearchGetResponseTaskHitsMetadataMember1(), $this->getSearchGetResponseTaskHitsMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the searchGetResponse_task_hits_metadataMember1 property value. Composed type representation for type SearchGetResponse_task_hits_metadataMember1
     * @return SearchGetResponse_task_hits_metadataMember1|null
    */
    public function getSearchGetResponseTaskHitsMetadataMember1(): ?SearchGetResponse_task_hits_metadataMember1 {
        return $this->searchGetResponse_task_hits_metadataMember1;
    }

    /**
     * Gets the searchGetResponse_task_hits_metadataMember2 property value. Composed type representation for type SearchGetResponse_task_hits_metadataMember2
     * @return SearchGetResponse_task_hits_metadataMember2|null
    */
    public function getSearchGetResponseTaskHitsMetadataMember2(): ?SearchGetResponse_task_hits_metadataMember2 {
        return $this->searchGetResponse_task_hits_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getSearchGetResponseTaskHitsMetadataMember1(), $this->getSearchGetResponseTaskHitsMetadataMember2());
    }

    /**
     * Sets the searchGetResponse_task_hits_metadataMember1 property value. Composed type representation for type SearchGetResponse_task_hits_metadataMember1
     * @param SearchGetResponse_task_hits_metadataMember1|null $value Value to set for the searchGetResponse_task_hits_metadataMember1 property.
    */
    public function setSearchGetResponseTaskHitsMetadataMember1(?SearchGetResponse_task_hits_metadataMember1 $value): void {
        $this->searchGetResponse_task_hits_metadataMember1 = $value;
    }

    /**
     * Sets the searchGetResponse_task_hits_metadataMember2 property value. Composed type representation for type SearchGetResponse_task_hits_metadataMember2
     * @param SearchGetResponse_task_hits_metadataMember2|null $value Value to set for the searchGetResponse_task_hits_metadataMember2 property.
    */
    public function setSearchGetResponseTaskHitsMetadataMember2(?SearchGetResponse_task_hits_metadataMember2 $value): void {
        $this->searchGetResponse_task_hits_metadataMember2 = $value;
    }

}
