<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPatchRequestBody_definitionMember6_config implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var string|null $max The max property
    */
    private ?string $max = null;
    
    /**
     * @var string|null $min The min property
    */
    private ?string $min = null;
    
    /**
     * @var bool|null $notInFuture The notInFuture property
    */
    private ?bool $notInFuture = null;
    
    /**
     * @var bool|null $notInPast The notInPast property
    */
    private ?bool $notInPast = null;
    
    /**
     * @var string|null $placeholder The placeholder property
    */
    private ?string $placeholder = null;
    
    /**
     * @var int|null $withinDays The withinDays property
    */
    private ?int $withinDays = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody_definitionMember6_config and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember6_config
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember6_config {
        return new DefinitionsPatchRequestBody_definitionMember6_config();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'max' => fn(ParseNode $n) => $o->setMax($n->getStringValue()),
            'min' => fn(ParseNode $n) => $o->setMin($n->getStringValue()),
            'notInFuture' => fn(ParseNode $n) => $o->setNotInFuture($n->getBooleanValue()),
            'notInPast' => fn(ParseNode $n) => $o->setNotInPast($n->getBooleanValue()),
            'placeholder' => fn(ParseNode $n) => $o->setPlaceholder($n->getStringValue()),
            'withinDays' => fn(ParseNode $n) => $o->setWithinDays($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the max property value. The max property
     * @return string|null
    */
    public function getMax(): ?string {
        return $this->max;
    }

    /**
     * Gets the min property value. The min property
     * @return string|null
    */
    public function getMin(): ?string {
        return $this->min;
    }

    /**
     * Gets the notInFuture property value. The notInFuture property
     * @return bool|null
    */
    public function getNotInFuture(): ?bool {
        return $this->notInFuture;
    }

    /**
     * Gets the notInPast property value. The notInPast property
     * @return bool|null
    */
    public function getNotInPast(): ?bool {
        return $this->notInPast;
    }

    /**
     * Gets the placeholder property value. The placeholder property
     * @return string|null
    */
    public function getPlaceholder(): ?string {
        return $this->placeholder;
    }

    /**
     * Gets the withinDays property value. The withinDays property
     * @return int|null
    */
    public function getWithinDays(): ?int {
        return $this->withinDays;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('max', $this->getMax());
        $writer->writeStringValue('min', $this->getMin());
        $writer->writeBooleanValue('notInFuture', $this->getNotInFuture());
        $writer->writeBooleanValue('notInPast', $this->getNotInPast());
        $writer->writeStringValue('placeholder', $this->getPlaceholder());
        $writer->writeIntegerValue('withinDays', $this->getWithinDays());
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
     * Sets the errorMessage property value. The errorMessage property
     * @param string|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?string $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the max property value. The max property
     * @param string|null $value Value to set for the max property.
    */
    public function setMax(?string $value): void {
        $this->max = $value;
    }

    /**
     * Sets the min property value. The min property
     * @param string|null $value Value to set for the min property.
    */
    public function setMin(?string $value): void {
        $this->min = $value;
    }

    /**
     * Sets the notInFuture property value. The notInFuture property
     * @param bool|null $value Value to set for the notInFuture property.
    */
    public function setNotInFuture(?bool $value): void {
        $this->notInFuture = $value;
    }

    /**
     * Sets the notInPast property value. The notInPast property
     * @param bool|null $value Value to set for the notInPast property.
    */
    public function setNotInPast(?bool $value): void {
        $this->notInPast = $value;
    }

    /**
     * Sets the placeholder property value. The placeholder property
     * @param string|null $value Value to set for the placeholder property.
    */
    public function setPlaceholder(?string $value): void {
        $this->placeholder = $value;
    }

    /**
     * Sets the withinDays property value. The withinDays property
     * @param int|null $value Value to set for the withinDays property.
    */
    public function setWithinDays(?int $value): void {
        $this->withinDays = $value;
    }

}
