<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommentWithRelations_task_metadataMember1, CommentWithRelations_task_metadataMember2
*/
class CommentWithRelations_task_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CommentWithRelations_task_metadataMember1|null $commentWithRelations_task_metadataMember1 Composed type representation for type CommentWithRelations_task_metadataMember1
    */
    private ?CommentWithRelations_task_metadataMember1 $commentWithRelations_task_metadataMember1 = null;
    
    /**
     * @var CommentWithRelations_task_metadataMember2|null $commentWithRelations_task_metadataMember2 Composed type representation for type CommentWithRelations_task_metadataMember2
    */
    private ?CommentWithRelations_task_metadataMember2 $commentWithRelations_task_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommentWithRelations_task_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommentWithRelations_task_metadata {
        $result = new CommentWithRelations_task_metadata();
        $result->setCommentWithRelationsTaskMetadataMember1(new CommentWithRelations_task_metadataMember1());
        $result->setCommentWithRelationsTaskMetadataMember2(new CommentWithRelations_task_metadataMember2());
        return $result;
    }

    /**
     * Gets the CommentWithRelations_task_metadataMember1 property value. Composed type representation for type CommentWithRelations_task_metadataMember1
     * @return CommentWithRelations_task_metadataMember1|null
    */
    public function getCommentWithRelationsTaskMetadataMember1(): ?CommentWithRelations_task_metadataMember1 {
        return $this->commentWithRelations_task_metadataMember1;
    }

    /**
     * Gets the CommentWithRelations_task_metadataMember2 property value. Composed type representation for type CommentWithRelations_task_metadataMember2
     * @return CommentWithRelations_task_metadataMember2|null
    */
    public function getCommentWithRelationsTaskMetadataMember2(): ?CommentWithRelations_task_metadataMember2 {
        return $this->commentWithRelations_task_metadataMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommentWithRelationsTaskMetadataMember1() !== null || $this->getCommentWithRelationsTaskMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommentWithRelationsTaskMetadataMember1(), $this->getCommentWithRelationsTaskMetadataMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCommentWithRelationsTaskMetadataMember1(), $this->getCommentWithRelationsTaskMetadataMember2());
    }

    /**
     * Sets the CommentWithRelations_task_metadataMember1 property value. Composed type representation for type CommentWithRelations_task_metadataMember1
     * @param CommentWithRelations_task_metadataMember1|null $value Value to set for the CommentWithRelations_task_metadataMember1 property.
    */
    public function setCommentWithRelationsTaskMetadataMember1(?CommentWithRelations_task_metadataMember1 $value): void {
        $this->commentWithRelations_task_metadataMember1 = $value;
    }

    /**
     * Sets the CommentWithRelations_task_metadataMember2 property value. Composed type representation for type CommentWithRelations_task_metadataMember2
     * @param CommentWithRelations_task_metadataMember2|null $value Value to set for the CommentWithRelations_task_metadataMember2 property.
    */
    public function setCommentWithRelationsTaskMetadataMember2(?CommentWithRelations_task_metadataMember2 $value): void {
        $this->commentWithRelations_task_metadataMember2 = $value;
    }

}
