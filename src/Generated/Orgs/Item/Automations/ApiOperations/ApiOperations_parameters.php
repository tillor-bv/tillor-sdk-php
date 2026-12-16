<?php

namespace Tillor\Generated\Orgs\Item\Automations\ApiOperations;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ApiOperations_parameters implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ApiOperations_parameters_description|null $description The description property
    */
    private ?ApiOperations_parameters_description $description = null;
    
    /**
     * @var ApiOperations_parameters_enum|null $enum The enum property
    */
    private ?ApiOperations_parameters_enum $enum = null;
    
    /**
     * @var ApiOperations_parameters_in|null $in The in property
    */
    private ?ApiOperations_parameters_in $in = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var bool|null $required The required property
    */
    private ?bool $required = null;
    
    /**
     * @var string|null $schemaType The schemaType property
    */
    private ?string $schemaType = null;
    
    /**
     * Instantiates a new ApiOperations_parameters and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiOperations_parameters
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiOperations_parameters {
        return new ApiOperations_parameters();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the description property value. The description property
     * @return ApiOperations_parameters_description|null
    */
    public function getDescription(): ?ApiOperations_parameters_description {
        return $this->description;
    }

    /**
     * Gets the enum property value. The enum property
     * @return ApiOperations_parameters_enum|null
    */
    public function getEnum(): ?ApiOperations_parameters_enum {
        return $this->enum;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([ApiOperations_parameters_description::class, 'createFromDiscriminatorValue'])),
            'enum' => fn(ParseNode $n) => $o->setEnum($n->getObjectValue([ApiOperations_parameters_enum::class, 'createFromDiscriminatorValue'])),
            'in' => fn(ParseNode $n) => $o->setIn($n->getEnumValue(ApiOperations_parameters_in::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'required' => fn(ParseNode $n) => $o->setRequired($n->getBooleanValue()),
            'schemaType' => fn(ParseNode $n) => $o->setSchemaType($n->getStringValue()),
        ];
    }

    /**
     * Gets the in property value. The in property
     * @return ApiOperations_parameters_in|null
    */
    public function getIn(): ?ApiOperations_parameters_in {
        return $this->in;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the required property value. The required property
     * @return bool|null
    */
    public function getRequired(): ?bool {
        return $this->required;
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
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeObjectValue('enum', $this->getEnum());
        $writer->writeEnumValue('in', $this->getIn());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeBooleanValue('required', $this->getRequired());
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
     * Sets the description property value. The description property
     * @param ApiOperations_parameters_description|null $value Value to set for the description property.
    */
    public function setDescription(?ApiOperations_parameters_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the enum property value. The enum property
     * @param ApiOperations_parameters_enum|null $value Value to set for the enum property.
    */
    public function setEnum(?ApiOperations_parameters_enum $value): void {
        $this->enum = $value;
    }

    /**
     * Sets the in property value. The in property
     * @param ApiOperations_parameters_in|null $value Value to set for the in property.
    */
    public function setIn(?ApiOperations_parameters_in $value): void {
        $this->in = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the required property value. The required property
     * @param bool|null $value Value to set for the required property.
    */
    public function setRequired(?bool $value): void {
        $this->required = $value;
    }

    /**
     * Sets the schemaType property value. The schemaType property
     * @param string|null $value Value to set for the schemaType property.
    */
    public function setSchemaType(?string $value): void {
        $this->schemaType = $value;
    }

}
