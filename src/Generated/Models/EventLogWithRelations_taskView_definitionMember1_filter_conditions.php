<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class EventLogWithRelations_taskView_definitionMember1_filter_conditions implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var EventLogWithRelations_taskView_definitionMember1_filter_conditions_field|null $field The field property
    */
    private ?EventLogWithRelations_taskView_definitionMember1_filter_conditions_field $field = null;
    
    /**
     * @var DateTime|null $from The from property
    */
    private ?DateTime $from = null;
    
    /**
     * @var EventLogWithRelations_taskView_definitionMember1_filter_conditions_operator|null $operator The operator property
    */
    private ?EventLogWithRelations_taskView_definitionMember1_filter_conditions_operator $operator = null;
    
    /**
     * @var EventLogWithRelations_taskView_definitionMember1_filter_conditions_preset|null $preset The preset property
    */
    private ?EventLogWithRelations_taskView_definitionMember1_filter_conditions_preset $preset = null;
    
    /**
     * @var DateTime|null $to The to property
    */
    private ?DateTime $to = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * @var array<string>|null $values The values property
    */
    private ?array $values = null;
    
    /**
     * Instantiates a new EventLogWithRelations_taskView_definitionMember1_filter_conditions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_taskView_definitionMember1_filter_conditions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_taskView_definitionMember1_filter_conditions {
        return new EventLogWithRelations_taskView_definitionMember1_filter_conditions();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the field property value. The field property
     * @return EventLogWithRelations_taskView_definitionMember1_filter_conditions_field|null
    */
    public function getField(): ?EventLogWithRelations_taskView_definitionMember1_filter_conditions_field {
        return $this->field;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'field' => fn(ParseNode $n) => $o->setField($n->getEnumValue(EventLogWithRelations_taskView_definitionMember1_filter_conditions_field::class)),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getDateTimeValue()),
            'operator' => fn(ParseNode $n) => $o->setOperator($n->getEnumValue(EventLogWithRelations_taskView_definitionMember1_filter_conditions_operator::class)),
            'preset' => fn(ParseNode $n) => $o->setPreset($n->getEnumValue(EventLogWithRelations_taskView_definitionMember1_filter_conditions_preset::class)),
            'to' => fn(ParseNode $n) => $o->setTo($n->getDateTimeValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
            'values' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setValues($val);
            },
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return DateTime|null
    */
    public function getFrom(): ?DateTime {
        return $this->from;
    }

    /**
     * Gets the operator property value. The operator property
     * @return EventLogWithRelations_taskView_definitionMember1_filter_conditions_operator|null
    */
    public function getOperator(): ?EventLogWithRelations_taskView_definitionMember1_filter_conditions_operator {
        return $this->operator;
    }

    /**
     * Gets the preset property value. The preset property
     * @return EventLogWithRelations_taskView_definitionMember1_filter_conditions_preset|null
    */
    public function getPreset(): ?EventLogWithRelations_taskView_definitionMember1_filter_conditions_preset {
        return $this->preset;
    }

    /**
     * Gets the to property value. The to property
     * @return DateTime|null
    */
    public function getTo(): ?DateTime {
        return $this->to;
    }

    /**
     * Gets the value property value. The value property
     * @return string|null
    */
    public function getValue(): ?string {
        return $this->value;
    }

    /**
     * Gets the values property value. The values property
     * @return array<string>|null
    */
    public function getValues(): ?array {
        return $this->values;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('field', $this->getField());
        $writer->writeDateTimeValue('from', $this->getFrom());
        $writer->writeEnumValue('operator', $this->getOperator());
        $writer->writeEnumValue('preset', $this->getPreset());
        $writer->writeDateTimeValue('to', $this->getTo());
        $writer->writeStringValue('value', $this->getValue());
        $writer->writeCollectionOfPrimitiveValues('values', $this->getValues());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the field property value. The field property
     * @param EventLogWithRelations_taskView_definitionMember1_filter_conditions_field|null $value Value to set for the field property.
    */
    public function setField(?EventLogWithRelations_taskView_definitionMember1_filter_conditions_field $value): void {
        $this->field = $value;
    }

    /**
     * Sets the from property value. The from property
     * @param DateTime|null $value Value to set for the from property.
    */
    public function setFrom(?DateTime $value): void {
        $this->from = $value;
    }

    /**
     * Sets the operator property value. The operator property
     * @param EventLogWithRelations_taskView_definitionMember1_filter_conditions_operator|null $value Value to set for the operator property.
    */
    public function setOperator(?EventLogWithRelations_taskView_definitionMember1_filter_conditions_operator $value): void {
        $this->operator = $value;
    }

    /**
     * Sets the preset property value. The preset property
     * @param EventLogWithRelations_taskView_definitionMember1_filter_conditions_preset|null $value Value to set for the preset property.
    */
    public function setPreset(?EventLogWithRelations_taskView_definitionMember1_filter_conditions_preset $value): void {
        $this->preset = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param DateTime|null $value Value to set for the to property.
    */
    public function setTo(?DateTime $value): void {
        $this->to = $value;
    }

    /**
     * Sets the value property value. The value property
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

    /**
     * Sets the values property value. The values property
     * @param array<string>|null $value Value to set for the values property.
    */
    public function setValues(?array $value): void {
        $this->values = $value;
    }

}
