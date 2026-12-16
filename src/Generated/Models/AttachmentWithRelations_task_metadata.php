<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AttachmentWithRelations_task_metadataMember1, AttachmentWithRelations_task_metadataMember2
*/
class AttachmentWithRelations_task_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AttachmentWithRelations_task_metadataMember1|null $attachmentWithRelations_task_metadataMember1 Composed type representation for type AttachmentWithRelations_task_metadataMember1
    */
    private ?AttachmentWithRelations_task_metadataMember1 $attachmentWithRelations_task_metadataMember1 = null;
    
    /**
     * @var AttachmentWithRelations_task_metadataMember2|null $attachmentWithRelations_task_metadataMember2 Composed type representation for type AttachmentWithRelations_task_metadataMember2
    */
    private ?AttachmentWithRelations_task_metadataMember2 $attachmentWithRelations_task_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AttachmentWithRelations_task_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AttachmentWithRelations_task_metadata {
        $result = new AttachmentWithRelations_task_metadata();
        $result->setAttachmentWithRelationsTaskMetadataMember1(new AttachmentWithRelations_task_metadataMember1());
        $result->setAttachmentWithRelationsTaskMetadataMember2(new AttachmentWithRelations_task_metadataMember2());
        return $result;
    }

    /**
     * Gets the AttachmentWithRelations_task_metadataMember1 property value. Composed type representation for type AttachmentWithRelations_task_metadataMember1
     * @return AttachmentWithRelations_task_metadataMember1|null
    */
    public function getAttachmentWithRelationsTaskMetadataMember1(): ?AttachmentWithRelations_task_metadataMember1 {
        return $this->attachmentWithRelations_task_metadataMember1;
    }

    /**
     * Gets the AttachmentWithRelations_task_metadataMember2 property value. Composed type representation for type AttachmentWithRelations_task_metadataMember2
     * @return AttachmentWithRelations_task_metadataMember2|null
    */
    public function getAttachmentWithRelationsTaskMetadataMember2(): ?AttachmentWithRelations_task_metadataMember2 {
        return $this->attachmentWithRelations_task_metadataMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getAttachmentWithRelationsTaskMetadataMember1() !== null || $this->getAttachmentWithRelationsTaskMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAttachmentWithRelationsTaskMetadataMember1(), $this->getAttachmentWithRelationsTaskMetadataMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getAttachmentWithRelationsTaskMetadataMember1(), $this->getAttachmentWithRelationsTaskMetadataMember2());
    }

    /**
     * Sets the AttachmentWithRelations_task_metadataMember1 property value. Composed type representation for type AttachmentWithRelations_task_metadataMember1
     * @param AttachmentWithRelations_task_metadataMember1|null $value Value to set for the AttachmentWithRelations_task_metadataMember1 property.
    */
    public function setAttachmentWithRelationsTaskMetadataMember1(?AttachmentWithRelations_task_metadataMember1 $value): void {
        $this->attachmentWithRelations_task_metadataMember1 = $value;
    }

    /**
     * Sets the AttachmentWithRelations_task_metadataMember2 property value. Composed type representation for type AttachmentWithRelations_task_metadataMember2
     * @param AttachmentWithRelations_task_metadataMember2|null $value Value to set for the AttachmentWithRelations_task_metadataMember2 property.
    */
    public function setAttachmentWithRelationsTaskMetadataMember2(?AttachmentWithRelations_task_metadataMember2 $value): void {
        $this->attachmentWithRelations_task_metadataMember2 = $value;
    }

}
