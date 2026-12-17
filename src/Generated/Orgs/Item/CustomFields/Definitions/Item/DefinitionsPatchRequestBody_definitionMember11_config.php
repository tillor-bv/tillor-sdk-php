<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPatchRequestBody_definitionMember11_config implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var int|null $maxItems The maxItems property
    */
    private ?int $maxItems = null;
    
    /**
     * @var int|null $minItems The minItems property
    */
    private ?int $minItems = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody_definitionMember11_config and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember11_config
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember11_config {
        return new DefinitionsPatchRequestBody_definitionMember11_config();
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
            'maxItems' => fn(ParseNode $n) => $o->setMaxItems($n->getIntegerValue()),
            'minItems' => fn(ParseNode $n) => $o->setMinItems($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the maxItems property value. The maxItems property
     * @return int|null
    */
    public function getMaxItems(): ?int {
        return $this->maxItems;
    }

    /**
     * Gets the minItems property value. The minItems property
     * @return int|null
    */
    public function getMinItems(): ?int {
        return $this->minItems;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeIntegerValue('maxItems', $this->getMaxItems());
        $writer->writeIntegerValue('minItems', $this->getMinItems());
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
     * Sets the maxItems property value. The maxItems property
     * @param int|null $value Value to set for the maxItems property.
    */
    public function setMaxItems(?int $value): void {
        $this->maxItems = $value;
    }

    /**
     * Sets the minItems property value. The minItems property
     * @param int|null $value Value to set for the minItems property.
    */
    public function setMinItems(?int $value): void {
        $this->minItems = $value;
    }

}
