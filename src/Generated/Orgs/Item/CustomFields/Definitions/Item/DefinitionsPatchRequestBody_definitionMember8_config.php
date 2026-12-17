<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPatchRequestBody_definitionMember8_config implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $enumId The enumId property
    */
    private ?string $enumId = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var int|null $maxSelected The maxSelected property
    */
    private ?int $maxSelected = null;
    
    /**
     * @var int|null $minSelected The minSelected property
    */
    private ?int $minSelected = null;
    
    /**
     * @var array<DefinitionsPatchRequestBody_definitionMember8_config_options>|null $options The options property
    */
    private ?array $options = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody_definitionMember8_config and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember8_config
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember8_config {
        return new DefinitionsPatchRequestBody_definitionMember8_config();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enumId property value. The enumId property
     * @return string|null
    */
    public function getEnumId(): ?string {
        return $this->enumId;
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
            'enumId' => fn(ParseNode $n) => $o->setEnumId($n->getStringValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'maxSelected' => fn(ParseNode $n) => $o->setMaxSelected($n->getIntegerValue()),
            'minSelected' => fn(ParseNode $n) => $o->setMinSelected($n->getIntegerValue()),
            'options' => fn(ParseNode $n) => $o->setOptions($n->getCollectionOfObjectValues([DefinitionsPatchRequestBody_definitionMember8_config_options::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the maxSelected property value. The maxSelected property
     * @return int|null
    */
    public function getMaxSelected(): ?int {
        return $this->maxSelected;
    }

    /**
     * Gets the minSelected property value. The minSelected property
     * @return int|null
    */
    public function getMinSelected(): ?int {
        return $this->minSelected;
    }

    /**
     * Gets the options property value. The options property
     * @return array<DefinitionsPatchRequestBody_definitionMember8_config_options>|null
    */
    public function getOptions(): ?array {
        return $this->options;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('enumId', $this->getEnumId());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeIntegerValue('maxSelected', $this->getMaxSelected());
        $writer->writeIntegerValue('minSelected', $this->getMinSelected());
        $writer->writeCollectionOfObjectValues('options', $this->getOptions());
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
     * Sets the enumId property value. The enumId property
     * @param string|null $value Value to set for the enumId property.
    */
    public function setEnumId(?string $value): void {
        $this->enumId = $value;
    }

    /**
     * Sets the errorMessage property value. The errorMessage property
     * @param string|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?string $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the maxSelected property value. The maxSelected property
     * @param int|null $value Value to set for the maxSelected property.
    */
    public function setMaxSelected(?int $value): void {
        $this->maxSelected = $value;
    }

    /**
     * Sets the minSelected property value. The minSelected property
     * @param int|null $value Value to set for the minSelected property.
    */
    public function setMinSelected(?int $value): void {
        $this->minSelected = $value;
    }

    /**
     * Sets the options property value. The options property
     * @param array<DefinitionsPatchRequestBody_definitionMember8_config_options>|null $value Value to set for the options property.
    */
    public function setOptions(?array $value): void {
        $this->options = $value;
    }

}
