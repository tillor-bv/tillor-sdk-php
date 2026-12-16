<?php

namespace Tillor\Generated\Account\Sessions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Sessions_metadataMember1, Sessions_metadataMember2
*/
class Sessions_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Sessions_metadataMember1|null $sessions_metadataMember1 Composed type representation for type Sessions_metadataMember1
    */
    private ?Sessions_metadataMember1 $sessions_metadataMember1 = null;
    
    /**
     * @var Sessions_metadataMember2|null $sessions_metadataMember2 Composed type representation for type Sessions_metadataMember2
    */
    private ?Sessions_metadataMember2 $sessions_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Sessions_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Sessions_metadata {
        $result = new Sessions_metadata();
        $result->setSessionsMetadataMember1(new Sessions_metadataMember1());
        $result->setSessionsMetadataMember2(new Sessions_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSessionsMetadataMember1() !== null || $this->getSessionsMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSessionsMetadataMember1(), $this->getSessionsMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the sessions_metadataMember1 property value. Composed type representation for type Sessions_metadataMember1
     * @return Sessions_metadataMember1|null
    */
    public function getSessionsMetadataMember1(): ?Sessions_metadataMember1 {
        return $this->sessions_metadataMember1;
    }

    /**
     * Gets the sessions_metadataMember2 property value. Composed type representation for type Sessions_metadataMember2
     * @return Sessions_metadataMember2|null
    */
    public function getSessionsMetadataMember2(): ?Sessions_metadataMember2 {
        return $this->sessions_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getSessionsMetadataMember1(), $this->getSessionsMetadataMember2());
    }

    /**
     * Sets the sessions_metadataMember1 property value. Composed type representation for type Sessions_metadataMember1
     * @param Sessions_metadataMember1|null $value Value to set for the sessions_metadataMember1 property.
    */
    public function setSessionsMetadataMember1(?Sessions_metadataMember1 $value): void {
        $this->sessions_metadataMember1 = $value;
    }

    /**
     * Sets the sessions_metadataMember2 property value. Composed type representation for type Sessions_metadataMember2
     * @param Sessions_metadataMember2|null $value Value to set for the sessions_metadataMember2 property.
    */
    public function setSessionsMetadataMember2(?Sessions_metadataMember2 $value): void {
        $this->sessions_metadataMember2 = $value;
    }

}
