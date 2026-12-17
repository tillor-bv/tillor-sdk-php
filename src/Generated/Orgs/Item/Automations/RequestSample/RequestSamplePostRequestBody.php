<?php

namespace Tillor\Generated\Orgs\Item\Automations\RequestSample;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RequestSamplePostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var RequestSamplePostRequestBody_config|null $config The config property
    */
    private ?RequestSamplePostRequestBody_config $config = null;
    
    /**
     * @var RequestSamplePostRequestBody_context|null $context The context property
    */
    private ?RequestSamplePostRequestBody_context $context = null;
    
    /**
     * Instantiates a new RequestSamplePostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RequestSamplePostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RequestSamplePostRequestBody {
        return new RequestSamplePostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the config property value. The config property
     * @return RequestSamplePostRequestBody_config|null
    */
    public function getConfig(): ?RequestSamplePostRequestBody_config {
        return $this->config;
    }

    /**
     * Gets the context property value. The context property
     * @return RequestSamplePostRequestBody_context|null
    */
    public function getContext(): ?RequestSamplePostRequestBody_context {
        return $this->context;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'config' => fn(ParseNode $n) => $o->setConfig($n->getObjectValue([RequestSamplePostRequestBody_config::class, 'createFromDiscriminatorValue'])),
            'context' => fn(ParseNode $n) => $o->setContext($n->getObjectValue([RequestSamplePostRequestBody_context::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('config', $this->getConfig());
        $writer->writeObjectValue('context', $this->getContext());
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
     * Sets the config property value. The config property
     * @param RequestSamplePostRequestBody_config|null $value Value to set for the config property.
    */
    public function setConfig(?RequestSamplePostRequestBody_config $value): void {
        $this->config = $value;
    }

    /**
     * Sets the context property value. The context property
     * @param RequestSamplePostRequestBody_context|null $value Value to set for the context property.
    */
    public function setContext(?RequestSamplePostRequestBody_context $value): void {
        $this->context = $value;
    }

}
