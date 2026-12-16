<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodePostResponse_terrainTypeIdMember1, string
*/
class PromoCodePostResponse_terrainTypeId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodePostResponse_terrainTypeIdMember1|null $promoCodePostResponse_terrainTypeIdMember1 Composed type representation for type PromoCodePostResponse_terrainTypeIdMember1
    */
    private ?PromoCodePostResponse_terrainTypeIdMember1 $promoCodePostResponse_terrainTypeIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse_terrainTypeId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse_terrainTypeId {
        $result = new PromoCodePostResponse_terrainTypeId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodePostResponseTerrainTypeIdMember1(new PromoCodePostResponse_terrainTypeIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodePostResponseTerrainTypeIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodePostResponseTerrainTypeIdMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodePostResponse_terrainTypeIdMember1 property value. Composed type representation for type PromoCodePostResponse_terrainTypeIdMember1
     * @return PromoCodePostResponse_terrainTypeIdMember1|null
    */
    public function getPromoCodePostResponseTerrainTypeIdMember1(): ?PromoCodePostResponse_terrainTypeIdMember1 {
        return $this->promoCodePostResponse_terrainTypeIdMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodePostResponseTerrainTypeIdMember1());
        }
    }

    /**
     * Sets the promoCodePostResponse_terrainTypeIdMember1 property value. Composed type representation for type PromoCodePostResponse_terrainTypeIdMember1
     * @param PromoCodePostResponse_terrainTypeIdMember1|null $value Value to set for the promoCodePostResponse_terrainTypeIdMember1 property.
    */
    public function setPromoCodePostResponseTerrainTypeIdMember1(?PromoCodePostResponse_terrainTypeIdMember1 $value): void {
        $this->promoCodePostResponse_terrainTypeIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
