<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember31_entries implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $code The code property
    */
    private ?string $code = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember31_entries_plan|null $plan The plan property
    */
    private ?CommandsPostRequestBody_commandMember31_entries_plan $plan = null;
    
    /**
     * @var bool|null $timeEnabled The timeEnabled property
    */
    private ?bool $timeEnabled = null;
    
    /**
     * @var int|null $timeMinutes The timeMinutes property
    */
    private ?int $timeMinutes = null;
    
    /**
     * @var bool|null $uplinkEnabled The uplinkEnabled property
    */
    private ?bool $uplinkEnabled = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember31_entries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember31_entries {
        return new CommandsPostRequestBody_commandMember31_entries();
    }

    /**
     * Gets the code property value. The code property
     * @return string|null
    */
    public function getCode(): ?string {
        return $this->code;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'plan' => fn(ParseNode $n) => $o->setPlan($n->getEnumValue(CommandsPostRequestBody_commandMember31_entries_plan::class)),
            'timeEnabled' => fn(ParseNode $n) => $o->setTimeEnabled($n->getBooleanValue()),
            'timeMinutes' => fn(ParseNode $n) => $o->setTimeMinutes($n->getIntegerValue()),
            'uplinkEnabled' => fn(ParseNode $n) => $o->setUplinkEnabled($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the plan property value. The plan property
     * @return CommandsPostRequestBody_commandMember31_entries_plan|null
    */
    public function getPlan(): ?CommandsPostRequestBody_commandMember31_entries_plan {
        return $this->plan;
    }

    /**
     * Gets the timeEnabled property value. The timeEnabled property
     * @return bool|null
    */
    public function getTimeEnabled(): ?bool {
        return $this->timeEnabled;
    }

    /**
     * Gets the timeMinutes property value. The timeMinutes property
     * @return int|null
    */
    public function getTimeMinutes(): ?int {
        return $this->timeMinutes;
    }

    /**
     * Gets the uplinkEnabled property value. The uplinkEnabled property
     * @return bool|null
    */
    public function getUplinkEnabled(): ?bool {
        return $this->uplinkEnabled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('code', $this->getCode());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeEnumValue('plan', $this->getPlan());
        $writer->writeBooleanValue('timeEnabled', $this->getTimeEnabled());
        $writer->writeIntegerValue('timeMinutes', $this->getTimeMinutes());
        $writer->writeBooleanValue('uplinkEnabled', $this->getUplinkEnabled());
    }

    /**
     * Sets the code property value. The code property
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->code = $value;
    }

    /**
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the plan property value. The plan property
     * @param CommandsPostRequestBody_commandMember31_entries_plan|null $value Value to set for the plan property.
    */
    public function setPlan(?CommandsPostRequestBody_commandMember31_entries_plan $value): void {
        $this->plan = $value;
    }

    /**
     * Sets the timeEnabled property value. The timeEnabled property
     * @param bool|null $value Value to set for the timeEnabled property.
    */
    public function setTimeEnabled(?bool $value): void {
        $this->timeEnabled = $value;
    }

    /**
     * Sets the timeMinutes property value. The timeMinutes property
     * @param int|null $value Value to set for the timeMinutes property.
    */
    public function setTimeMinutes(?int $value): void {
        $this->timeMinutes = $value;
    }

    /**
     * Sets the uplinkEnabled property value. The uplinkEnabled property
     * @param bool|null $value Value to set for the uplinkEnabled property.
    */
    public function setUplinkEnabled(?bool $value): void {
        $this->uplinkEnabled = $value;
    }

}
