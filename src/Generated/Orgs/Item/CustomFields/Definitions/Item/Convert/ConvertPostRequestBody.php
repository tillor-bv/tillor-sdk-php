<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item\Convert;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConvertPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $clearUnconvertible The clearUnconvertible property
    */
    private ?bool $clearUnconvertible = null;
    
    /**
     * @var bool|null $createEnumFromValues The createEnumFromValues property
    */
    private ?bool $createEnumFromValues = null;
    
    /**
     * @var string|null $enumId The enumId property
    */
    private ?string $enumId = null;
    
    /**
     * @var string|null $memberPath The memberPath property
    */
    private ?string $memberPath = null;
    
    /**
     * @var ConvertPostRequestBody_type|null $type The type property
    */
    private ?ConvertPostRequestBody_type $type = null;
    
    /**
     * Instantiates a new ConvertPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setClearUnconvertible(false);
        $this->setCreateEnumFromValues(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConvertPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConvertPostRequestBody {
        return new ConvertPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the clearUnconvertible property value. The clearUnconvertible property
     * @return bool|null
    */
    public function getClearUnconvertible(): ?bool {
        return $this->clearUnconvertible;
    }

    /**
     * Gets the createEnumFromValues property value. The createEnumFromValues property
     * @return bool|null
    */
    public function getCreateEnumFromValues(): ?bool {
        return $this->createEnumFromValues;
    }

    /**
     * Gets the enumId property value. The enumId property
     * @return string|null
    */
    public function getEnumId(): ?string {
        return $this->enumId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'clearUnconvertible' => fn(ParseNode $n) => $o->setClearUnconvertible($n->getBooleanValue()),
            'createEnumFromValues' => fn(ParseNode $n) => $o->setCreateEnumFromValues($n->getBooleanValue()),
            'enumId' => fn(ParseNode $n) => $o->setEnumId($n->getStringValue()),
            'memberPath' => fn(ParseNode $n) => $o->setMemberPath($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(ConvertPostRequestBody_type::class)),
        ];
    }

    /**
     * Gets the memberPath property value. The memberPath property
     * @return string|null
    */
    public function getMemberPath(): ?string {
        return $this->memberPath;
    }

    /**
     * Gets the type property value. The type property
     * @return ConvertPostRequestBody_type|null
    */
    public function getType(): ?ConvertPostRequestBody_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('clearUnconvertible', $this->getClearUnconvertible());
        $writer->writeBooleanValue('createEnumFromValues', $this->getCreateEnumFromValues());
        $writer->writeStringValue('enumId', $this->getEnumId());
        $writer->writeStringValue('memberPath', $this->getMemberPath());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the clearUnconvertible property value. The clearUnconvertible property
     * @param bool|null $value Value to set for the clearUnconvertible property.
    */
    public function setClearUnconvertible(?bool $value): void {
        $this->clearUnconvertible = $value;
    }

    /**
     * Sets the createEnumFromValues property value. The createEnumFromValues property
     * @param bool|null $value Value to set for the createEnumFromValues property.
    */
    public function setCreateEnumFromValues(?bool $value): void {
        $this->createEnumFromValues = $value;
    }

    /**
     * Sets the enumId property value. The enumId property
     * @param string|null $value Value to set for the enumId property.
    */
    public function setEnumId(?string $value): void {
        $this->enumId = $value;
    }

    /**
     * Sets the memberPath property value. The memberPath property
     * @param string|null $value Value to set for the memberPath property.
    */
    public function setMemberPath(?string $value): void {
        $this->memberPath = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param ConvertPostRequestBody_type|null $value Value to set for the type property.
    */
    public function setType(?ConvertPostRequestBody_type $value): void {
        $this->type = $value;
    }

}
