<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices\LedgerAccounts\Item\Entries;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EntriesGetResponse_entries implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var DateTime|null $invoiceDate The invoiceDate property
    */
    private ?DateTime $invoiceDate = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var float|null $runningBalance The runningBalance property
    */
    private ?float $runningBalance = null;
    
    /**
     * Instantiates a new EntriesGetResponse_entries and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EntriesGetResponse_entries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EntriesGetResponse_entries {
        return new EntriesGetResponse_entries();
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
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the displayId property value. The displayId property
     * @return string|null
    */
    public function getDisplayId(): ?string {
        return $this->displayId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'invoiceDate' => fn(ParseNode $n) => $o->setInvoiceDate($n->getDateTimeValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'runningBalance' => fn(ParseNode $n) => $o->setRunningBalance($n->getFloatValue()),
        ];
    }

    /**
     * Gets the invoiceDate property value. The invoiceDate property
     * @return DateTime|null
    */
    public function getInvoiceDate(): ?DateTime {
        return $this->invoiceDate;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the runningBalance property value. The runningBalance property
     * @return float|null
    */
    public function getRunningBalance(): ?float {
        return $this->runningBalance;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeDateTimeValue('invoiceDate', $this->getInvoiceDate());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeFloatValue('runningBalance', $this->getRunningBalance());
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
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the displayId property value. The displayId property
     * @param string|null $value Value to set for the displayId property.
    */
    public function setDisplayId(?string $value): void {
        $this->displayId = $value;
    }

    /**
     * Sets the invoiceDate property value. The invoiceDate property
     * @param DateTime|null $value Value to set for the invoiceDate property.
    */
    public function setInvoiceDate(?DateTime $value): void {
        $this->invoiceDate = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the runningBalance property value. The runningBalance property
     * @param float|null $value Value to set for the runningBalance property.
    */
    public function setRunningBalance(?float $value): void {
        $this->runningBalance = $value;
    }

}
