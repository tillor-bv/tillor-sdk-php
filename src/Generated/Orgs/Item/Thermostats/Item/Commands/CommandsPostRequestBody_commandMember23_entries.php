<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember23_entries implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<CommandsPostRequestBody_commandMember23_entries_days>|null $days The days property
    */
    private ?array $days = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember23_entries_plan|null $plan The plan property
    */
    private ?CommandsPostRequestBody_commandMember23_entries_plan $plan = null;
    
    /**
     * @var int|null $slot The slot property
    */
    private ?int $slot = null;
    
    /**
     * @var int|null $time The time property
    */
    private ?int $time = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember23_entries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember23_entries {
        return new CommandsPostRequestBody_commandMember23_entries();
    }

    /**
     * Gets the days property value. The days property
     * @return array<CommandsPostRequestBody_commandMember23_entries_days>|null
    */
    public function getDays(): ?array {
        return $this->days;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'days' => fn(ParseNode $n) => $o->setDays($n->getCollectionOfEnumValues(CommandsPostRequestBody_commandMember23_entries_days::class)),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'plan' => fn(ParseNode $n) => $o->setPlan($n->getEnumValue(CommandsPostRequestBody_commandMember23_entries_plan::class)),
            'slot' => fn(ParseNode $n) => $o->setSlot($n->getIntegerValue()),
            'time' => fn(ParseNode $n) => $o->setTime($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the plan property value. The plan property
     * @return CommandsPostRequestBody_commandMember23_entries_plan|null
    */
    public function getPlan(): ?CommandsPostRequestBody_commandMember23_entries_plan {
        return $this->plan;
    }

    /**
     * Gets the slot property value. The slot property
     * @return int|null
    */
    public function getSlot(): ?int {
        return $this->slot;
    }

    /**
     * Gets the time property value. The time property
     * @return int|null
    */
    public function getTime(): ?int {
        return $this->time;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('days', $this->getDays());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeEnumValue('plan', $this->getPlan());
        $writer->writeIntegerValue('slot', $this->getSlot());
        $writer->writeIntegerValue('time', $this->getTime());
    }

    /**
     * Sets the days property value. The days property
     * @param array<CommandsPostRequestBody_commandMember23_entries_days>|null $value Value to set for the days property.
    */
    public function setDays(?array $value): void {
        $this->days = $value;
    }

    /**
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the plan property value. The plan property
     * @param CommandsPostRequestBody_commandMember23_entries_plan|null $value Value to set for the plan property.
    */
    public function setPlan(?CommandsPostRequestBody_commandMember23_entries_plan $value): void {
        $this->plan = $value;
    }

    /**
     * Sets the slot property value. The slot property
     * @param int|null $value Value to set for the slot property.
    */
    public function setSlot(?int $value): void {
        $this->slot = $value;
    }

    /**
     * Sets the time property value. The time property
     * @param int|null $value Value to set for the time property.
    */
    public function setTime(?int $value): void {
        $this->time = $value;
    }

}
