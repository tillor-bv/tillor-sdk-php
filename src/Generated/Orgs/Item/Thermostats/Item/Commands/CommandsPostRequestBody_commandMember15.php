<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember15 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var float|null $auto The auto property
    */
    private ?float $auto = null;
    
    /**
     * @var float|null $target The target property
    */
    private ?float $target = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember15
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember15 {
        return new CommandsPostRequestBody_commandMember15();
    }

    /**
     * Gets the auto property value. The auto property
     * @return float|null
    */
    public function getAuto(): ?float {
        return $this->auto;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'auto' => fn(ParseNode $n) => $o->setAuto($n->getFloatValue()),
            'target' => fn(ParseNode $n) => $o->setTarget($n->getFloatValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the target property value. The target property
     * @return float|null
    */
    public function getTarget(): ?float {
        return $this->target;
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
        $writer->writeFloatValue('auto', $this->getAuto());
        $writer->writeFloatValue('target', $this->getTarget());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the auto property value. The auto property
     * @param float|null $value Value to set for the auto property.
    */
    public function setAuto(?float $value): void {
        $this->auto = $value;
    }

    /**
     * Sets the target property value. The target property
     * @param float|null $value Value to set for the target property.
    */
    public function setTarget(?float $value): void {
        $this->target = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
