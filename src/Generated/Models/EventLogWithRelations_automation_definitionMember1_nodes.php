<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EventLogWithRelations_automation_definitionMember1_nodes implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var EventLogWithRelations_automation_definitionMember1_nodes_config|null $config The config property
    */
    private ?EventLogWithRelations_automation_definitionMember1_nodes_config $config = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var EventLogWithRelations_automation_definitionMember1_nodes_position|null $position The position property
    */
    private ?EventLogWithRelations_automation_definitionMember1_nodes_position $position = null;
    
    /**
     * @var EventLogWithRelations_automation_definitionMember1_nodes_type|null $type The type property
    */
    private ?EventLogWithRelations_automation_definitionMember1_nodes_type $type = null;
    
    /**
     * Instantiates a new EventLogWithRelations_automation_definitionMember1_nodes and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_automation_definitionMember1_nodes
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_automation_definitionMember1_nodes {
        return new EventLogWithRelations_automation_definitionMember1_nodes();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the config property value. The config property
     * @return EventLogWithRelations_automation_definitionMember1_nodes_config|null
    */
    public function getConfig(): ?EventLogWithRelations_automation_definitionMember1_nodes_config {
        return $this->config;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'config' => fn(ParseNode $n) => $o->setConfig($n->getObjectValue([EventLogWithRelations_automation_definitionMember1_nodes_config::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'position' => fn(ParseNode $n) => $o->setPosition($n->getObjectValue([EventLogWithRelations_automation_definitionMember1_nodes_position::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(EventLogWithRelations_automation_definitionMember1_nodes_type::class)),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the position property value. The position property
     * @return EventLogWithRelations_automation_definitionMember1_nodes_position|null
    */
    public function getPosition(): ?EventLogWithRelations_automation_definitionMember1_nodes_position {
        return $this->position;
    }

    /**
     * Gets the type property value. The type property
     * @return EventLogWithRelations_automation_definitionMember1_nodes_type|null
    */
    public function getType(): ?EventLogWithRelations_automation_definitionMember1_nodes_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('config', $this->getConfig());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeObjectValue('position', $this->getPosition());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the config property value. The config property
     * @param EventLogWithRelations_automation_definitionMember1_nodes_config|null $value Value to set for the config property.
    */
    public function setConfig(?EventLogWithRelations_automation_definitionMember1_nodes_config $value): void {
        $this->config = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the position property value. The position property
     * @param EventLogWithRelations_automation_definitionMember1_nodes_position|null $value Value to set for the position property.
    */
    public function setPosition(?EventLogWithRelations_automation_definitionMember1_nodes_position $value): void {
        $this->position = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param EventLogWithRelations_automation_definitionMember1_nodes_type|null $value Value to set for the type property.
    */
    public function setType(?EventLogWithRelations_automation_definitionMember1_nodes_type $value): void {
        $this->type = $value;
    }

}
