<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TillorErrorData implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $domainCode The specific error, stable across messages (4xx only).
    */
    private ?string $domainCode = null;
    
    /**
     * @var string|null $spanId The spanId property
    */
    private ?string $spanId = null;
    
    /**
     * @var string|null $traceId The traceId property
    */
    private ?string $traceId = null;
    
    /**
     * Instantiates a new TillorErrorData and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TillorErrorData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TillorErrorData {
        return new TillorErrorData();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the domainCode property value. The specific error, stable across messages (4xx only).
     * @return string|null
    */
    public function getDomainCode(): ?string {
        return $this->domainCode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'domainCode' => fn(ParseNode $n) => $o->setDomainCode($n->getStringValue()),
            'spanId' => fn(ParseNode $n) => $o->setSpanId($n->getStringValue()),
            'traceId' => fn(ParseNode $n) => $o->setTraceId($n->getStringValue()),
        ];
    }

    /**
     * Gets the spanId property value. The spanId property
     * @return string|null
    */
    public function getSpanId(): ?string {
        return $this->spanId;
    }

    /**
     * Gets the traceId property value. The traceId property
     * @return string|null
    */
    public function getTraceId(): ?string {
        return $this->traceId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('domainCode', $this->getDomainCode());
        $writer->writeStringValue('spanId', $this->getSpanId());
        $writer->writeStringValue('traceId', $this->getTraceId());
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
     * Sets the domainCode property value. The specific error, stable across messages (4xx only).
     * @param string|null $value Value to set for the domainCode property.
    */
    public function setDomainCode(?string $value): void {
        $this->domainCode = $value;
    }

    /**
     * Sets the spanId property value. The spanId property
     * @param string|null $value Value to set for the spanId property.
    */
    public function setSpanId(?string $value): void {
        $this->spanId = $value;
    }

    /**
     * Sets the traceId property value. The traceId property
     * @param string|null $value Value to set for the traceId property.
    */
    public function setTraceId(?string $value): void {
        $this->traceId = $value;
    }

    /**
     * Gets the issues property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getIssues(): mixed {
        return $this->additionalData['issues'] ?? null;
    }

    /**
     * Sets the issues property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the issues property.
    */
    public function setIssues(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['issues'] = $value;
    }

}
