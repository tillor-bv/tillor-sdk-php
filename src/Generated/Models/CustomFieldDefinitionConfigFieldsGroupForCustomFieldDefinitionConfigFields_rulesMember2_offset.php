<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset_unit|null $unit The unit property
    */
    private ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset_unit $unit = null;
    
    /**
     * Instantiates a new CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset {
        return new CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'unit' => fn(ParseNode $n) => $o->setUnit($n->getEnumValue(CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset_unit::class)),
        ];
    }

    /**
     * Gets the unit property value. The unit property
     * @return CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset_unit|null
    */
    public function getUnit(): ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset_unit {
        return $this->unit;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeEnumValue('unit', $this->getUnit());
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
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the unit property value. The unit property
     * @param CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset_unit|null $value Value to set for the unit property.
    */
    public function setUnit(?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2_offset_unit $value): void {
        $this->unit = $value;
    }

}
