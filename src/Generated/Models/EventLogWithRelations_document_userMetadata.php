<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EventLogWithRelations_document_userMetadataMember1, EventLogWithRelations_document_userMetadataMember2
*/
class EventLogWithRelations_document_userMetadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var EventLogWithRelations_document_userMetadataMember1|null $eventLogWithRelations_document_userMetadataMember1 Composed type representation for type EventLogWithRelations_document_userMetadataMember1
    */
    private ?EventLogWithRelations_document_userMetadataMember1 $eventLogWithRelations_document_userMetadataMember1 = null;
    
    /**
     * @var EventLogWithRelations_document_userMetadataMember2|null $eventLogWithRelations_document_userMetadataMember2 Composed type representation for type EventLogWithRelations_document_userMetadataMember2
    */
    private ?EventLogWithRelations_document_userMetadataMember2 $eventLogWithRelations_document_userMetadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_document_userMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_document_userMetadata {
        $result = new EventLogWithRelations_document_userMetadata();
        $result->setEventLogWithRelationsDocumentUserMetadataMember1(new EventLogWithRelations_document_userMetadataMember1());
        $result->setEventLogWithRelationsDocumentUserMetadataMember2(new EventLogWithRelations_document_userMetadataMember2());
        return $result;
    }

    /**
     * Gets the EventLogWithRelations_document_userMetadataMember1 property value. Composed type representation for type EventLogWithRelations_document_userMetadataMember1
     * @return EventLogWithRelations_document_userMetadataMember1|null
    */
    public function getEventLogWithRelationsDocumentUserMetadataMember1(): ?EventLogWithRelations_document_userMetadataMember1 {
        return $this->eventLogWithRelations_document_userMetadataMember1;
    }

    /**
     * Gets the EventLogWithRelations_document_userMetadataMember2 property value. Composed type representation for type EventLogWithRelations_document_userMetadataMember2
     * @return EventLogWithRelations_document_userMetadataMember2|null
    */
    public function getEventLogWithRelationsDocumentUserMetadataMember2(): ?EventLogWithRelations_document_userMetadataMember2 {
        return $this->eventLogWithRelations_document_userMetadataMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEventLogWithRelationsDocumentUserMetadataMember1() !== null || $this->getEventLogWithRelationsDocumentUserMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEventLogWithRelationsDocumentUserMetadataMember1(), $this->getEventLogWithRelationsDocumentUserMetadataMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getEventLogWithRelationsDocumentUserMetadataMember1(), $this->getEventLogWithRelationsDocumentUserMetadataMember2());
    }

    /**
     * Sets the EventLogWithRelations_document_userMetadataMember1 property value. Composed type representation for type EventLogWithRelations_document_userMetadataMember1
     * @param EventLogWithRelations_document_userMetadataMember1|null $value Value to set for the EventLogWithRelations_document_userMetadataMember1 property.
    */
    public function setEventLogWithRelationsDocumentUserMetadataMember1(?EventLogWithRelations_document_userMetadataMember1 $value): void {
        $this->eventLogWithRelations_document_userMetadataMember1 = $value;
    }

    /**
     * Sets the EventLogWithRelations_document_userMetadataMember2 property value. Composed type representation for type EventLogWithRelations_document_userMetadataMember2
     * @param EventLogWithRelations_document_userMetadataMember2|null $value Value to set for the EventLogWithRelations_document_userMetadataMember2 property.
    */
    public function setEventLogWithRelationsDocumentUserMetadataMember2(?EventLogWithRelations_document_userMetadataMember2 $value): void {
        $this->eventLogWithRelations_document_userMetadataMember2 = $value;
    }

}
