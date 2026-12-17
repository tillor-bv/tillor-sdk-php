<?php

namespace Tillor\Generated\Orgs\Item\AutomationRuns;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationRunsGetResponse_items_inheritedSteps_rules implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $actual The actual property
    */
    private ?string $actual = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $expected The expected property
    */
    private ?string $expected = null;
    
    /**
     * @var string|null $field The field property
    */
    private ?string $field = null;
    
    /**
     * @var AutomationRunsGetResponse_items_inheritedSteps_rules_operator|null $operator The operator property
    */
    private ?AutomationRunsGetResponse_items_inheritedSteps_rules_operator $operator = null;
    
    /**
     * @var bool|null $passed The passed property
    */
    private ?bool $passed = null;
    
    /**
     * Instantiates a new AutomationRunsGetResponse_items_inheritedSteps_rules and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationRunsGetResponse_items_inheritedSteps_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationRunsGetResponse_items_inheritedSteps_rules {
        return new AutomationRunsGetResponse_items_inheritedSteps_rules();
    }

    /**
     * Gets the actual property value. The actual property
     * @return string|null
    */
    public function getActual(): ?string {
        return $this->actual;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the expected property value. The expected property
     * @return string|null
    */
    public function getExpected(): ?string {
        return $this->expected;
    }

    /**
     * Gets the field property value. The field property
     * @return string|null
    */
    public function getField(): ?string {
        return $this->field;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actual' => fn(ParseNode $n) => $o->setActual($n->getStringValue()),
            'expected' => fn(ParseNode $n) => $o->setExpected($n->getStringValue()),
            'field' => fn(ParseNode $n) => $o->setField($n->getStringValue()),
            'operator' => fn(ParseNode $n) => $o->setOperator($n->getEnumValue(AutomationRunsGetResponse_items_inheritedSteps_rules_operator::class)),
            'passed' => fn(ParseNode $n) => $o->setPassed($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the operator property value. The operator property
     * @return AutomationRunsGetResponse_items_inheritedSteps_rules_operator|null
    */
    public function getOperator(): ?AutomationRunsGetResponse_items_inheritedSteps_rules_operator {
        return $this->operator;
    }

    /**
     * Gets the passed property value. The passed property
     * @return bool|null
    */
    public function getPassed(): ?bool {
        return $this->passed;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('actual', $this->getActual());
        $writer->writeStringValue('expected', $this->getExpected());
        $writer->writeStringValue('field', $this->getField());
        $writer->writeEnumValue('operator', $this->getOperator());
        $writer->writeBooleanValue('passed', $this->getPassed());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actual property value. The actual property
     * @param string|null $value Value to set for the actual property.
    */
    public function setActual(?string $value): void {
        $this->actual = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the expected property value. The expected property
     * @param string|null $value Value to set for the expected property.
    */
    public function setExpected(?string $value): void {
        $this->expected = $value;
    }

    /**
     * Sets the field property value. The field property
     * @param string|null $value Value to set for the field property.
    */
    public function setField(?string $value): void {
        $this->field = $value;
    }

    /**
     * Sets the operator property value. The operator property
     * @param AutomationRunsGetResponse_items_inheritedSteps_rules_operator|null $value Value to set for the operator property.
    */
    public function setOperator(?AutomationRunsGetResponse_items_inheritedSteps_rules_operator $value): void {
        $this->operator = $value;
    }

    /**
     * Sets the passed property value. The passed property
     * @param bool|null $value Value to set for the passed property.
    */
    public function setPassed(?bool $value): void {
        $this->passed = $value;
    }

}
