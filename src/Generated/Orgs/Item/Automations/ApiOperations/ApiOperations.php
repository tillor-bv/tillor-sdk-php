<?php

namespace Tillor\Generated\Orgs\Item\Automations\ApiOperations;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ApiOperations implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ApiOperations_body|null $body The body property
    */
    private ?ApiOperations_body $body = null;
    
    /**
     * @var array<ApiOperations_bodyFields>|null $bodyFields The bodyFields property
    */
    private ?array $bodyFields = null;
    
    /**
     * @var ApiOperations_method|null $method The method property
    */
    private ?ApiOperations_method $method = null;
    
    /**
     * @var array<ApiOperations_parameters>|null $parameters The parameters property
    */
    private ?array $parameters = null;
    
    /**
     * @var string|null $path The path property
    */
    private ?string $path = null;
    
    /**
     * @var array<ApiOperations_responseFields>|null $responseFields The responseFields property
    */
    private ?array $responseFields = null;
    
    /**
     * @var string|null $summary The summary property
    */
    private ?string $summary = null;
    
    /**
     * @var string|null $tag The tag property
    */
    private ?string $tag = null;
    
    /**
     * Instantiates a new ApiOperations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiOperations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiOperations {
        return new ApiOperations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the body property value. The body property
     * @return ApiOperations_body|null
    */
    public function getBody(): ?ApiOperations_body {
        return $this->body;
    }

    /**
     * Gets the bodyFields property value. The bodyFields property
     * @return array<ApiOperations_bodyFields>|null
    */
    public function getBodyFields(): ?array {
        return $this->bodyFields;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'body' => fn(ParseNode $n) => $o->setBody($n->getObjectValue([ApiOperations_body::class, 'createFromDiscriminatorValue'])),
            'bodyFields' => fn(ParseNode $n) => $o->setBodyFields($n->getCollectionOfObjectValues([ApiOperations_bodyFields::class, 'createFromDiscriminatorValue'])),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(ApiOperations_method::class)),
            'parameters' => fn(ParseNode $n) => $o->setParameters($n->getCollectionOfObjectValues([ApiOperations_parameters::class, 'createFromDiscriminatorValue'])),
            'path' => fn(ParseNode $n) => $o->setPath($n->getStringValue()),
            'responseFields' => fn(ParseNode $n) => $o->setResponseFields($n->getCollectionOfObjectValues([ApiOperations_responseFields::class, 'createFromDiscriminatorValue'])),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getStringValue()),
            'tag' => fn(ParseNode $n) => $o->setTag($n->getStringValue()),
        ];
    }

    /**
     * Gets the method property value. The method property
     * @return ApiOperations_method|null
    */
    public function getMethod(): ?ApiOperations_method {
        return $this->method;
    }

    /**
     * Gets the parameters property value. The parameters property
     * @return array<ApiOperations_parameters>|null
    */
    public function getParameters(): ?array {
        return $this->parameters;
    }

    /**
     * Gets the path property value. The path property
     * @return string|null
    */
    public function getPath(): ?string {
        return $this->path;
    }

    /**
     * Gets the responseFields property value. The responseFields property
     * @return array<ApiOperations_responseFields>|null
    */
    public function getResponseFields(): ?array {
        return $this->responseFields;
    }

    /**
     * Gets the summary property value. The summary property
     * @return string|null
    */
    public function getSummary(): ?string {
        return $this->summary;
    }

    /**
     * Gets the tag property value. The tag property
     * @return string|null
    */
    public function getTag(): ?string {
        return $this->tag;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('body', $this->getBody());
        $writer->writeCollectionOfObjectValues('bodyFields', $this->getBodyFields());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeCollectionOfObjectValues('parameters', $this->getParameters());
        $writer->writeStringValue('path', $this->getPath());
        $writer->writeCollectionOfObjectValues('responseFields', $this->getResponseFields());
        $writer->writeStringValue('summary', $this->getSummary());
        $writer->writeStringValue('tag', $this->getTag());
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
     * Sets the body property value. The body property
     * @param ApiOperations_body|null $value Value to set for the body property.
    */
    public function setBody(?ApiOperations_body $value): void {
        $this->body = $value;
    }

    /**
     * Sets the bodyFields property value. The bodyFields property
     * @param array<ApiOperations_bodyFields>|null $value Value to set for the bodyFields property.
    */
    public function setBodyFields(?array $value): void {
        $this->bodyFields = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param ApiOperations_method|null $value Value to set for the method property.
    */
    public function setMethod(?ApiOperations_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the parameters property value. The parameters property
     * @param array<ApiOperations_parameters>|null $value Value to set for the parameters property.
    */
    public function setParameters(?array $value): void {
        $this->parameters = $value;
    }

    /**
     * Sets the path property value. The path property
     * @param string|null $value Value to set for the path property.
    */
    public function setPath(?string $value): void {
        $this->path = $value;
    }

    /**
     * Sets the responseFields property value. The responseFields property
     * @param array<ApiOperations_responseFields>|null $value Value to set for the responseFields property.
    */
    public function setResponseFields(?array $value): void {
        $this->responseFields = $value;
    }

    /**
     * Sets the summary property value. The summary property
     * @param string|null $value Value to set for the summary property.
    */
    public function setSummary(?string $value): void {
        $this->summary = $value;
    }

    /**
     * Sets the tag property value. The tag property
     * @param string|null $value Value to set for the tag property.
    */
    public function setTag(?string $value): void {
        $this->tag = $value;
    }

}
