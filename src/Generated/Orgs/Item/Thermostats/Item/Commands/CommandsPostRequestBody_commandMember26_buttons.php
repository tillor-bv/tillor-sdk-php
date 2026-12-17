<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember26_buttons implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var bool|null $down The down property
    */
    private ?bool $down = null;
    
    /**
     * @var bool|null $fan The fan property
    */
    private ?bool $fan = null;
    
    /**
     * @var bool|null $mode The mode property
    */
    private ?bool $mode = null;
    
    /**
     * @var bool|null $power The power property
    */
    private ?bool $power = null;
    
    /**
     * @var bool|null $reset The reset property
    */
    private ?bool $reset = null;
    
    /**
     * @var bool|null $up The up property
    */
    private ?bool $up = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember26_buttons
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember26_buttons {
        return new CommandsPostRequestBody_commandMember26_buttons();
    }

    /**
     * Gets the down property value. The down property
     * @return bool|null
    */
    public function getDown(): ?bool {
        return $this->down;
    }

    /**
     * Gets the fan property value. The fan property
     * @return bool|null
    */
    public function getFan(): ?bool {
        return $this->fan;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'down' => fn(ParseNode $n) => $o->setDown($n->getBooleanValue()),
            'fan' => fn(ParseNode $n) => $o->setFan($n->getBooleanValue()),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getBooleanValue()),
            'power' => fn(ParseNode $n) => $o->setPower($n->getBooleanValue()),
            'reset' => fn(ParseNode $n) => $o->setReset($n->getBooleanValue()),
            'up' => fn(ParseNode $n) => $o->setUp($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the mode property value. The mode property
     * @return bool|null
    */
    public function getMode(): ?bool {
        return $this->mode;
    }

    /**
     * Gets the power property value. The power property
     * @return bool|null
    */
    public function getPower(): ?bool {
        return $this->power;
    }

    /**
     * Gets the reset property value. The reset property
     * @return bool|null
    */
    public function getReset(): ?bool {
        return $this->reset;
    }

    /**
     * Gets the up property value. The up property
     * @return bool|null
    */
    public function getUp(): ?bool {
        return $this->up;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('down', $this->getDown());
        $writer->writeBooleanValue('fan', $this->getFan());
        $writer->writeBooleanValue('mode', $this->getMode());
        $writer->writeBooleanValue('power', $this->getPower());
        $writer->writeBooleanValue('reset', $this->getReset());
        $writer->writeBooleanValue('up', $this->getUp());
    }

    /**
     * Sets the down property value. The down property
     * @param bool|null $value Value to set for the down property.
    */
    public function setDown(?bool $value): void {
        $this->down = $value;
    }

    /**
     * Sets the fan property value. The fan property
     * @param bool|null $value Value to set for the fan property.
    */
    public function setFan(?bool $value): void {
        $this->fan = $value;
    }

    /**
     * Sets the mode property value. The mode property
     * @param bool|null $value Value to set for the mode property.
    */
    public function setMode(?bool $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the power property value. The power property
     * @param bool|null $value Value to set for the power property.
    */
    public function setPower(?bool $value): void {
        $this->power = $value;
    }

    /**
     * Sets the reset property value. The reset property
     * @param bool|null $value Value to set for the reset property.
    */
    public function setReset(?bool $value): void {
        $this->reset = $value;
    }

    /**
     * Sets the up property value. The up property
     * @param bool|null $value Value to set for the up property.
    */
    public function setUp(?bool $value): void {
        $this->up = $value;
    }

}
