<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember30 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var bool|null $master The master property
    */
    private ?bool $master = null;
    
    /**
     * @var bool|null $slave The slave property
    */
    private ?bool $slave = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember30
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember30 {
        return new CommandsPostRequestBody_commandMember30();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'master' => fn(ParseNode $n) => $o->setMaster($n->getBooleanValue()),
            'slave' => fn(ParseNode $n) => $o->setSlave($n->getBooleanValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the master property value. The master property
     * @return bool|null
    */
    public function getMaster(): ?bool {
        return $this->master;
    }

    /**
     * Gets the slave property value. The slave property
     * @return bool|null
    */
    public function getSlave(): ?bool {
        return $this->slave;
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
        $writer->writeBooleanValue('master', $this->getMaster());
        $writer->writeBooleanValue('slave', $this->getSlave());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the master property value. The master property
     * @param bool|null $value Value to set for the master property.
    */
    public function setMaster(?bool $value): void {
        $this->master = $value;
    }

    /**
     * Sets the slave property value. The slave property
     * @param bool|null $value Value to set for the slave property.
    */
    public function setSlave(?bool $value): void {
        $this->slave = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
