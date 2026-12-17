<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember32_entries_actionMember2 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $kind The kind property
    */
    private ?string $kind = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember32_entries_actionMember2_plan|null $plan The plan property
    */
    private ?CommandsPostRequestBody_commandMember32_entries_actionMember2_plan $plan = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember32_entries_actionMember2
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember32_entries_actionMember2 {
        return new CommandsPostRequestBody_commandMember32_entries_actionMember2();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'kind' => fn(ParseNode $n) => $o->setKind($n->getStringValue()),
            'plan' => fn(ParseNode $n) => $o->setPlan($n->getEnumValue(CommandsPostRequestBody_commandMember32_entries_actionMember2_plan::class)),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return string|null
    */
    public function getKind(): ?string {
        return $this->kind;
    }

    /**
     * Gets the plan property value. The plan property
     * @return CommandsPostRequestBody_commandMember32_entries_actionMember2_plan|null
    */
    public function getPlan(): ?CommandsPostRequestBody_commandMember32_entries_actionMember2_plan {
        return $this->plan;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('kind', $this->getKind());
        $writer->writeEnumValue('plan', $this->getPlan());
    }

    /**
     * Sets the kind property value. The kind property
     * @param string|null $value Value to set for the kind property.
    */
    public function setKind(?string $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the plan property value. The plan property
     * @param CommandsPostRequestBody_commandMember32_entries_actionMember2_plan|null $value Value to set for the plan property.
    */
    public function setPlan(?CommandsPostRequestBody_commandMember32_entries_actionMember2_plan $value): void {
        $this->plan = $value;
    }

}
