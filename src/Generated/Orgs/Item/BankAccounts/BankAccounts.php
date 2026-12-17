<?php

namespace Tillor\Generated\Orgs\Item\BankAccounts;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BankAccounts implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var BankAccounts_balance|null $balance The balance property
    */
    private ?BankAccounts_balance $balance = null;
    
    /**
     * @var BankAccounts_bank|null $bank The bank property
    */
    private ?BankAccounts_bank $bank = null;
    
    /**
     * @var BankAccounts_connection|null $connection The connection property
    */
    private ?BankAccounts_connection $connection = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $iban The iban property
    */
    private ?string $iban = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastImportedAt The lastImportedAt property
    */
    private ?DateTime $lastImportedAt = null;
    
    /**
     * @var DateTime|null $latestValueDate The latestValueDate property
    */
    private ?DateTime $latestValueDate = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $transactionCount The transactionCount property
    */
    private ?float $transactionCount = null;
    
    /**
     * Instantiates a new BankAccounts and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BankAccounts
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BankAccounts {
        return new BankAccounts();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the balance property value. The balance property
     * @return BankAccounts_balance|null
    */
    public function getBalance(): ?BankAccounts_balance {
        return $this->balance;
    }

    /**
     * Gets the bank property value. The bank property
     * @return BankAccounts_bank|null
    */
    public function getBank(): ?BankAccounts_bank {
        return $this->bank;
    }

    /**
     * Gets the connection property value. The connection property
     * @return BankAccounts_connection|null
    */
    public function getConnection(): ?BankAccounts_connection {
        return $this->connection;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'balance' => fn(ParseNode $n) => $o->setBalance($n->getObjectValue([BankAccounts_balance::class, 'createFromDiscriminatorValue'])),
            'bank' => fn(ParseNode $n) => $o->setBank($n->getObjectValue([BankAccounts_bank::class, 'createFromDiscriminatorValue'])),
            'connection' => fn(ParseNode $n) => $o->setConnection($n->getObjectValue([BankAccounts_connection::class, 'createFromDiscriminatorValue'])),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'iban' => fn(ParseNode $n) => $o->setIban($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastImportedAt' => fn(ParseNode $n) => $o->setLastImportedAt($n->getDateTimeValue()),
            'latestValueDate' => fn(ParseNode $n) => $o->setLatestValueDate($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'transactionCount' => fn(ParseNode $n) => $o->setTransactionCount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the iban property value. The iban property
     * @return string|null
    */
    public function getIban(): ?string {
        return $this->iban;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastImportedAt property value. The lastImportedAt property
     * @return DateTime|null
    */
    public function getLastImportedAt(): ?DateTime {
        return $this->lastImportedAt;
    }

    /**
     * Gets the latestValueDate property value. The latestValueDate property
     * @return DateTime|null
    */
    public function getLatestValueDate(): ?DateTime {
        return $this->latestValueDate;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the transactionCount property value. The transactionCount property
     * @return float|null
    */
    public function getTransactionCount(): ?float {
        return $this->transactionCount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('balance', $this->getBalance());
        $writer->writeObjectValue('bank', $this->getBank());
        $writer->writeObjectValue('connection', $this->getConnection());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('iban', $this->getIban());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastImportedAt', $this->getLastImportedAt());
        $writer->writeDateTimeValue('latestValueDate', $this->getLatestValueDate());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('transactionCount', $this->getTransactionCount());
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
     * Sets the balance property value. The balance property
     * @param BankAccounts_balance|null $value Value to set for the balance property.
    */
    public function setBalance(?BankAccounts_balance $value): void {
        $this->balance = $value;
    }

    /**
     * Sets the bank property value. The bank property
     * @param BankAccounts_bank|null $value Value to set for the bank property.
    */
    public function setBank(?BankAccounts_bank $value): void {
        $this->bank = $value;
    }

    /**
     * Sets the connection property value. The connection property
     * @param BankAccounts_connection|null $value Value to set for the connection property.
    */
    public function setConnection(?BankAccounts_connection $value): void {
        $this->connection = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the iban property value. The iban property
     * @param string|null $value Value to set for the iban property.
    */
    public function setIban(?string $value): void {
        $this->iban = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastImportedAt property value. The lastImportedAt property
     * @param DateTime|null $value Value to set for the lastImportedAt property.
    */
    public function setLastImportedAt(?DateTime $value): void {
        $this->lastImportedAt = $value;
    }

    /**
     * Sets the latestValueDate property value. The latestValueDate property
     * @param DateTime|null $value Value to set for the latestValueDate property.
    */
    public function setLatestValueDate(?DateTime $value): void {
        $this->latestValueDate = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the transactionCount property value. The transactionCount property
     * @param float|null $value Value to set for the transactionCount property.
    */
    public function setTransactionCount(?float $value): void {
        $this->transactionCount = $value;
    }

}
