<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EventLogWithRelations_automation_definitionMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<EventLogWithRelations_automation_definitionMember1_edges>|null $edges The edges property
    */
    private ?array $edges = null;
    
    /**
     * @var array<EventLogWithRelations_automation_definitionMember1_nodes>|null $nodes The nodes property
    */
    private ?array $nodes = null;
    
    /**
     * @var array<EventLogWithRelations_automation_definitionMember1_notes>|null $notes The notes property
    */
    private ?array $notes = null;
    
    /**
     * Instantiates a new EventLogWithRelations_automation_definitionMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_automation_definitionMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_automation_definitionMember1 {
        return new EventLogWithRelations_automation_definitionMember1();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the edges property value. The edges property
     * @return array<EventLogWithRelations_automation_definitionMember1_edges>|null
    */
    public function getEdges(): ?array {
        return $this->edges;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'edges' => fn(ParseNode $n) => $o->setEdges($n->getCollectionOfObjectValues([EventLogWithRelations_automation_definitionMember1_edges::class, 'createFromDiscriminatorValue'])),
            'nodes' => fn(ParseNode $n) => $o->setNodes($n->getCollectionOfObjectValues([EventLogWithRelations_automation_definitionMember1_nodes::class, 'createFromDiscriminatorValue'])),
            'notes' => fn(ParseNode $n) => $o->setNotes($n->getCollectionOfObjectValues([EventLogWithRelations_automation_definitionMember1_notes::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the nodes property value. The nodes property
     * @return array<EventLogWithRelations_automation_definitionMember1_nodes>|null
    */
    public function getNodes(): ?array {
        return $this->nodes;
    }

    /**
     * Gets the notes property value. The notes property
     * @return array<EventLogWithRelations_automation_definitionMember1_notes>|null
    */
    public function getNotes(): ?array {
        return $this->notes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('edges', $this->getEdges());
        $writer->writeCollectionOfObjectValues('nodes', $this->getNodes());
        $writer->writeCollectionOfObjectValues('notes', $this->getNotes());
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
     * Sets the edges property value. The edges property
     * @param array<EventLogWithRelations_automation_definitionMember1_edges>|null $value Value to set for the edges property.
    */
    public function setEdges(?array $value): void {
        $this->edges = $value;
    }

    /**
     * Sets the nodes property value. The nodes property
     * @param array<EventLogWithRelations_automation_definitionMember1_nodes>|null $value Value to set for the nodes property.
    */
    public function setNodes(?array $value): void {
        $this->nodes = $value;
    }

    /**
     * Sets the notes property value. The notes property
     * @param array<EventLogWithRelations_automation_definitionMember1_notes>|null $value Value to set for the notes property.
    */
    public function setNotes(?array $value): void {
        $this->notes = $value;
    }

}
