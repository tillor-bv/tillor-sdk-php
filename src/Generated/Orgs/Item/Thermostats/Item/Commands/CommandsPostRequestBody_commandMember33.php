<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember33 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember33_alarmType|null $alarmType The alarmType property
    */
    private ?CommandsPostRequestBody_commandMember33_alarmType $alarmType = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember33_condition|null $condition The condition property
    */
    private ?CommandsPostRequestBody_commandMember33_condition $condition = null;
    
    /**
     * @var int|null $continueMinutes The continueMinutes property
    */
    private ?int $continueMinutes = null;
    
    /**
     * @var int|null $lockMinutes The lockMinutes property
    */
    private ?int $lockMinutes = null;
    
    /**
     * @var float|null $maxTemperature The maxTemperature property
    */
    private ?float $maxTemperature = null;
    
    /**
     * @var float|null $minTemperature The minTemperature property
    */
    private ?float $minTemperature = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember33
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember33 {
        return new CommandsPostRequestBody_commandMember33();
    }

    /**
     * Gets the alarmType property value. The alarmType property
     * @return CommandsPostRequestBody_commandMember33_alarmType|null
    */
    public function getAlarmType(): ?CommandsPostRequestBody_commandMember33_alarmType {
        return $this->alarmType;
    }

    /**
     * Gets the condition property value. The condition property
     * @return CommandsPostRequestBody_commandMember33_condition|null
    */
    public function getCondition(): ?CommandsPostRequestBody_commandMember33_condition {
        return $this->condition;
    }

    /**
     * Gets the continueMinutes property value. The continueMinutes property
     * @return int|null
    */
    public function getContinueMinutes(): ?int {
        return $this->continueMinutes;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'alarmType' => fn(ParseNode $n) => $o->setAlarmType($n->getEnumValue(CommandsPostRequestBody_commandMember33_alarmType::class)),
            'condition' => fn(ParseNode $n) => $o->setCondition($n->getEnumValue(CommandsPostRequestBody_commandMember33_condition::class)),
            'continueMinutes' => fn(ParseNode $n) => $o->setContinueMinutes($n->getIntegerValue()),
            'lockMinutes' => fn(ParseNode $n) => $o->setLockMinutes($n->getIntegerValue()),
            'maxTemperature' => fn(ParseNode $n) => $o->setMaxTemperature($n->getFloatValue()),
            'minTemperature' => fn(ParseNode $n) => $o->setMinTemperature($n->getFloatValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the lockMinutes property value. The lockMinutes property
     * @return int|null
    */
    public function getLockMinutes(): ?int {
        return $this->lockMinutes;
    }

    /**
     * Gets the maxTemperature property value. The maxTemperature property
     * @return float|null
    */
    public function getMaxTemperature(): ?float {
        return $this->maxTemperature;
    }

    /**
     * Gets the minTemperature property value. The minTemperature property
     * @return float|null
    */
    public function getMinTemperature(): ?float {
        return $this->minTemperature;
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
        $writer->writeEnumValue('alarmType', $this->getAlarmType());
        $writer->writeEnumValue('condition', $this->getCondition());
        $writer->writeIntegerValue('continueMinutes', $this->getContinueMinutes());
        $writer->writeIntegerValue('lockMinutes', $this->getLockMinutes());
        $writer->writeFloatValue('maxTemperature', $this->getMaxTemperature());
        $writer->writeFloatValue('minTemperature', $this->getMinTemperature());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the alarmType property value. The alarmType property
     * @param CommandsPostRequestBody_commandMember33_alarmType|null $value Value to set for the alarmType property.
    */
    public function setAlarmType(?CommandsPostRequestBody_commandMember33_alarmType $value): void {
        $this->alarmType = $value;
    }

    /**
     * Sets the condition property value. The condition property
     * @param CommandsPostRequestBody_commandMember33_condition|null $value Value to set for the condition property.
    */
    public function setCondition(?CommandsPostRequestBody_commandMember33_condition $value): void {
        $this->condition = $value;
    }

    /**
     * Sets the continueMinutes property value. The continueMinutes property
     * @param int|null $value Value to set for the continueMinutes property.
    */
    public function setContinueMinutes(?int $value): void {
        $this->continueMinutes = $value;
    }

    /**
     * Sets the lockMinutes property value. The lockMinutes property
     * @param int|null $value Value to set for the lockMinutes property.
    */
    public function setLockMinutes(?int $value): void {
        $this->lockMinutes = $value;
    }

    /**
     * Sets the maxTemperature property value. The maxTemperature property
     * @param float|null $value Value to set for the maxTemperature property.
    */
    public function setMaxTemperature(?float $value): void {
        $this->maxTemperature = $value;
    }

    /**
     * Sets the minTemperature property value. The minTemperature property
     * @param float|null $value Value to set for the minTemperature property.
    */
    public function setMinTemperature(?float $value): void {
        $this->minTemperature = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
