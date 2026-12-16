<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember7_ruleMember1 implements Parsable 
{
    /**
     * @var CommandsPostRequestBody_commandMember7_ruleMember1_end|null $end The end property
    */
    private ?CommandsPostRequestBody_commandMember7_ruleMember1_end $end = null;
    
    /**
     * @var int|null $offsetMinutes The offsetMinutes property
    */
    private ?int $offsetMinutes = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember7_ruleMember1_start|null $start The start property
    */
    private ?CommandsPostRequestBody_commandMember7_ruleMember1_start $start = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember7_ruleMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember7_ruleMember1 {
        return new CommandsPostRequestBody_commandMember7_ruleMember1();
    }

    /**
     * Gets the end property value. The end property
     * @return CommandsPostRequestBody_commandMember7_ruleMember1_end|null
    */
    public function getEnd(): ?CommandsPostRequestBody_commandMember7_ruleMember1_end {
        return $this->end;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'end' => fn(ParseNode $n) => $o->setEnd($n->getObjectValue([CommandsPostRequestBody_commandMember7_ruleMember1_end::class, 'createFromDiscriminatorValue'])),
            'offsetMinutes' => fn(ParseNode $n) => $o->setOffsetMinutes($n->getIntegerValue()),
            'start' => fn(ParseNode $n) => $o->setStart($n->getObjectValue([CommandsPostRequestBody_commandMember7_ruleMember1_start::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the offsetMinutes property value. The offsetMinutes property
     * @return int|null
    */
    public function getOffsetMinutes(): ?int {
        return $this->offsetMinutes;
    }

    /**
     * Gets the start property value. The start property
     * @return CommandsPostRequestBody_commandMember7_ruleMember1_start|null
    */
    public function getStart(): ?CommandsPostRequestBody_commandMember7_ruleMember1_start {
        return $this->start;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('end', $this->getEnd());
        $writer->writeIntegerValue('offsetMinutes', $this->getOffsetMinutes());
        $writer->writeObjectValue('start', $this->getStart());
    }

    /**
     * Sets the end property value. The end property
     * @param CommandsPostRequestBody_commandMember7_ruleMember1_end|null $value Value to set for the end property.
    */
    public function setEnd(?CommandsPostRequestBody_commandMember7_ruleMember1_end $value): void {
        $this->end = $value;
    }

    /**
     * Sets the offsetMinutes property value. The offsetMinutes property
     * @param int|null $value Value to set for the offsetMinutes property.
    */
    public function setOffsetMinutes(?int $value): void {
        $this->offsetMinutes = $value;
    }

    /**
     * Sets the start property value. The start property
     * @param CommandsPostRequestBody_commandMember7_ruleMember1_start|null $value Value to set for the start property.
    */
    public function setStart(?CommandsPostRequestBody_commandMember7_ruleMember1_start $value): void {
        $this->start = $value;
    }

}
