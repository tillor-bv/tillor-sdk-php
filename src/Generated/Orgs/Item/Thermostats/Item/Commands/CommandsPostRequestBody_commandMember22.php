<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember22 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember22_plan|null $plan The plan property
    */
    private ?CommandsPostRequestBody_commandMember22_plan $plan = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember22
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember22 {
        return new CommandsPostRequestBody_commandMember22();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'plan' => fn(ParseNode $n) => $o->setPlan($n->getEnumValue(CommandsPostRequestBody_commandMember22_plan::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the plan property value. The plan property
     * @return CommandsPostRequestBody_commandMember22_plan|null
    */
    public function getPlan(): ?CommandsPostRequestBody_commandMember22_plan {
        return $this->plan;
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
        $writer->writeEnumValue('plan', $this->getPlan());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the plan property value. The plan property
     * @param CommandsPostRequestBody_commandMember22_plan|null $value Value to set for the plan property.
    */
    public function setPlan(?CommandsPostRequestBody_commandMember22_plan $value): void {
        $this->plan = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
