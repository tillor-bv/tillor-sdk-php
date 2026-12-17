<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPatchRequestBody_definitionMember3_config implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember3_config_display|null $display The display property
    */
    private ?DefinitionsPatchRequestBody_definitionMember3_config_display $display = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var bool|null $integer The integer property
    */
    private ?bool $integer = null;
    
    /**
     * @var float|null $max The max property
    */
    private ?float $max = null;
    
    /**
     * @var int|null $maxDecimals The maxDecimals property
    */
    private ?int $maxDecimals = null;
    
    /**
     * @var float|null $min The min property
    */
    private ?float $min = null;
    
    /**
     * @var string|null $placeholder The placeholder property
    */
    private ?string $placeholder = null;
    
    /**
     * @var float|null $step The step property
    */
    private ?float $step = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody_definitionMember3_config and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember3_config
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember3_config {
        return new DefinitionsPatchRequestBody_definitionMember3_config();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the display property value. The display property
     * @return DefinitionsPatchRequestBody_definitionMember3_config_display|null
    */
    public function getDisplay(): ?DefinitionsPatchRequestBody_definitionMember3_config_display {
        return $this->display;
    }

    /**
     * Gets the errorMessage property value. The errorMessage property
     * @return string|null
    */
    public function getErrorMessage(): ?string {
        return $this->errorMessage;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'display' => fn(ParseNode $n) => $o->setDisplay($n->getEnumValue(DefinitionsPatchRequestBody_definitionMember3_config_display::class)),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'integer' => fn(ParseNode $n) => $o->setInteger($n->getBooleanValue()),
            'max' => fn(ParseNode $n) => $o->setMax($n->getFloatValue()),
            'maxDecimals' => fn(ParseNode $n) => $o->setMaxDecimals($n->getIntegerValue()),
            'min' => fn(ParseNode $n) => $o->setMin($n->getFloatValue()),
            'placeholder' => fn(ParseNode $n) => $o->setPlaceholder($n->getStringValue()),
            'step' => fn(ParseNode $n) => $o->setStep($n->getFloatValue()),
        ];
    }

    /**
     * Gets the integer property value. The integer property
     * @return bool|null
    */
    public function getInteger(): ?bool {
        return $this->integer;
    }

    /**
     * Gets the max property value. The max property
     * @return float|null
    */
    public function getMax(): ?float {
        return $this->max;
    }

    /**
     * Gets the maxDecimals property value. The maxDecimals property
     * @return int|null
    */
    public function getMaxDecimals(): ?int {
        return $this->maxDecimals;
    }

    /**
     * Gets the min property value. The min property
     * @return float|null
    */
    public function getMin(): ?float {
        return $this->min;
    }

    /**
     * Gets the placeholder property value. The placeholder property
     * @return string|null
    */
    public function getPlaceholder(): ?string {
        return $this->placeholder;
    }

    /**
     * Gets the step property value. The step property
     * @return float|null
    */
    public function getStep(): ?float {
        return $this->step;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('display', $this->getDisplay());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeBooleanValue('integer', $this->getInteger());
        $writer->writeFloatValue('max', $this->getMax());
        $writer->writeIntegerValue('maxDecimals', $this->getMaxDecimals());
        $writer->writeFloatValue('min', $this->getMin());
        $writer->writeStringValue('placeholder', $this->getPlaceholder());
        $writer->writeFloatValue('step', $this->getStep());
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
     * Sets the display property value. The display property
     * @param DefinitionsPatchRequestBody_definitionMember3_config_display|null $value Value to set for the display property.
    */
    public function setDisplay(?DefinitionsPatchRequestBody_definitionMember3_config_display $value): void {
        $this->display = $value;
    }

    /**
     * Sets the errorMessage property value. The errorMessage property
     * @param string|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?string $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the integer property value. The integer property
     * @param bool|null $value Value to set for the integer property.
    */
    public function setInteger(?bool $value): void {
        $this->integer = $value;
    }

    /**
     * Sets the max property value. The max property
     * @param float|null $value Value to set for the max property.
    */
    public function setMax(?float $value): void {
        $this->max = $value;
    }

    /**
     * Sets the maxDecimals property value. The maxDecimals property
     * @param int|null $value Value to set for the maxDecimals property.
    */
    public function setMaxDecimals(?int $value): void {
        $this->maxDecimals = $value;
    }

    /**
     * Sets the min property value. The min property
     * @param float|null $value Value to set for the min property.
    */
    public function setMin(?float $value): void {
        $this->min = $value;
    }

    /**
     * Sets the placeholder property value. The placeholder property
     * @param string|null $value Value to set for the placeholder property.
    */
    public function setPlaceholder(?string $value): void {
        $this->placeholder = $value;
    }

    /**
     * Sets the step property value. The step property
     * @param float|null $value Value to set for the step property.
    */
    public function setStep(?float $value): void {
        $this->step = $value;
    }

}
