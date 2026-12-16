<?php

namespace Tillor\Generated\Orgs\Item\TaskLabels;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TaskLabelsPostRequestBody_descriptionMember1
*/
class TaskLabelsPostRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TaskLabelsPostRequestBody_descriptionMember1|null $taskLabelsPostRequestBody_descriptionMember1 Composed type representation for type TaskLabelsPostRequestBody_descriptionMember1
    */
    private ?TaskLabelsPostRequestBody_descriptionMember1 $taskLabelsPostRequestBody_descriptionMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskLabelsPostRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskLabelsPostRequestBody_description {
        $result = new TaskLabelsPostRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTaskLabelsPostRequestBodyDescriptionMember1(new TaskLabelsPostRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskLabelsPostRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskLabelsPostRequestBodyDescriptionMember1());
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
     * Gets the taskLabelsPostRequestBody_descriptionMember1 property value. Composed type representation for type TaskLabelsPostRequestBody_descriptionMember1
     * @return TaskLabelsPostRequestBody_descriptionMember1|null
    */
    public function getTaskLabelsPostRequestBodyDescriptionMember1(): ?TaskLabelsPostRequestBody_descriptionMember1 {
        return $this->taskLabelsPostRequestBody_descriptionMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTaskLabelsPostRequestBodyDescriptionMember1());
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
     * Sets the taskLabelsPostRequestBody_descriptionMember1 property value. Composed type representation for type TaskLabelsPostRequestBody_descriptionMember1
     * @param TaskLabelsPostRequestBody_descriptionMember1|null $value Value to set for the taskLabelsPostRequestBody_descriptionMember1 property.
    */
    public function setTaskLabelsPostRequestBodyDescriptionMember1(?TaskLabelsPostRequestBody_descriptionMember1 $value): void {
        $this->taskLabelsPostRequestBody_descriptionMember1 = $value;
    }

}
