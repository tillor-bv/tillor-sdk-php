<?php

namespace Tillor\Generated\Orgs\Item\Automations\ApiOperations;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ApiOperations_responseFields implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ApiOperations_responseFields_enum|null $enum The enum property
    */
    private ?ApiOperations_responseFields_enum $enum = null;
    
    /**
     * @var string|null $path The path property
    */
    private ?string $path = null;
    
    /**
     * @var string|null $schemaType The schemaType property
    */
    private ?string $schemaType = null;
    
    /**
     * Instantiates a new ApiOperations_responseFields and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiOperations_responseFields
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiOperations_responseFields {
        return new ApiOperations_responseFields();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enum property value. The enum property
     * @return ApiOperations_responseFields_enum|null
    */
    public function getEnum(): ?ApiOperations_responseFields_enum {
        return $this->enum;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'enum' => fn(ParseNode $n) => $o->setEnum($n->getObjectValue([ApiOperations_responseFields_enum::class, 'createFromDiscriminatorValue'])),
            'path' => fn(ParseNode $n) => $o->setPath($n->getStringValue()),
            'schemaType' => fn(ParseNode $n) => $o->setSchemaType($n->getStringValue()),
        ];
    }

    /**
     * Gets the path property value. The path property
     * @return string|null
    */
    public function getPath(): ?string {
        return $this->path;
    }

    /**
     * Gets the schemaType property value. The schemaType property
     * @return string|null
    */
    public function getSchemaType(): ?string {
        return $this->schemaType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('enum', $this->getEnum());
        $writer->writeStringValue('path', $this->getPath());
        $writer->writeStringValue('schemaType', $this->getSchemaType());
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
     * Sets the enum property value. The enum property
     * @param ApiOperations_responseFields_enum|null $value Value to set for the enum property.
    */
    public function setEnum(?ApiOperations_responseFields_enum $value): void {
        $this->enum = $value;
    }

    /**
     * Sets the path property value. The path property
     * @param string|null $value Value to set for the path property.
    */
    public function setPath(?string $value): void {
        $this->path = $value;
    }

    /**
     * Sets the schemaType property value. The schemaType property
     * @param string|null $value Value to set for the schemaType property.
    */
    public function setSchemaType(?string $value): void {
        $this->schemaType = $value;
    }

}
