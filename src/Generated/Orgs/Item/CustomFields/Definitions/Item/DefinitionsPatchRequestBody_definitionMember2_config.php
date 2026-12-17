<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPatchRequestBody_definitionMember2_config implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var DefinitionsPatchRequestBody_definitionMember2_config_format|null $format The format property
    */
    private ?DefinitionsPatchRequestBody_definitionMember2_config_format $format = null;
    
    /**
     * @var int|null $maxLength The maxLength property
    */
    private ?int $maxLength = null;
    
    /**
     * @var int|null $minLength The minLength property
    */
    private ?int $minLength = null;
    
    /**
     * @var string|null $pattern The pattern property
    */
    private ?string $pattern = null;
    
    /**
     * @var string|null $placeholder The placeholder property
    */
    private ?string $placeholder = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody_definitionMember2_config and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember2_config
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember2_config {
        return new DefinitionsPatchRequestBody_definitionMember2_config();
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
            'format' => fn(ParseNode $n) => $o->setFormat($n->getEnumValue(DefinitionsPatchRequestBody_definitionMember2_config_format::class)),
            'maxLength' => fn(ParseNode $n) => $o->setMaxLength($n->getIntegerValue()),
            'minLength' => fn(ParseNode $n) => $o->setMinLength($n->getIntegerValue()),
            'pattern' => fn(ParseNode $n) => $o->setPattern($n->getStringValue()),
            'placeholder' => fn(ParseNode $n) => $o->setPlaceholder($n->getStringValue()),
        ];
    }

    /**
     * Gets the format property value. The format property
     * @return DefinitionsPatchRequestBody_definitionMember2_config_format|null
    */
    public function getFormat(): ?DefinitionsPatchRequestBody_definitionMember2_config_format {
        return $this->format;
    }

    /**
     * Gets the maxLength property value. The maxLength property
     * @return int|null
    */
    public function getMaxLength(): ?int {
        return $this->maxLength;
    }

    /**
     * Gets the minLength property value. The minLength property
     * @return int|null
    */
    public function getMinLength(): ?int {
        return $this->minLength;
    }

    /**
     * Gets the pattern property value. The pattern property
     * @return string|null
    */
    public function getPattern(): ?string {
        return $this->pattern;
    }

    /**
     * Gets the placeholder property value. The placeholder property
     * @return string|null
    */
    public function getPlaceholder(): ?string {
        return $this->placeholder;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeEnumValue('format', $this->getFormat());
        $writer->writeIntegerValue('maxLength', $this->getMaxLength());
        $writer->writeIntegerValue('minLength', $this->getMinLength());
        $writer->writeStringValue('pattern', $this->getPattern());
        $writer->writeStringValue('placeholder', $this->getPlaceholder());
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
     * Sets the format property value. The format property
     * @param DefinitionsPatchRequestBody_definitionMember2_config_format|null $value Value to set for the format property.
    */
    public function setFormat(?DefinitionsPatchRequestBody_definitionMember2_config_format $value): void {
        $this->format = $value;
    }

    /**
     * Sets the maxLength property value. The maxLength property
     * @param int|null $value Value to set for the maxLength property.
    */
    public function setMaxLength(?int $value): void {
        $this->maxLength = $value;
    }

    /**
     * Sets the minLength property value. The minLength property
     * @param int|null $value Value to set for the minLength property.
    */
    public function setMinLength(?int $value): void {
        $this->minLength = $value;
    }

    /**
     * Sets the pattern property value. The pattern property
     * @param string|null $value Value to set for the pattern property.
    */
    public function setPattern(?string $value): void {
        $this->pattern = $value;
    }

    /**
     * Sets the placeholder property value. The placeholder property
     * @param string|null $value Value to set for the placeholder property.
    */
    public function setPlaceholder(?string $value): void {
        $this->placeholder = $value;
    }

}
