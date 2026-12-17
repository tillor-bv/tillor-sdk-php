<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember12 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var int|null $max The max property
    */
    private ?int $max = null;
    
    /**
     * @var int|null $min The min property
    */
    private ?int $min = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember12
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember12 {
        return new CommandsPostRequestBody_commandMember12();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'max' => fn(ParseNode $n) => $o->setMax($n->getIntegerValue()),
            'min' => fn(ParseNode $n) => $o->setMin($n->getIntegerValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the max property value. The max property
     * @return int|null
    */
    public function getMax(): ?int {
        return $this->max;
    }

    /**
     * Gets the min property value. The min property
     * @return int|null
    */
    public function getMin(): ?int {
        return $this->min;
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
        $writer->writeIntegerValue('max', $this->getMax());
        $writer->writeIntegerValue('min', $this->getMin());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the max property value. The max property
     * @param int|null $value Value to set for the max property.
    */
    public function setMax(?int $value): void {
        $this->max = $value;
    }

    /**
     * Sets the min property value. The min property
     * @param int|null $value Value to set for the min property.
    */
    public function setMin(?int $value): void {
        $this->min = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
