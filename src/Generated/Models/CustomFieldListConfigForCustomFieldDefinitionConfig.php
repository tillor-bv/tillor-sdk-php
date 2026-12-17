<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CustomFieldListConfigForCustomFieldDefinitionConfig implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var array<CustomFieldListConfigForCustomFieldDefinitionConfig_fields>|null $fields The fields property
    */
    private ?array $fields = null;
    
    /**
     * @var float|null $maxItems The maxItems property
    */
    private ?float $maxItems = null;
    
    /**
     * @var float|null $minItems The minItems property
    */
    private ?float $minItems = null;
    
    /**
     * Instantiates a new CustomFieldListConfigForCustomFieldDefinitionConfig and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldListConfigForCustomFieldDefinitionConfig
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldListConfigForCustomFieldDefinitionConfig {
        return new CustomFieldListConfigForCustomFieldDefinitionConfig();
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
            'fields' => fn(ParseNode $n) => $o->setFields($n->getCollectionOfObjectValues([CustomFieldListConfigForCustomFieldDefinitionConfig_fields::class, 'createFromDiscriminatorValue'])),
            'maxItems' => fn(ParseNode $n) => $o->setMaxItems($n->getFloatValue()),
            'minItems' => fn(ParseNode $n) => $o->setMinItems($n->getFloatValue()),
        ];
    }

    /**
     * Gets the fields property value. The fields property
     * @return array<CustomFieldListConfigForCustomFieldDefinitionConfig_fields>|null
    */
    public function getFields(): ?array {
        return $this->fields;
    }

    /**
     * Gets the maxItems property value. The maxItems property
     * @return float|null
    */
    public function getMaxItems(): ?float {
        return $this->maxItems;
    }

    /**
     * Gets the minItems property value. The minItems property
     * @return float|null
    */
    public function getMinItems(): ?float {
        return $this->minItems;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeCollectionOfObjectValues('fields', $this->getFields());
        $writer->writeFloatValue('maxItems', $this->getMaxItems());
        $writer->writeFloatValue('minItems', $this->getMinItems());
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
     * Sets the fields property value. The fields property
     * @param array<CustomFieldListConfigForCustomFieldDefinitionConfig_fields>|null $value Value to set for the fields property.
    */
    public function setFields(?array $value): void {
        $this->fields = $value;
    }

    /**
     * Sets the maxItems property value. The maxItems property
     * @param float|null $value Value to set for the maxItems property.
    */
    public function setMaxItems(?float $value): void {
        $this->maxItems = $value;
    }

    /**
     * Sets the minItems property value. The minItems property
     * @param float|null $value Value to set for the minItems property.
    */
    public function setMinItems(?float $value): void {
        $this->minItems = $value;
    }

}
