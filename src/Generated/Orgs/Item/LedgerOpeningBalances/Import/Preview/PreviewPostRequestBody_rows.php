<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Import\Preview;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\Date;

class PreviewPostRequestBody_rows implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var Date|null $asOfDate The asOfDate property
    */
    private ?Date $asOfDate = null;
    
    /**
     * @var string|null $customer The customer property
    */
    private ?string $customer = null;
    
    /**
     * @var int|null $ledger The ledger property
    */
    private ?int $ledger = null;
    
    /**
     * @var PreviewPostRequestBody_rows_note|null $note The note property
    */
    private ?PreviewPostRequestBody_rows_note $note = null;
    
    /**
     * @var string|null $reference The reference property
    */
    private ?string $reference = null;
    
    /**
     * Instantiates a new PreviewPostRequestBody_rows and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewPostRequestBody_rows
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewPostRequestBody_rows {
        return new PreviewPostRequestBody_rows();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the asOfDate property value. The asOfDate property
     * @return Date|null
    */
    public function getAsOfDate(): ?Date {
        return $this->asOfDate;
    }

    /**
     * Gets the customer property value. The customer property
     * @return string|null
    */
    public function getCustomer(): ?string {
        return $this->customer;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'asOfDate' => fn(ParseNode $n) => $o->setAsOfDate($n->getDateValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getStringValue()),
            'ledger' => fn(ParseNode $n) => $o->setLedger($n->getIntegerValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getObjectValue([PreviewPostRequestBody_rows_note::class, 'createFromDiscriminatorValue'])),
            'reference' => fn(ParseNode $n) => $o->setReference($n->getStringValue()),
        ];
    }

    /**
     * Gets the ledger property value. The ledger property
     * @return int|null
    */
    public function getLedger(): ?int {
        return $this->ledger;
    }

    /**
     * Gets the note property value. The note property
     * @return PreviewPostRequestBody_rows_note|null
    */
    public function getNote(): ?PreviewPostRequestBody_rows_note {
        return $this->note;
    }

    /**
     * Gets the reference property value. The reference property
     * @return string|null
    */
    public function getReference(): ?string {
        return $this->reference;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeDateValue('asOfDate', $this->getAsOfDate());
        $writer->writeStringValue('customer', $this->getCustomer());
        $writer->writeIntegerValue('ledger', $this->getLedger());
        $writer->writeObjectValue('note', $this->getNote());
        $writer->writeStringValue('reference', $this->getReference());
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
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the asOfDate property value. The asOfDate property
     * @param Date|null $value Value to set for the asOfDate property.
    */
    public function setAsOfDate(?Date $value): void {
        $this->asOfDate = $value;
    }

    /**
     * Sets the customer property value. The customer property
     * @param string|null $value Value to set for the customer property.
    */
    public function setCustomer(?string $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the ledger property value. The ledger property
     * @param int|null $value Value to set for the ledger property.
    */
    public function setLedger(?int $value): void {
        $this->ledger = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param PreviewPostRequestBody_rows_note|null $value Value to set for the note property.
    */
    public function setNote(?PreviewPostRequestBody_rows_note $value): void {
        $this->note = $value;
    }

    /**
     * Sets the reference property value. The reference property
     * @param string|null $value Value to set for the reference property.
    */
    public function setReference(?string $value): void {
        $this->reference = $value;
    }

}
