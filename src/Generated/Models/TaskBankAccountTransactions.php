<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskBankAccountTransactions implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $counterpartName The counterpartName property
    */
    private ?string $counterpartName = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $remittanceInformation The remittanceInformation property
    */
    private ?string $remittanceInformation = null;
    
    /**
     * @var DateTime|null $valueDate The valueDate property
    */
    private ?DateTime $valueDate = null;
    
    /**
     * Instantiates a new TaskBankAccountTransactions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskBankAccountTransactions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskBankAccountTransactions {
        return new TaskBankAccountTransactions();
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
     * Gets the counterpartName property value. The counterpartName property
     * @return string|null
    */
    public function getCounterpartName(): ?string {
        return $this->counterpartName;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'counterpartName' => fn(ParseNode $n) => $o->setCounterpartName($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'remittanceInformation' => fn(ParseNode $n) => $o->setRemittanceInformation($n->getStringValue()),
            'valueDate' => fn(ParseNode $n) => $o->setValueDate($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the remittanceInformation property value. The remittanceInformation property
     * @return string|null
    */
    public function getRemittanceInformation(): ?string {
        return $this->remittanceInformation;
    }

    /**
     * Gets the valueDate property value. The valueDate property
     * @return DateTime|null
    */
    public function getValueDate(): ?DateTime {
        return $this->valueDate;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('counterpartName', $this->getCounterpartName());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('remittanceInformation', $this->getRemittanceInformation());
        $writer->writeDateTimeValue('valueDate', $this->getValueDate());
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
     * Sets the counterpartName property value. The counterpartName property
     * @param string|null $value Value to set for the counterpartName property.
    */
    public function setCounterpartName(?string $value): void {
        $this->counterpartName = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the remittanceInformation property value. The remittanceInformation property
     * @param string|null $value Value to set for the remittanceInformation property.
    */
    public function setRemittanceInformation(?string $value): void {
        $this->remittanceInformation = $value;
    }

    /**
     * Sets the valueDate property value. The valueDate property
     * @param DateTime|null $value Value to set for the valueDate property.
    */
    public function setValueDate(?DateTime $value): void {
        $this->valueDate = $value;
    }

}
