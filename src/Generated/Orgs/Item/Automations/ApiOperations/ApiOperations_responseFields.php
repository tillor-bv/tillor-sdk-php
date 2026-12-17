<?php

namespace Tillor\Generated\Orgs\Item\Automations\ApiOperations;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ApiOperations_responseFields implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $enum The enum property
    */
    private ?array $enum = null;
    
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
     * @return array<string>|null
    */
    public function getEnum(): ?array {
        return $this->enum;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'enum' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setEnum($val);
            },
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
        $writer->writeCollectionOfPrimitiveValues('enum', $this->getEnum());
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
     * @param array<string>|null $value Value to set for the enum property.
    */
    public function setEnum(?array $value): void {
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
