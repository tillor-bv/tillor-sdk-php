<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\ImportFromAccessExport;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ImportFromAccessExportPostResponse_errors implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ImportFromAccessExportPostResponse_errors_data|null $data The data property
    */
    private ?ImportFromAccessExportPostResponse_errors_data $data = null;
    
    /**
     * @var string|null $error The error property
    */
    private ?string $error = null;
    
    /**
     * @var float|null $row The row property
    */
    private ?float $row = null;
    
    /**
     * Instantiates a new ImportFromAccessExportPostResponse_errors and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ImportFromAccessExportPostResponse_errors
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ImportFromAccessExportPostResponse_errors {
        return new ImportFromAccessExportPostResponse_errors();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the data property value. The data property
     * @return ImportFromAccessExportPostResponse_errors_data|null
    */
    public function getData(): ?ImportFromAccessExportPostResponse_errors_data {
        return $this->data;
    }

    /**
     * Gets the error property value. The error property
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'data' => fn(ParseNode $n) => $o->setData($n->getObjectValue([ImportFromAccessExportPostResponse_errors_data::class, 'createFromDiscriminatorValue'])),
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'row' => fn(ParseNode $n) => $o->setRow($n->getFloatValue()),
        ];
    }

    /**
     * Gets the row property value. The row property
     * @return float|null
    */
    public function getRow(): ?float {
        return $this->row;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('data', $this->getData());
        $writer->writeStringValue('error', $this->getError());
        $writer->writeFloatValue('row', $this->getRow());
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
     * Sets the data property value. The data property
     * @param ImportFromAccessExportPostResponse_errors_data|null $value Value to set for the data property.
    */
    public function setData(?ImportFromAccessExportPostResponse_errors_data $value): void {
        $this->data = $value;
    }

    /**
     * Sets the error property value. The error property
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the row property value. The row property
     * @param float|null $value Value to set for the row property.
    */
    public function setRow(?float $value): void {
        $this->row = $value;
    }

}
