<?php

namespace Tillor\Generated\Orgs\Item\BankAccounts;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BankAccounts_balance implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $fetchedAt The fetchedAt property
    */
    private ?string $fetchedAt = null;
    
    /**
     * @var string|null $referenceDate The referenceDate property
    */
    private ?string $referenceDate = null;
    
    /**
     * Instantiates a new BankAccounts_balance and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BankAccounts_balance
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BankAccounts_balance {
        return new BankAccounts_balance();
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
     * Gets the fetchedAt property value. The fetchedAt property
     * @return string|null
    */
    public function getFetchedAt(): ?string {
        return $this->fetchedAt;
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
            'fetchedAt' => fn(ParseNode $n) => $o->setFetchedAt($n->getStringValue()),
            'referenceDate' => fn(ParseNode $n) => $o->setReferenceDate($n->getStringValue()),
        ];
    }

    /**
     * Gets the referenceDate property value. The referenceDate property
     * @return string|null
    */
    public function getReferenceDate(): ?string {
        return $this->referenceDate;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('fetchedAt', $this->getFetchedAt());
        $writer->writeStringValue('referenceDate', $this->getReferenceDate());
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
     * Sets the fetchedAt property value. The fetchedAt property
     * @param string|null $value Value to set for the fetchedAt property.
    */
    public function setFetchedAt(?string $value): void {
        $this->fetchedAt = $value;
    }

    /**
     * Sets the referenceDate property value. The referenceDate property
     * @param string|null $value Value to set for the referenceDate property.
    */
    public function setReferenceDate(?string $value): void {
        $this->referenceDate = $value;
    }

}
