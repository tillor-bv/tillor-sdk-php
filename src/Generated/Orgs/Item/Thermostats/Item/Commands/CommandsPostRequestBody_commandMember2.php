<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember2 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember2_report|null $report The report property
    */
    private ?CommandsPostRequestBody_commandMember2_report $report = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember2
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember2 {
        return new CommandsPostRequestBody_commandMember2();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'report' => fn(ParseNode $n) => $o->setReport($n->getEnumValue(CommandsPostRequestBody_commandMember2_report::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the report property value. The report property
     * @return CommandsPostRequestBody_commandMember2_report|null
    */
    public function getReport(): ?CommandsPostRequestBody_commandMember2_report {
        return $this->report;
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
        $writer->writeEnumValue('report', $this->getReport());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the report property value. The report property
     * @param CommandsPostRequestBody_commandMember2_report|null $value Value to set for the report property.
    */
    public function setReport(?CommandsPostRequestBody_commandMember2_report $value): void {
        $this->report = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
