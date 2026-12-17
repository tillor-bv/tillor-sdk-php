<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPatchRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definition|null $definition The definition property
    */
    private ?DefinitionsPatchRequestBody_definition $definition = null;
    
    /**
     * @var DefinitionsPatchRequestBody_readAccess|null $readAccess The readAccess property
    */
    private ?DefinitionsPatchRequestBody_readAccess $readAccess = null;
    
    /**
     * @var DefinitionsPatchRequestBody_writeAccess|null $writeAccess The writeAccess property
    */
    private ?DefinitionsPatchRequestBody_writeAccess $writeAccess = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody {
        return new DefinitionsPatchRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the definition property value. The definition property
     * @return DefinitionsPatchRequestBody_definition|null
    */
    public function getDefinition(): ?DefinitionsPatchRequestBody_definition {
        return $this->definition;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'definition' => fn(ParseNode $n) => $o->setDefinition($n->getObjectValue([DefinitionsPatchRequestBody_definition::class, 'createFromDiscriminatorValue'])),
            'readAccess' => fn(ParseNode $n) => $o->setReadAccess($n->getObjectValue([DefinitionsPatchRequestBody_readAccess::class, 'createFromDiscriminatorValue'])),
            'writeAccess' => fn(ParseNode $n) => $o->setWriteAccess($n->getObjectValue([DefinitionsPatchRequestBody_writeAccess::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the readAccess property value. The readAccess property
     * @return DefinitionsPatchRequestBody_readAccess|null
    */
    public function getReadAccess(): ?DefinitionsPatchRequestBody_readAccess {
        return $this->readAccess;
    }

    /**
     * Gets the writeAccess property value. The writeAccess property
     * @return DefinitionsPatchRequestBody_writeAccess|null
    */
    public function getWriteAccess(): ?DefinitionsPatchRequestBody_writeAccess {
        return $this->writeAccess;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('definition', $this->getDefinition());
        $writer->writeObjectValue('readAccess', $this->getReadAccess());
        $writer->writeObjectValue('writeAccess', $this->getWriteAccess());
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
     * Sets the definition property value. The definition property
     * @param DefinitionsPatchRequestBody_definition|null $value Value to set for the definition property.
    */
    public function setDefinition(?DefinitionsPatchRequestBody_definition $value): void {
        $this->definition = $value;
    }

    /**
     * Sets the readAccess property value. The readAccess property
     * @param DefinitionsPatchRequestBody_readAccess|null $value Value to set for the readAccess property.
    */
    public function setReadAccess(?DefinitionsPatchRequestBody_readAccess $value): void {
        $this->readAccess = $value;
    }

    /**
     * Sets the writeAccess property value. The writeAccess property
     * @param DefinitionsPatchRequestBody_writeAccess|null $value Value to set for the writeAccess property.
    */
    public function setWriteAccess(?DefinitionsPatchRequestBody_writeAccess $value): void {
        $this->writeAccess = $value;
    }

}
