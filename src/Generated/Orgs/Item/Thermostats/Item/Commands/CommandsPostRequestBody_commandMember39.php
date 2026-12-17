<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember39 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember39_screenMode|null $screenMode The screenMode property
    */
    private ?CommandsPostRequestBody_commandMember39_screenMode $screenMode = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember39
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember39 {
        return new CommandsPostRequestBody_commandMember39();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'screenMode' => fn(ParseNode $n) => $o->setScreenMode($n->getEnumValue(CommandsPostRequestBody_commandMember39_screenMode::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the screenMode property value. The screenMode property
     * @return CommandsPostRequestBody_commandMember39_screenMode|null
    */
    public function getScreenMode(): ?CommandsPostRequestBody_commandMember39_screenMode {
        return $this->screenMode;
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
        $writer->writeEnumValue('screenMode', $this->getScreenMode());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the screenMode property value. The screenMode property
     * @param CommandsPostRequestBody_commandMember39_screenMode|null $value Value to set for the screenMode property.
    */
    public function setScreenMode(?CommandsPostRequestBody_commandMember39_screenMode $value): void {
        $this->screenMode = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
