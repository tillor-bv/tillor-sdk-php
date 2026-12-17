<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DefinitionsPostRequestBody_definition|null $definition The definition property
    */
    private ?DefinitionsPostRequestBody_definition $definition = null;
    
    /**
     * @var DefinitionsPostRequestBody_entity|null $entity The entity property
    */
    private ?DefinitionsPostRequestBody_entity $entity = null;
    
    /**
     * @var DefinitionsPostRequestBody_readAccess|null $readAccess The readAccess property
    */
    private ?DefinitionsPostRequestBody_readAccess $readAccess = null;
    
    /**
     * @var DefinitionsPostRequestBody_writeAccess|null $writeAccess The writeAccess property
    */
    private ?DefinitionsPostRequestBody_writeAccess $writeAccess = null;
    
    /**
     * Instantiates a new DefinitionsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPostRequestBody {
        return new DefinitionsPostRequestBody();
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
     * @return DefinitionsPostRequestBody_definition|null
    */
    public function getDefinition(): ?DefinitionsPostRequestBody_definition {
        return $this->definition;
    }

    /**
     * Gets the entity property value. The entity property
     * @return DefinitionsPostRequestBody_entity|null
    */
    public function getEntity(): ?DefinitionsPostRequestBody_entity {
        return $this->entity;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'definition' => fn(ParseNode $n) => $o->setDefinition($n->getObjectValue([DefinitionsPostRequestBody_definition::class, 'createFromDiscriminatorValue'])),
            'entity' => fn(ParseNode $n) => $o->setEntity($n->getEnumValue(DefinitionsPostRequestBody_entity::class)),
            'readAccess' => fn(ParseNode $n) => $o->setReadAccess($n->getObjectValue([DefinitionsPostRequestBody_readAccess::class, 'createFromDiscriminatorValue'])),
            'writeAccess' => fn(ParseNode $n) => $o->setWriteAccess($n->getObjectValue([DefinitionsPostRequestBody_writeAccess::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the readAccess property value. The readAccess property
     * @return DefinitionsPostRequestBody_readAccess|null
    */
    public function getReadAccess(): ?DefinitionsPostRequestBody_readAccess {
        return $this->readAccess;
    }

    /**
     * Gets the writeAccess property value. The writeAccess property
     * @return DefinitionsPostRequestBody_writeAccess|null
    */
    public function getWriteAccess(): ?DefinitionsPostRequestBody_writeAccess {
        return $this->writeAccess;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('definition', $this->getDefinition());
        $writer->writeEnumValue('entity', $this->getEntity());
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
     * @param DefinitionsPostRequestBody_definition|null $value Value to set for the definition property.
    */
    public function setDefinition(?DefinitionsPostRequestBody_definition $value): void {
        $this->definition = $value;
    }

    /**
     * Sets the entity property value. The entity property
     * @param DefinitionsPostRequestBody_entity|null $value Value to set for the entity property.
    */
    public function setEntity(?DefinitionsPostRequestBody_entity $value): void {
        $this->entity = $value;
    }

    /**
     * Sets the readAccess property value. The readAccess property
     * @param DefinitionsPostRequestBody_readAccess|null $value Value to set for the readAccess property.
    */
    public function setReadAccess(?DefinitionsPostRequestBody_readAccess $value): void {
        $this->readAccess = $value;
    }

    /**
     * Sets the writeAccess property value. The writeAccess property
     * @param DefinitionsPostRequestBody_writeAccess|null $value Value to set for the writeAccess property.
    */
    public function setWriteAccess(?DefinitionsPostRequestBody_writeAccess $value): void {
        $this->writeAccess = $value;
    }

}
