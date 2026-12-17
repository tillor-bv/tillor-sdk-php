<?php

namespace Tillor\Generated\Orgs\Item\Misc\Display\Current;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CurrentGetResponse_display implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CurrentGetResponse_display_kind|null $kind The kind property
    */
    private ?CurrentGetResponse_display_kind $kind = null;
    
    /**
     * @var CurrentGetResponse_display_metadata|null $metadata The metadata property
    */
    private ?CurrentGetResponse_display_metadata $metadata = null;
    
    /**
     * @var float|null $sentAt The sentAt property
    */
    private ?float $sentAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new CurrentGetResponse_display and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CurrentGetResponse_display
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CurrentGetResponse_display {
        return new CurrentGetResponse_display();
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
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(CurrentGetResponse_display_kind::class)),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([CurrentGetResponse_display_metadata::class, 'createFromDiscriminatorValue'])),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getFloatValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return CurrentGetResponse_display_kind|null
    */
    public function getKind(): ?CurrentGetResponse_display_kind {
        return $this->kind;
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return CurrentGetResponse_display_metadata|null
    */
    public function getMetadata(): ?CurrentGetResponse_display_metadata {
        return $this->metadata;
    }

    /**
     * Gets the sentAt property value. The sentAt property
     * @return float|null
    */
    public function getSentAt(): ?float {
        return $this->sentAt;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeFloatValue('sentAt', $this->getSentAt());
        $writer->writeStringValue('url', $this->getUrl());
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
     * @param CurrentGetResponse_display_kind|null $value Value to set for the kind property.
    */
    public function setKind(?CurrentGetResponse_display_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param CurrentGetResponse_display_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?CurrentGetResponse_display_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the sentAt property value. The sentAt property
     * @param float|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?float $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
