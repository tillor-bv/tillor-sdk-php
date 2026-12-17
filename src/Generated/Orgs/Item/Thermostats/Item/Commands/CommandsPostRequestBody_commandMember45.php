<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember45 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var int|null $endTime The endTime property
    */
    private ?int $endTime = null;
    
    /**
     * @var int|null $startTime The startTime property
    */
    private ?int $startTime = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember45
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember45 {
        return new CommandsPostRequestBody_commandMember45();
    }

    /**
     * Gets the endTime property value. The endTime property
     * @return int|null
    */
    public function getEndTime(): ?int {
        return $this->endTime;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'endTime' => fn(ParseNode $n) => $o->setEndTime($n->getIntegerValue()),
            'startTime' => fn(ParseNode $n) => $o->setStartTime($n->getIntegerValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the startTime property value. The startTime property
     * @return int|null
    */
    public function getStartTime(): ?int {
        return $this->startTime;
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
        $writer->writeIntegerValue('endTime', $this->getEndTime());
        $writer->writeIntegerValue('startTime', $this->getStartTime());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the endTime property value. The endTime property
     * @param int|null $value Value to set for the endTime property.
    */
    public function setEndTime(?int $value): void {
        $this->endTime = $value;
    }

    /**
     * Sets the startTime property value. The startTime property
     * @param int|null $value Value to set for the startTime property.
    */
    public function setStartTime(?int $value): void {
        $this->startTime = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
