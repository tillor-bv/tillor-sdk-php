<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Import\Preview;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewPostResponse_rows implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $customerName The customerName property
    */
    private ?string $customerName = null;
    
    /**
     * @var float|null $index The index property
    */
    private ?float $index = null;
    
    /**
     * @var float|null $previousAmount The previousAmount property
    */
    private ?float $previousAmount = null;
    
    /**
     * @var PreviewPostResponse_rows_status|null $status The status property
    */
    private ?PreviewPostResponse_rows_status $status = null;
    
    /**
     * Instantiates a new PreviewPostResponse_rows and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewPostResponse_rows
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewPostResponse_rows {
        return new PreviewPostResponse_rows();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the customerName property value. The customerName property
     * @return string|null
    */
    public function getCustomerName(): ?string {
        return $this->customerName;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'customerName' => fn(ParseNode $n) => $o->setCustomerName($n->getStringValue()),
            'index' => fn(ParseNode $n) => $o->setIndex($n->getFloatValue()),
            'previousAmount' => fn(ParseNode $n) => $o->setPreviousAmount($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PreviewPostResponse_rows_status::class)),
        ];
    }

    /**
     * Gets the index property value. The index property
     * @return float|null
    */
    public function getIndex(): ?float {
        return $this->index;
    }

    /**
     * Gets the previousAmount property value. The previousAmount property
     * @return float|null
    */
    public function getPreviousAmount(): ?float {
        return $this->previousAmount;
    }

    /**
     * Gets the status property value. The status property
     * @return PreviewPostResponse_rows_status|null
    */
    public function getStatus(): ?PreviewPostResponse_rows_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('customerName', $this->getCustomerName());
        $writer->writeFloatValue('index', $this->getIndex());
        $writer->writeFloatValue('previousAmount', $this->getPreviousAmount());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the customerName property value. The customerName property
     * @param string|null $value Value to set for the customerName property.
    */
    public function setCustomerName(?string $value): void {
        $this->customerName = $value;
    }

    /**
     * Sets the index property value. The index property
     * @param float|null $value Value to set for the index property.
    */
    public function setIndex(?float $value): void {
        $this->index = $value;
    }

    /**
     * Sets the previousAmount property value. The previousAmount property
     * @param float|null $value Value to set for the previousAmount property.
    */
    public function setPreviousAmount(?float $value): void {
        $this->previousAmount = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PreviewPostResponse_rows_status|null $value Value to set for the status property.
    */
    public function setStatus(?PreviewPostResponse_rows_status $value): void {
        $this->status = $value;
    }

}
