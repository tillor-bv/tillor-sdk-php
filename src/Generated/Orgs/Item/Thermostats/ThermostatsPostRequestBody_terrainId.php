<?php

namespace Tillor\Generated\Orgs\Item\Thermostats;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, ThermostatsPostRequestBody_terrainIdMember1
*/
class ThermostatsPostRequestBody_terrainId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var ThermostatsPostRequestBody_terrainIdMember1|null $thermostatsPostRequestBody_terrainIdMember1 Composed type representation for type ThermostatsPostRequestBody_terrainIdMember1
    */
    private ?ThermostatsPostRequestBody_terrainIdMember1 $thermostatsPostRequestBody_terrainIdMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ThermostatsPostRequestBody_terrainId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ThermostatsPostRequestBody_terrainId {
        $result = new ThermostatsPostRequestBody_terrainId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setThermostatsPostRequestBodyTerrainIdMember1(new ThermostatsPostRequestBody_terrainIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getThermostatsPostRequestBodyTerrainIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getThermostatsPostRequestBodyTerrainIdMember1());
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
     * Gets the thermostatsPostRequestBody_terrainIdMember1 property value. Composed type representation for type ThermostatsPostRequestBody_terrainIdMember1
     * @return ThermostatsPostRequestBody_terrainIdMember1|null
    */
    public function getThermostatsPostRequestBodyTerrainIdMember1(): ?ThermostatsPostRequestBody_terrainIdMember1 {
        return $this->thermostatsPostRequestBody_terrainIdMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getThermostatsPostRequestBodyTerrainIdMember1());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the thermostatsPostRequestBody_terrainIdMember1 property value. Composed type representation for type ThermostatsPostRequestBody_terrainIdMember1
     * @param ThermostatsPostRequestBody_terrainIdMember1|null $value Value to set for the thermostatsPostRequestBody_terrainIdMember1 property.
    */
    public function setThermostatsPostRequestBodyTerrainIdMember1(?ThermostatsPostRequestBody_terrainIdMember1 $value): void {
        $this->thermostatsPostRequestBody_terrainIdMember1 = $value;
    }

}
