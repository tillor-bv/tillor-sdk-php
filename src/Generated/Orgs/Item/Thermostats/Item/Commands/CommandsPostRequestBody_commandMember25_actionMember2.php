<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember25_actionMember2 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember25_actionMember2_insertedPlan|null $insertedPlan The insertedPlan property
    */
    private ?CommandsPostRequestBody_commandMember25_actionMember2_insertedPlan $insertedPlan = null;
    
    /**
     * @var string|null $kind The kind property
    */
    private ?string $kind = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember25_actionMember2_removedPlan|null $removedPlan The removedPlan property
    */
    private ?CommandsPostRequestBody_commandMember25_actionMember2_removedPlan $removedPlan = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember25_actionMember2
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember25_actionMember2 {
        return new CommandsPostRequestBody_commandMember25_actionMember2();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'insertedPlan' => fn(ParseNode $n) => $o->setInsertedPlan($n->getEnumValue(CommandsPostRequestBody_commandMember25_actionMember2_insertedPlan::class)),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getStringValue()),
            'removedPlan' => fn(ParseNode $n) => $o->setRemovedPlan($n->getEnumValue(CommandsPostRequestBody_commandMember25_actionMember2_removedPlan::class)),
        ];
    }

    /**
     * Gets the insertedPlan property value. The insertedPlan property
     * @return CommandsPostRequestBody_commandMember25_actionMember2_insertedPlan|null
    */
    public function getInsertedPlan(): ?CommandsPostRequestBody_commandMember25_actionMember2_insertedPlan {
        return $this->insertedPlan;
    }

    /**
     * Gets the kind property value. The kind property
     * @return string|null
    */
    public function getKind(): ?string {
        return $this->kind;
    }

    /**
     * Gets the removedPlan property value. The removedPlan property
     * @return CommandsPostRequestBody_commandMember25_actionMember2_removedPlan|null
    */
    public function getRemovedPlan(): ?CommandsPostRequestBody_commandMember25_actionMember2_removedPlan {
        return $this->removedPlan;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('insertedPlan', $this->getInsertedPlan());
        $writer->writeStringValue('kind', $this->getKind());
        $writer->writeEnumValue('removedPlan', $this->getRemovedPlan());
    }

    /**
     * Sets the insertedPlan property value. The insertedPlan property
     * @param CommandsPostRequestBody_commandMember25_actionMember2_insertedPlan|null $value Value to set for the insertedPlan property.
    */
    public function setInsertedPlan(?CommandsPostRequestBody_commandMember25_actionMember2_insertedPlan $value): void {
        $this->insertedPlan = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param string|null $value Value to set for the kind property.
    */
    public function setKind(?string $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the removedPlan property value. The removedPlan property
     * @param CommandsPostRequestBody_commandMember25_actionMember2_removedPlan|null $value Value to set for the removedPlan property.
    */
    public function setRemovedPlan(?CommandsPostRequestBody_commandMember25_actionMember2_removedPlan $value): void {
        $this->removedPlan = $value;
    }

}
