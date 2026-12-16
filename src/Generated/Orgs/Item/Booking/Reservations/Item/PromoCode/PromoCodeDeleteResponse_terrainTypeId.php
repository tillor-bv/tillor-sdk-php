<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodeDeleteResponse_terrainTypeIdMember1, string
*/
class PromoCodeDeleteResponse_terrainTypeId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodeDeleteResponse_terrainTypeIdMember1|null $promoCodeDeleteResponse_terrainTypeIdMember1 Composed type representation for type PromoCodeDeleteResponse_terrainTypeIdMember1
    */
    private ?PromoCodeDeleteResponse_terrainTypeIdMember1 $promoCodeDeleteResponse_terrainTypeIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_terrainTypeId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_terrainTypeId {
        $result = new PromoCodeDeleteResponse_terrainTypeId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodeDeleteResponseTerrainTypeIdMember1(new PromoCodeDeleteResponse_terrainTypeIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodeDeleteResponseTerrainTypeIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodeDeleteResponseTerrainTypeIdMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodeDeleteResponse_terrainTypeIdMember1 property value. Composed type representation for type PromoCodeDeleteResponse_terrainTypeIdMember1
     * @return PromoCodeDeleteResponse_terrainTypeIdMember1|null
    */
    public function getPromoCodeDeleteResponseTerrainTypeIdMember1(): ?PromoCodeDeleteResponse_terrainTypeIdMember1 {
        return $this->promoCodeDeleteResponse_terrainTypeIdMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodeDeleteResponseTerrainTypeIdMember1());
        }
    }

    /**
     * Sets the promoCodeDeleteResponse_terrainTypeIdMember1 property value. Composed type representation for type PromoCodeDeleteResponse_terrainTypeIdMember1
     * @param PromoCodeDeleteResponse_terrainTypeIdMember1|null $value Value to set for the promoCodeDeleteResponse_terrainTypeIdMember1 property.
    */
    public function setPromoCodeDeleteResponseTerrainTypeIdMember1(?PromoCodeDeleteResponse_terrainTypeIdMember1 $value): void {
        $this->promoCodeDeleteResponse_terrainTypeIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
