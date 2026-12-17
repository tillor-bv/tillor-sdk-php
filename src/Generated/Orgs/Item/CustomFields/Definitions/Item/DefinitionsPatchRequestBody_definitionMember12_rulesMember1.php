<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPatchRequestBody_definitionMember12_rulesMember1 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $kind The kind property
    */
    private ?string $kind = null;
    
    /**
     * @var string|null $message The message property
    */
    private ?string $message = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember12_rulesMember1_offset|null $offset The offset property
    */
    private ?DefinitionsPatchRequestBody_definitionMember12_rulesMember1_offset $offset = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember12_rulesMember1_operator|null $operator The operator property
    */
    private ?DefinitionsPatchRequestBody_definitionMember12_rulesMember1_operator $operator = null;
    
    /**
     * @var string|null $path The path property
    */
    private ?string $path = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody_definitionMember12_rulesMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember12_rulesMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember12_rulesMember1 {
        return new DefinitionsPatchRequestBody_definitionMember12_rulesMember1();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'kind' => fn(ParseNode $n) => $o->setKind($n->getStringValue()),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'offset' => fn(ParseNode $n) => $o->setOffset($n->getObjectValue([DefinitionsPatchRequestBody_definitionMember12_rulesMember1_offset::class, 'createFromDiscriminatorValue'])),
            'operator' => fn(ParseNode $n) => $o->setOperator($n->getEnumValue(DefinitionsPatchRequestBody_definitionMember12_rulesMember1_operator::class)),
            'path' => fn(ParseNode $n) => $o->setPath($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return string|null
    */
    public function getKind(): ?string {
        return $this->kind;
    }

    /**
     * Gets the message property value. The message property
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the offset property value. The offset property
     * @return DefinitionsPatchRequestBody_definitionMember12_rulesMember1_offset|null
    */
    public function getOffset(): ?DefinitionsPatchRequestBody_definitionMember12_rulesMember1_offset {
        return $this->offset;
    }

    /**
     * Gets the operator property value. The operator property
     * @return DefinitionsPatchRequestBody_definitionMember12_rulesMember1_operator|null
    */
    public function getOperator(): ?DefinitionsPatchRequestBody_definitionMember12_rulesMember1_operator {
        return $this->operator;
    }

    /**
     * Gets the path property value. The path property
     * @return string|null
    */
    public function getPath(): ?string {
        return $this->path;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('kind', $this->getKind());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeObjectValue('offset', $this->getOffset());
        $writer->writeEnumValue('operator', $this->getOperator());
        $writer->writeStringValue('path', $this->getPath());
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
     * Sets the kind property value. The kind property
     * @param string|null $value Value to set for the kind property.
    */
    public function setKind(?string $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the offset property value. The offset property
     * @param DefinitionsPatchRequestBody_definitionMember12_rulesMember1_offset|null $value Value to set for the offset property.
    */
    public function setOffset(?DefinitionsPatchRequestBody_definitionMember12_rulesMember1_offset $value): void {
        $this->offset = $value;
    }

    /**
     * Sets the operator property value. The operator property
     * @param DefinitionsPatchRequestBody_definitionMember12_rulesMember1_operator|null $value Value to set for the operator property.
    */
    public function setOperator(?DefinitionsPatchRequestBody_definitionMember12_rulesMember1_operator $value): void {
        $this->operator = $value;
    }

    /**
     * Sets the path property value. The path property
     * @param string|null $value Value to set for the path property.
    */
    public function setPath(?string $value): void {
        $this->path = $value;
    }

}
