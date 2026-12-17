<?php

namespace Tillor\Generated\Orgs\Item\Misc\Display\SendPdf;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SendPdfPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SendPdfPostRequestBody_metadata|null $metadata The metadata property
    */
    private ?SendPdfPostRequestBody_metadata $metadata = null;
    
    /**
     * @var string|null $pdfUrl The pdfUrl property
    */
    private ?string $pdfUrl = null;
    
    /**
     * Instantiates a new SendPdfPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendPdfPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendPdfPostRequestBody {
        return new SendPdfPostRequestBody();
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
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([SendPdfPostRequestBody_metadata::class, 'createFromDiscriminatorValue'])),
            'pdfUrl' => fn(ParseNode $n) => $o->setPdfUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return SendPdfPostRequestBody_metadata|null
    */
    public function getMetadata(): ?SendPdfPostRequestBody_metadata {
        return $this->metadata;
    }

    /**
     * Gets the pdfUrl property value. The pdfUrl property
     * @return string|null
    */
    public function getPdfUrl(): ?string {
        return $this->pdfUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeStringValue('pdfUrl', $this->getPdfUrl());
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
     * Sets the metadata property value. The metadata property
     * @param SendPdfPostRequestBody_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?SendPdfPostRequestBody_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the pdfUrl property value. The pdfUrl property
     * @param string|null $value Value to set for the pdfUrl property.
    */
    public function setPdfUrl(?string $value): void {
        $this->pdfUrl = $value;
    }

}
