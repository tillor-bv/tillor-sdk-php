<?php

namespace Tillor\Generated\Orgs\Item\PostNotificationDeliveries\Item\PdfPreview;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PdfPreviewGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $previewPath The previewPath property
    */
    private ?string $previewPath = null;
    
    /**
     * Instantiates a new PdfPreviewGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PdfPreviewGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PdfPreviewGetResponse {
        return new PdfPreviewGetResponse();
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
            'previewPath' => fn(ParseNode $n) => $o->setPreviewPath($n->getStringValue()),
        ];
    }

    /**
     * Gets the previewPath property value. The previewPath property
     * @return string|null
    */
    public function getPreviewPath(): ?string {
        return $this->previewPath;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('previewPath', $this->getPreviewPath());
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
     * Sets the previewPath property value. The previewPath property
     * @param string|null $value Value to set for the previewPath property.
    */
    public function setPreviewPath(?string $value): void {
        $this->previewPath = $value;
    }

}
