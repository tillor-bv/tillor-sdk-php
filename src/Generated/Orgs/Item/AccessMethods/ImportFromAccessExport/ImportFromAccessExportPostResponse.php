<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\ImportFromAccessExport;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ImportFromAccessExportPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $created The created property
    */
    private ?float $created = null;
    
    /**
     * @var array<ImportFromAccessExportPostResponse_errors>|null $errors The errors property
    */
    private ?array $errors = null;
    
    /**
     * @var string|null $message The message property
    */
    private ?string $message = null;
    
    /**
     * @var float|null $skipped The skipped property
    */
    private ?float $skipped = null;
    
    /**
     * @var bool|null $success The success property
    */
    private ?bool $success = null;
    
    /**
     * @var float|null $updated The updated property
    */
    private ?float $updated = null;
    
    /**
     * Instantiates a new ImportFromAccessExportPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ImportFromAccessExportPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ImportFromAccessExportPostResponse {
        return new ImportFromAccessExportPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the created property value. The created property
     * @return float|null
    */
    public function getCreated(): ?float {
        return $this->created;
    }

    /**
     * Gets the errors property value. The errors property
     * @return array<ImportFromAccessExportPostResponse_errors>|null
    */
    public function getErrors(): ?array {
        return $this->errors;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'created' => fn(ParseNode $n) => $o->setCreated($n->getFloatValue()),
            'errors' => fn(ParseNode $n) => $o->setErrors($n->getCollectionOfObjectValues([ImportFromAccessExportPostResponse_errors::class, 'createFromDiscriminatorValue'])),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'skipped' => fn(ParseNode $n) => $o->setSkipped($n->getFloatValue()),
            'success' => fn(ParseNode $n) => $o->setSuccess($n->getBooleanValue()),
            'updated' => fn(ParseNode $n) => $o->setUpdated($n->getFloatValue()),
        ];
    }

    /**
     * Gets the message property value. The message property
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the skipped property value. The skipped property
     * @return float|null
    */
    public function getSkipped(): ?float {
        return $this->skipped;
    }

    /**
     * Gets the success property value. The success property
     * @return bool|null
    */
    public function getSuccess(): ?bool {
        return $this->success;
    }

    /**
     * Gets the updated property value. The updated property
     * @return float|null
    */
    public function getUpdated(): ?float {
        return $this->updated;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('created', $this->getCreated());
        $writer->writeCollectionOfObjectValues('errors', $this->getErrors());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeFloatValue('skipped', $this->getSkipped());
        $writer->writeBooleanValue('success', $this->getSuccess());
        $writer->writeFloatValue('updated', $this->getUpdated());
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
     * Sets the created property value. The created property
     * @param float|null $value Value to set for the created property.
    */
    public function setCreated(?float $value): void {
        $this->created = $value;
    }

    /**
     * Sets the errors property value. The errors property
     * @param array<ImportFromAccessExportPostResponse_errors>|null $value Value to set for the errors property.
    */
    public function setErrors(?array $value): void {
        $this->errors = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the skipped property value. The skipped property
     * @param float|null $value Value to set for the skipped property.
    */
    public function setSkipped(?float $value): void {
        $this->skipped = $value;
    }

    /**
     * Sets the success property value. The success property
     * @param bool|null $value Value to set for the success property.
    */
    public function setSuccess(?bool $value): void {
        $this->success = $value;
    }

    /**
     * Sets the updated property value. The updated property
     * @param float|null $value Value to set for the updated property.
    */
    public function setUpdated(?float $value): void {
        $this->updated = $value;
    }

}
