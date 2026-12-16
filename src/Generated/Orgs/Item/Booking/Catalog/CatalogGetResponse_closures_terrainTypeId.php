<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CatalogGetResponse_closures_terrainTypeIdMember1, string
*/
class CatalogGetResponse_closures_terrainTypeId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CatalogGetResponse_closures_terrainTypeIdMember1|null $catalogGetResponse_closures_terrainTypeIdMember1 Composed type representation for type CatalogGetResponse_closures_terrainTypeIdMember1
    */
    private ?CatalogGetResponse_closures_terrainTypeIdMember1 $catalogGetResponse_closures_terrainTypeIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_closures_terrainTypeId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_closures_terrainTypeId {
        $result = new CatalogGetResponse_closures_terrainTypeId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCatalogGetResponseClosuresTerrainTypeIdMember1(new CatalogGetResponse_closures_terrainTypeIdMember1());
        }
        return $result;
    }

    /**
     * Gets the catalogGetResponse_closures_terrainTypeIdMember1 property value. Composed type representation for type CatalogGetResponse_closures_terrainTypeIdMember1
     * @return CatalogGetResponse_closures_terrainTypeIdMember1|null
    */
    public function getCatalogGetResponseClosuresTerrainTypeIdMember1(): ?CatalogGetResponse_closures_terrainTypeIdMember1 {
        return $this->catalogGetResponse_closures_terrainTypeIdMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCatalogGetResponseClosuresTerrainTypeIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCatalogGetResponseClosuresTerrainTypeIdMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getCatalogGetResponseClosuresTerrainTypeIdMember1());
        }
    }

    /**
     * Sets the catalogGetResponse_closures_terrainTypeIdMember1 property value. Composed type representation for type CatalogGetResponse_closures_terrainTypeIdMember1
     * @param CatalogGetResponse_closures_terrainTypeIdMember1|null $value Value to set for the catalogGetResponse_closures_terrainTypeIdMember1 property.
    */
    public function setCatalogGetResponseClosuresTerrainTypeIdMember1(?CatalogGetResponse_closures_terrainTypeIdMember1 $value): void {
        $this->catalogGetResponse_closures_terrainTypeIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
