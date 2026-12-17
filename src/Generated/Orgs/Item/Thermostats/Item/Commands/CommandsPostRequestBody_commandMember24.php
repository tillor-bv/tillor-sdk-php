<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember24 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<CommandsPostRequestBody_commandMember24_entries>|null $entries The entries property
    */
    private ?array $entries = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember24_unit|null $unit The unit property
    */
    private ?CommandsPostRequestBody_commandMember24_unit $unit = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember24
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember24 {
        return new CommandsPostRequestBody_commandMember24();
    }

    /**
     * Gets the entries property value. The entries property
     * @return array<CommandsPostRequestBody_commandMember24_entries>|null
    */
    public function getEntries(): ?array {
        return $this->entries;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'entries' => fn(ParseNode $n) => $o->setEntries($n->getCollectionOfObjectValues([CommandsPostRequestBody_commandMember24_entries::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'unit' => fn(ParseNode $n) => $o->setUnit($n->getEnumValue(CommandsPostRequestBody_commandMember24_unit::class)),
        ];
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Gets the unit property value. The unit property
     * @return CommandsPostRequestBody_commandMember24_unit|null
    */
    public function getUnit(): ?CommandsPostRequestBody_commandMember24_unit {
        return $this->unit;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('entries', $this->getEntries());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeEnumValue('unit', $this->getUnit());
    }

    /**
     * Sets the entries property value. The entries property
     * @param array<CommandsPostRequestBody_commandMember24_entries>|null $value Value to set for the entries property.
    */
    public function setEntries(?array $value): void {
        $this->entries = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

    /**
     * Sets the unit property value. The unit property
     * @param CommandsPostRequestBody_commandMember24_unit|null $value Value to set for the unit property.
    */
    public function setUnit(?CommandsPostRequestBody_commandMember24_unit $value): void {
        $this->unit = $value;
    }

}
