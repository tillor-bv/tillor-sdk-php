<?php

namespace Tillor\Generated\Orgs\Item\Misc\Display\SendImage;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SendImagePostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $imageUrl The imageUrl property
    */
    private ?string $imageUrl = null;
    
    /**
     * @var SendImagePostRequestBody_metadata|null $metadata The metadata property
    */
    private ?SendImagePostRequestBody_metadata $metadata = null;
    
    /**
     * Instantiates a new SendImagePostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendImagePostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendImagePostRequestBody {
        return new SendImagePostRequestBody();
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
            'imageUrl' => fn(ParseNode $n) => $o->setImageUrl($n->getStringValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([SendImagePostRequestBody_metadata::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the imageUrl property value. The imageUrl property
     * @return string|null
    */
    public function getImageUrl(): ?string {
        return $this->imageUrl;
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return SendImagePostRequestBody_metadata|null
    */
    public function getMetadata(): ?SendImagePostRequestBody_metadata {
        return $this->metadata;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('imageUrl', $this->getImageUrl());
        $writer->writeObjectValue('metadata', $this->getMetadata());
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
     * Sets the imageUrl property value. The imageUrl property
     * @param string|null $value Value to set for the imageUrl property.
    */
    public function setImageUrl(?string $value): void {
        $this->imageUrl = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param SendImagePostRequestBody_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?SendImagePostRequestBody_metadata $value): void {
        $this->metadata = $value;
    }

}
