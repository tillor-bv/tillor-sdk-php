<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember29_groups implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var bool|null $group1 The group1 property
    */
    private ?bool $group1 = null;
    
    /**
     * @var bool|null $group2 The group2 property
    */
    private ?bool $group2 = null;
    
    /**
     * @var bool|null $group3 The group3 property
    */
    private ?bool $group3 = null;
    
    /**
     * @var bool|null $group4 The group4 property
    */
    private ?bool $group4 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember29_groups
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember29_groups {
        return new CommandsPostRequestBody_commandMember29_groups();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'group1' => fn(ParseNode $n) => $o->setGroup1($n->getBooleanValue()),
            'group2' => fn(ParseNode $n) => $o->setGroup2($n->getBooleanValue()),
            'group3' => fn(ParseNode $n) => $o->setGroup3($n->getBooleanValue()),
            'group4' => fn(ParseNode $n) => $o->setGroup4($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the group1 property value. The group1 property
     * @return bool|null
    */
    public function getGroup1(): ?bool {
        return $this->group1;
    }

    /**
     * Gets the group2 property value. The group2 property
     * @return bool|null
    */
    public function getGroup2(): ?bool {
        return $this->group2;
    }

    /**
     * Gets the group3 property value. The group3 property
     * @return bool|null
    */
    public function getGroup3(): ?bool {
        return $this->group3;
    }

    /**
     * Gets the group4 property value. The group4 property
     * @return bool|null
    */
    public function getGroup4(): ?bool {
        return $this->group4;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('group1', $this->getGroup1());
        $writer->writeBooleanValue('group2', $this->getGroup2());
        $writer->writeBooleanValue('group3', $this->getGroup3());
        $writer->writeBooleanValue('group4', $this->getGroup4());
    }

    /**
     * Sets the group1 property value. The group1 property
     * @param bool|null $value Value to set for the group1 property.
    */
    public function setGroup1(?bool $value): void {
        $this->group1 = $value;
    }

    /**
     * Sets the group2 property value. The group2 property
     * @param bool|null $value Value to set for the group2 property.
    */
    public function setGroup2(?bool $value): void {
        $this->group2 = $value;
    }

    /**
     * Sets the group3 property value. The group3 property
     * @param bool|null $value Value to set for the group3 property.
    */
    public function setGroup3(?bool $value): void {
        $this->group3 = $value;
    }

    /**
     * Sets the group4 property value. The group4 property
     * @param bool|null $value Value to set for the group4 property.
    */
    public function setGroup4(?bool $value): void {
        $this->group4 = $value;
    }

}
