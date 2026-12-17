<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember24_entries implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember24_entries_fanMode|null $fanMode The fanMode property
    */
    private ?CommandsPostRequestBody_commandMember24_entries_fanMode $fanMode = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember24_entries_mode|null $mode The mode property
    */
    private ?CommandsPostRequestBody_commandMember24_entries_mode $mode = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember24_entries_plan|null $plan The plan property
    */
    private ?CommandsPostRequestBody_commandMember24_entries_plan $plan = null;
    
    /**
     * @var int|null $targetTemperature The targetTemperature property
    */
    private ?int $targetTemperature = null;
    
    /**
     * @var float|null $tolerance The tolerance property
    */
    private ?float $tolerance = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember24_entries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember24_entries {
        return new CommandsPostRequestBody_commandMember24_entries();
    }

    /**
     * Gets the fanMode property value. The fanMode property
     * @return CommandsPostRequestBody_commandMember24_entries_fanMode|null
    */
    public function getFanMode(): ?CommandsPostRequestBody_commandMember24_entries_fanMode {
        return $this->fanMode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'fanMode' => fn(ParseNode $n) => $o->setFanMode($n->getEnumValue(CommandsPostRequestBody_commandMember24_entries_fanMode::class)),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(CommandsPostRequestBody_commandMember24_entries_mode::class)),
            'plan' => fn(ParseNode $n) => $o->setPlan($n->getEnumValue(CommandsPostRequestBody_commandMember24_entries_plan::class)),
            'targetTemperature' => fn(ParseNode $n) => $o->setTargetTemperature($n->getIntegerValue()),
            'tolerance' => fn(ParseNode $n) => $o->setTolerance($n->getFloatValue()),
        ];
    }

    /**
     * Gets the mode property value. The mode property
     * @return CommandsPostRequestBody_commandMember24_entries_mode|null
    */
    public function getMode(): ?CommandsPostRequestBody_commandMember24_entries_mode {
        return $this->mode;
    }

    /**
     * Gets the plan property value. The plan property
     * @return CommandsPostRequestBody_commandMember24_entries_plan|null
    */
    public function getPlan(): ?CommandsPostRequestBody_commandMember24_entries_plan {
        return $this->plan;
    }

    /**
     * Gets the targetTemperature property value. The targetTemperature property
     * @return int|null
    */
    public function getTargetTemperature(): ?int {
        return $this->targetTemperature;
    }

    /**
     * Gets the tolerance property value. The tolerance property
     * @return float|null
    */
    public function getTolerance(): ?float {
        return $this->tolerance;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('fanMode', $this->getFanMode());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeEnumValue('plan', $this->getPlan());
        $writer->writeIntegerValue('targetTemperature', $this->getTargetTemperature());
        $writer->writeFloatValue('tolerance', $this->getTolerance());
    }

    /**
     * Sets the fanMode property value. The fanMode property
     * @param CommandsPostRequestBody_commandMember24_entries_fanMode|null $value Value to set for the fanMode property.
    */
    public function setFanMode(?CommandsPostRequestBody_commandMember24_entries_fanMode $value): void {
        $this->fanMode = $value;
    }

    /**
     * Sets the mode property value. The mode property
     * @param CommandsPostRequestBody_commandMember24_entries_mode|null $value Value to set for the mode property.
    */
    public function setMode(?CommandsPostRequestBody_commandMember24_entries_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the plan property value. The plan property
     * @param CommandsPostRequestBody_commandMember24_entries_plan|null $value Value to set for the plan property.
    */
    public function setPlan(?CommandsPostRequestBody_commandMember24_entries_plan $value): void {
        $this->plan = $value;
    }

    /**
     * Sets the targetTemperature property value. The targetTemperature property
     * @param int|null $value Value to set for the targetTemperature property.
    */
    public function setTargetTemperature(?int $value): void {
        $this->targetTemperature = $value;
    }

    /**
     * Sets the tolerance property value. The tolerance property
     * @param float|null $value Value to set for the tolerance property.
    */
    public function setTolerance(?float $value): void {
        $this->tolerance = $value;
    }

}
