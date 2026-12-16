<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EventLogWithRelations_product_metadataMember1, EventLogWithRelations_product_metadataMember2
*/
class EventLogWithRelations_product_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var EventLogWithRelations_product_metadataMember1|null $eventLogWithRelations_product_metadataMember1 Composed type representation for type EventLogWithRelations_product_metadataMember1
    */
    private ?EventLogWithRelations_product_metadataMember1 $eventLogWithRelations_product_metadataMember1 = null;
    
    /**
     * @var EventLogWithRelations_product_metadataMember2|null $eventLogWithRelations_product_metadataMember2 Composed type representation for type EventLogWithRelations_product_metadataMember2
    */
    private ?EventLogWithRelations_product_metadataMember2 $eventLogWithRelations_product_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_product_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_product_metadata {
        $result = new EventLogWithRelations_product_metadata();
        $result->setEventLogWithRelationsProductMetadataMember1(new EventLogWithRelations_product_metadataMember1());
        $result->setEventLogWithRelationsProductMetadataMember2(new EventLogWithRelations_product_metadataMember2());
        return $result;
    }

    /**
     * Gets the EventLogWithRelations_product_metadataMember1 property value. Composed type representation for type EventLogWithRelations_product_metadataMember1
     * @return EventLogWithRelations_product_metadataMember1|null
    */
    public function getEventLogWithRelationsProductMetadataMember1(): ?EventLogWithRelations_product_metadataMember1 {
        return $this->eventLogWithRelations_product_metadataMember1;
    }

    /**
     * Gets the EventLogWithRelations_product_metadataMember2 property value. Composed type representation for type EventLogWithRelations_product_metadataMember2
     * @return EventLogWithRelations_product_metadataMember2|null
    */
    public function getEventLogWithRelationsProductMetadataMember2(): ?EventLogWithRelations_product_metadataMember2 {
        return $this->eventLogWithRelations_product_metadataMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEventLogWithRelationsProductMetadataMember1() !== null || $this->getEventLogWithRelationsProductMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEventLogWithRelationsProductMetadataMember1(), $this->getEventLogWithRelationsProductMetadataMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getEventLogWithRelationsProductMetadataMember1(), $this->getEventLogWithRelationsProductMetadataMember2());
    }

    /**
     * Sets the EventLogWithRelations_product_metadataMember1 property value. Composed type representation for type EventLogWithRelations_product_metadataMember1
     * @param EventLogWithRelations_product_metadataMember1|null $value Value to set for the EventLogWithRelations_product_metadataMember1 property.
    */
    public function setEventLogWithRelationsProductMetadataMember1(?EventLogWithRelations_product_metadataMember1 $value): void {
        $this->eventLogWithRelations_product_metadataMember1 = $value;
    }

    /**
     * Sets the EventLogWithRelations_product_metadataMember2 property value. Composed type representation for type EventLogWithRelations_product_metadataMember2
     * @param EventLogWithRelations_product_metadataMember2|null $value Value to set for the EventLogWithRelations_product_metadataMember2 property.
    */
    public function setEventLogWithRelationsProductMetadataMember2(?EventLogWithRelations_product_metadataMember2 $value): void {
        $this->eventLogWithRelations_product_metadataMember2 = $value;
    }

}
