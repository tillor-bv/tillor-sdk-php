<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember16 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var int|null $minutes The minutes property
    */
    private ?int $minutes = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember16_stage|null $stage The stage property
    */
    private ?CommandsPostRequestBody_commandMember16_stage $stage = null;
    
    /**
     * @var float|null $tolerance The tolerance property
    */
    private ?float $tolerance = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember16
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember16 {
        return new CommandsPostRequestBody_commandMember16();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'minutes' => fn(ParseNode $n) => $o->setMinutes($n->getIntegerValue()),
            'stage' => fn(ParseNode $n) => $o->setStage($n->getEnumValue(CommandsPostRequestBody_commandMember16_stage::class)),
            'tolerance' => fn(ParseNode $n) => $o->setTolerance($n->getFloatValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the minutes property value. The minutes property
     * @return int|null
    */
    public function getMinutes(): ?int {
        return $this->minutes;
    }

    /**
     * Gets the stage property value. The stage property
     * @return CommandsPostRequestBody_commandMember16_stage|null
    */
    public function getStage(): ?CommandsPostRequestBody_commandMember16_stage {
        return $this->stage;
    }

    /**
     * Gets the tolerance property value. The tolerance property
     * @return float|null
    */
    public function getTolerance(): ?float {
        return $this->tolerance;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('minutes', $this->getMinutes());
        $writer->writeEnumValue('stage', $this->getStage());
        $writer->writeFloatValue('tolerance', $this->getTolerance());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the minutes property value. The minutes property
     * @param int|null $value Value to set for the minutes property.
    */
    public function setMinutes(?int $value): void {
        $this->minutes = $value;
    }

    /**
     * Sets the stage property value. The stage property
     * @param CommandsPostRequestBody_commandMember16_stage|null $value Value to set for the stage property.
    */
    public function setStage(?CommandsPostRequestBody_commandMember16_stage $value): void {
        $this->stage = $value;
    }

    /**
     * Sets the tolerance property value. The tolerance property
     * @param float|null $value Value to set for the tolerance property.
    */
    public function setTolerance(?float $value): void {
        $this->tolerance = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
