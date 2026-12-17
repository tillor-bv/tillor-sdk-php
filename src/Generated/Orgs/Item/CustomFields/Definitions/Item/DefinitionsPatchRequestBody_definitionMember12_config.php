<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class DefinitionsPatchRequestBody_definitionMember12_config implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string>|null $accept The accept property
    */
    private ?array $accept = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var int|null $maxFiles The maxFiles property
    */
    private ?int $maxFiles = null;
    
    /**
     * @var float|null $maxSizeMb The maxSizeMb property
    */
    private ?float $maxSizeMb = null;
    
    /**
     * @var int|null $minFiles The minFiles property
    */
    private ?int $minFiles = null;
    
    /**
     * @var bool|null $multiple The multiple property
    */
    private ?bool $multiple = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody_definitionMember12_config and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember12_config
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember12_config {
        return new DefinitionsPatchRequestBody_definitionMember12_config();
    }

    /**
     * Gets the accept property value. The accept property
     * @return array<string>|null
    */
    public function getAccept(): ?array {
        return $this->accept;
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
            'accept' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAccept($val);
            },
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'maxFiles' => fn(ParseNode $n) => $o->setMaxFiles($n->getIntegerValue()),
            'maxSizeMb' => fn(ParseNode $n) => $o->setMaxSizeMb($n->getFloatValue()),
            'minFiles' => fn(ParseNode $n) => $o->setMinFiles($n->getIntegerValue()),
            'multiple' => fn(ParseNode $n) => $o->setMultiple($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the maxFiles property value. The maxFiles property
     * @return int|null
    */
    public function getMaxFiles(): ?int {
        return $this->maxFiles;
    }

    /**
     * Gets the maxSizeMb property value. The maxSizeMb property
     * @return float|null
    */
    public function getMaxSizeMb(): ?float {
        return $this->maxSizeMb;
    }

    /**
     * Gets the minFiles property value. The minFiles property
     * @return int|null
    */
    public function getMinFiles(): ?int {
        return $this->minFiles;
    }

    /**
     * Gets the multiple property value. The multiple property
     * @return bool|null
    */
    public function getMultiple(): ?bool {
        return $this->multiple;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('accept', $this->getAccept());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeIntegerValue('maxFiles', $this->getMaxFiles());
        $writer->writeFloatValue('maxSizeMb', $this->getMaxSizeMb());
        $writer->writeIntegerValue('minFiles', $this->getMinFiles());
        $writer->writeBooleanValue('multiple', $this->getMultiple());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accept property value. The accept property
     * @param array<string>|null $value Value to set for the accept property.
    */
    public function setAccept(?array $value): void {
        $this->accept = $value;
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
     * Sets the maxFiles property value. The maxFiles property
     * @param int|null $value Value to set for the maxFiles property.
    */
    public function setMaxFiles(?int $value): void {
        $this->maxFiles = $value;
    }

    /**
     * Sets the maxSizeMb property value. The maxSizeMb property
     * @param float|null $value Value to set for the maxSizeMb property.
    */
    public function setMaxSizeMb(?float $value): void {
        $this->maxSizeMb = $value;
    }

    /**
     * Sets the minFiles property value. The minFiles property
     * @param int|null $value Value to set for the minFiles property.
    */
    public function setMinFiles(?int $value): void {
        $this->minFiles = $value;
    }

    /**
     * Sets the multiple property value. The multiple property
     * @param bool|null $value Value to set for the multiple property.
    */
    public function setMultiple(?bool $value): void {
        $this->multiple = $value;
    }

}
