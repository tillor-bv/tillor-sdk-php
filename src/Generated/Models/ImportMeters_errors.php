<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ImportMeters_errors implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $error The error property
    */
    private ?string $error = null;
    
    /**
     * @var float|null $row The row property
    */
    private ?float $row = null;
    
    /**
     * @var ImportMeters_errors_rowData|null $rowData The rowData property
    */
    private ?ImportMeters_errors_rowData $rowData = null;
    
    /**
     * Instantiates a new ImportMeters_errors and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ImportMeters_errors
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ImportMeters_errors {
        return new ImportMeters_errors();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'row' => fn(ParseNode $n) => $o->setRow($n->getFloatValue()),
            'rowData' => fn(ParseNode $n) => $o->setRowData($n->getObjectValue([ImportMeters_errors_rowData::class, 'createFromDiscriminatorValue'])),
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
     * Gets the rowData property value. The rowData property
     * @return ImportMeters_errors_rowData|null
    */
    public function getRowData(): ?ImportMeters_errors_rowData {
        return $this->rowData;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('error', $this->getError());
        $writer->writeFloatValue('row', $this->getRow());
        $writer->writeObjectValue('rowData', $this->getRowData());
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

    /**
     * Sets the rowData property value. The rowData property
     * @param ImportMeters_errors_rowData|null $value Value to set for the rowData property.
    */
    public function setRowData(?ImportMeters_errors_rowData $value): void {
        $this->rowData = $value;
    }

}
