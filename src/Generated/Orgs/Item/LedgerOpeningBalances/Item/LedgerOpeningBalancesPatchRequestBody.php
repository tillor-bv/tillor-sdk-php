<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\Date;

class LedgerOpeningBalancesPatchRequestBody implements AdditionalDataHolder, Parsable 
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
     * @var int|null $ledger The ledger property
    */
    private ?int $ledger = null;
    
    /**
     * @var LedgerOpeningBalancesPatchRequestBody_ledgerBalanceOverride|null $ledgerBalanceOverride The ledgerBalanceOverride property
    */
    private ?LedgerOpeningBalancesPatchRequestBody_ledgerBalanceOverride $ledgerBalanceOverride = null;
    
    /**
     * @var LedgerOpeningBalancesPatchRequestBody_note|null $note The note property
    */
    private ?LedgerOpeningBalancesPatchRequestBody_note $note = null;
    
    /**
     * @var string|null $reference The reference property
    */
    private ?string $reference = null;
    
    /**
     * Instantiates a new LedgerOpeningBalancesPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LedgerOpeningBalancesPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LedgerOpeningBalancesPatchRequestBody {
        return new LedgerOpeningBalancesPatchRequestBody();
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'asOfDate' => fn(ParseNode $n) => $o->setAsOfDate($n->getDateValue()),
            'ledger' => fn(ParseNode $n) => $o->setLedger($n->getIntegerValue()),
            'ledgerBalanceOverride' => fn(ParseNode $n) => $o->setLedgerBalanceOverride($n->getObjectValue([LedgerOpeningBalancesPatchRequestBody_ledgerBalanceOverride::class, 'createFromDiscriminatorValue'])),
            'note' => fn(ParseNode $n) => $o->setNote($n->getObjectValue([LedgerOpeningBalancesPatchRequestBody_note::class, 'createFromDiscriminatorValue'])),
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
     * Gets the ledgerBalanceOverride property value. The ledgerBalanceOverride property
     * @return LedgerOpeningBalancesPatchRequestBody_ledgerBalanceOverride|null
    */
    public function getLedgerBalanceOverride(): ?LedgerOpeningBalancesPatchRequestBody_ledgerBalanceOverride {
        return $this->ledgerBalanceOverride;
    }

    /**
     * Gets the note property value. The note property
     * @return LedgerOpeningBalancesPatchRequestBody_note|null
    */
    public function getNote(): ?LedgerOpeningBalancesPatchRequestBody_note {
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
        $writer->writeIntegerValue('ledger', $this->getLedger());
        $writer->writeObjectValue('ledgerBalanceOverride', $this->getLedgerBalanceOverride());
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
     * Sets the ledger property value. The ledger property
     * @param int|null $value Value to set for the ledger property.
    */
    public function setLedger(?int $value): void {
        $this->ledger = $value;
    }

    /**
     * Sets the ledgerBalanceOverride property value. The ledgerBalanceOverride property
     * @param LedgerOpeningBalancesPatchRequestBody_ledgerBalanceOverride|null $value Value to set for the ledgerBalanceOverride property.
    */
    public function setLedgerBalanceOverride(?LedgerOpeningBalancesPatchRequestBody_ledgerBalanceOverride $value): void {
        $this->ledgerBalanceOverride = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param LedgerOpeningBalancesPatchRequestBody_note|null $value Value to set for the note property.
    */
    public function setNote(?LedgerOpeningBalancesPatchRequestBody_note $value): void {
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
