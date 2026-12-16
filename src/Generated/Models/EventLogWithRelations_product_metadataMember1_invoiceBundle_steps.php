<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1, EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2
*/
class EventLogWithRelations_product_metadataMember1_invoiceBundle_steps implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1|null $eventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1 Composed type representation for type EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1
    */
    private ?EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1 $eventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2|null $eventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2 Composed type representation for type EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2
    */
    private ?EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2 $eventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_product_metadataMember1_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_product_metadataMember1_invoiceBundle_steps {
        $result = new EventLogWithRelations_product_metadataMember1_invoiceBundle_steps();
        $result->setEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember1(new EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1());
        $result->setEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember2(new EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * Gets the EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1
     * @return EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1|null
    */
    public function getEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember1(): ?EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1 {
        return $this->eventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2
     * @return EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2|null
    */
    public function getEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember2(): ?EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2 {
        return $this->eventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember1() !== null || $this->getEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember1(), $this->getEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember1(), $this->getEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember2());
    }

    /**
     * Sets the EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1
     * @param EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1|null $value Value to set for the EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1 property.
    */
    public function setEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember1(?EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1 $value): void {
        $this->eventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2
     * @param EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2|null $value Value to set for the EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2 property.
    */
    public function setEventLogWithRelationsProductMetadataMember1InvoiceBundleStepsMember2(?EventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2 $value): void {
        $this->eventLogWithRelations_product_metadataMember1_invoiceBundle_stepsMember2 = $value;
    }

}
