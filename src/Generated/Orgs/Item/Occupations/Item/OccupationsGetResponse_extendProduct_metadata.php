<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_extendProduct_metadataMember1, OccupationsGetResponse_extendProduct_metadataMember2
*/
class OccupationsGetResponse_extendProduct_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OccupationsGetResponse_extendProduct_metadataMember1|null $occupationsGetResponse_extendProduct_metadataMember1 Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember1
    */
    private ?OccupationsGetResponse_extendProduct_metadataMember1 $occupationsGetResponse_extendProduct_metadataMember1 = null;
    
    /**
     * @var OccupationsGetResponse_extendProduct_metadataMember2|null $occupationsGetResponse_extendProduct_metadataMember2 Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember2
    */
    private ?OccupationsGetResponse_extendProduct_metadataMember2 $occupationsGetResponse_extendProduct_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_extendProduct_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_extendProduct_metadata {
        $result = new OccupationsGetResponse_extendProduct_metadata();
        $result->setOccupationsGetResponseExtendProductMetadataMember1(new OccupationsGetResponse_extendProduct_metadataMember1());
        $result->setOccupationsGetResponseExtendProductMetadataMember2(new OccupationsGetResponse_extendProduct_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseExtendProductMetadataMember1() !== null || $this->getOccupationsGetResponseExtendProductMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseExtendProductMetadataMember1(), $this->getOccupationsGetResponseExtendProductMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the OccupationsGetResponse_extendProduct_metadataMember1 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember1
     * @return OccupationsGetResponse_extendProduct_metadataMember1|null
    */
    public function getOccupationsGetResponseExtendProductMetadataMember1(): ?OccupationsGetResponse_extendProduct_metadataMember1 {
        return $this->occupationsGetResponse_extendProduct_metadataMember1;
    }

    /**
     * Gets the OccupationsGetResponse_extendProduct_metadataMember2 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember2
     * @return OccupationsGetResponse_extendProduct_metadataMember2|null
    */
    public function getOccupationsGetResponseExtendProductMetadataMember2(): ?OccupationsGetResponse_extendProduct_metadataMember2 {
        return $this->occupationsGetResponse_extendProduct_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseExtendProductMetadataMember1(), $this->getOccupationsGetResponseExtendProductMetadataMember2());
    }

    /**
     * Sets the OccupationsGetResponse_extendProduct_metadataMember1 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember1
     * @param OccupationsGetResponse_extendProduct_metadataMember1|null $value Value to set for the OccupationsGetResponse_extendProduct_metadataMember1 property.
    */
    public function setOccupationsGetResponseExtendProductMetadataMember1(?OccupationsGetResponse_extendProduct_metadataMember1 $value): void {
        $this->occupationsGetResponse_extendProduct_metadataMember1 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_extendProduct_metadataMember2 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember2
     * @param OccupationsGetResponse_extendProduct_metadataMember2|null $value Value to set for the OccupationsGetResponse_extendProduct_metadataMember2 property.
    */
    public function setOccupationsGetResponseExtendProductMetadataMember2(?OccupationsGetResponse_extendProduct_metadataMember2 $value): void {
        $this->occupationsGetResponse_extendProduct_metadataMember2 = $value;
    }

}
