<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember7_ruleMember1_start implements Parsable 
{
    /**
     * @var int|null $month The month property
    */
    private ?int $month = null;
    
    /**
     * @var int|null $time The time property
    */
    private ?int $time = null;
    
    /**
     * @var int|null $week The week property
    */
    private ?int $week = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember7_ruleMember1_start_weekday|null $weekday The weekday property
    */
    private ?CommandsPostRequestBody_commandMember7_ruleMember1_start_weekday $weekday = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember7_ruleMember1_start
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember7_ruleMember1_start {
        return new CommandsPostRequestBody_commandMember7_ruleMember1_start();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'month' => fn(ParseNode $n) => $o->setMonth($n->getIntegerValue()),
            'time' => fn(ParseNode $n) => $o->setTime($n->getIntegerValue()),
            'week' => fn(ParseNode $n) => $o->setWeek($n->getIntegerValue()),
            'weekday' => fn(ParseNode $n) => $o->setWeekday($n->getEnumValue(CommandsPostRequestBody_commandMember7_ruleMember1_start_weekday::class)),
        ];
    }

    /**
     * Gets the month property value. The month property
     * @return int|null
    */
    public function getMonth(): ?int {
        return $this->month;
    }

    /**
     * Gets the time property value. The time property
     * @return int|null
    */
    public function getTime(): ?int {
        return $this->time;
    }

    /**
     * Gets the week property value. The week property
     * @return int|null
    */
    public function getWeek(): ?int {
        return $this->week;
    }

    /**
     * Gets the weekday property value. The weekday property
     * @return CommandsPostRequestBody_commandMember7_ruleMember1_start_weekday|null
    */
    public function getWeekday(): ?CommandsPostRequestBody_commandMember7_ruleMember1_start_weekday {
        return $this->weekday;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('month', $this->getMonth());
        $writer->writeIntegerValue('time', $this->getTime());
        $writer->writeIntegerValue('week', $this->getWeek());
        $writer->writeEnumValue('weekday', $this->getWeekday());
    }

    /**
     * Sets the month property value. The month property
     * @param int|null $value Value to set for the month property.
    */
    public function setMonth(?int $value): void {
        $this->month = $value;
    }

    /**
     * Sets the time property value. The time property
     * @param int|null $value Value to set for the time property.
    */
    public function setTime(?int $value): void {
        $this->time = $value;
    }

    /**
     * Sets the week property value. The week property
     * @param int|null $value Value to set for the week property.
    */
    public function setWeek(?int $value): void {
        $this->week = $value;
    }

    /**
     * Sets the weekday property value. The weekday property
     * @param CommandsPostRequestBody_commandMember7_ruleMember1_start_weekday|null $value Value to set for the weekday property.
    */
    public function setWeekday(?CommandsPostRequestBody_commandMember7_ruleMember1_start_weekday $value): void {
        $this->weekday = $value;
    }

}
