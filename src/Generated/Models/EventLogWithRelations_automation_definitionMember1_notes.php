<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EventLogWithRelations_automation_definitionMember1_notes implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $height The height property
    */
    private ?float $height = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var EventLogWithRelations_automation_definitionMember1_notes_kind|null $kind The kind property
    */
    private ?EventLogWithRelations_automation_definitionMember1_notes_kind $kind = null;
    
    /**
     * @var EventLogWithRelations_automation_definitionMember1_notes_position|null $position The position property
    */
    private ?EventLogWithRelations_automation_definitionMember1_notes_position $position = null;
    
    /**
     * @var string|null $text The text property
    */
    private ?string $text = null;
    
    /**
     * @var float|null $width The width property
    */
    private ?float $width = null;
    
    /**
     * Instantiates a new EventLogWithRelations_automation_definitionMember1_notes and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setKind(new EventLogWithRelations_automation_definitionMember1_notes_kind('note'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_automation_definitionMember1_notes
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_automation_definitionMember1_notes {
        return new EventLogWithRelations_automation_definitionMember1_notes();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'height' => fn(ParseNode $n) => $o->setHeight($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(EventLogWithRelations_automation_definitionMember1_notes_kind::class)),
            'position' => fn(ParseNode $n) => $o->setPosition($n->getObjectValue([EventLogWithRelations_automation_definitionMember1_notes_position::class, 'createFromDiscriminatorValue'])),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'width' => fn(ParseNode $n) => $o->setWidth($n->getFloatValue()),
        ];
    }

    /**
     * Gets the height property value. The height property
     * @return float|null
    */
    public function getHeight(): ?float {
        return $this->height;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. The kind property
     * @return EventLogWithRelations_automation_definitionMember1_notes_kind|null
    */
    public function getKind(): ?EventLogWithRelations_automation_definitionMember1_notes_kind {
        return $this->kind;
    }

    /**
     * Gets the position property value. The position property
     * @return EventLogWithRelations_automation_definitionMember1_notes_position|null
    */
    public function getPosition(): ?EventLogWithRelations_automation_definitionMember1_notes_position {
        return $this->position;
    }

    /**
     * Gets the text property value. The text property
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Gets the width property value. The width property
     * @return float|null
    */
    public function getWidth(): ?float {
        return $this->width;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('height', $this->getHeight());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeObjectValue('position', $this->getPosition());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeFloatValue('width', $this->getWidth());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the height property value. The height property
     * @param float|null $value Value to set for the height property.
    */
    public function setHeight(?float $value): void {
        $this->height = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param EventLogWithRelations_automation_definitionMember1_notes_kind|null $value Value to set for the kind property.
    */
    public function setKind(?EventLogWithRelations_automation_definitionMember1_notes_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the position property value. The position property
     * @param EventLogWithRelations_automation_definitionMember1_notes_position|null $value Value to set for the position property.
    */
    public function setPosition(?EventLogWithRelations_automation_definitionMember1_notes_position $value): void {
        $this->position = $value;
    }

    /**
     * Sets the text property value. The text property
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

    /**
     * Sets the width property value. The width property
     * @param float|null $value Value to set for the width property.
    */
    public function setWidth(?float $value): void {
        $this->width = $value;
    }

}
