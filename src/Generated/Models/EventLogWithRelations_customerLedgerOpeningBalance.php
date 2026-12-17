<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=customerLedgerOpeningBalance`.
*/
class EventLogWithRelations_customerLedgerOpeningBalance implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var DateTime|null $asOfDate The asOfDate property
    */
    private ?DateTime $asOfDate = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var float|null $ledger The ledger property
    */
    private ?float $ledger = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var string|null $reference The reference property
    */
    private ?string $reference = null;
    
    /**
     * @var EventLogWithRelations_customerLedgerOpeningBalance_source|null $source The source property
    */
    private ?EventLogWithRelations_customerLedgerOpeningBalance_source $source = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new EventLogWithRelations_customerLedgerOpeningBalance and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_customerLedgerOpeningBalance
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_customerLedgerOpeningBalance {
        return new EventLogWithRelations_customerLedgerOpeningBalance();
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
     * @return DateTime|null
    */
    public function getAsOfDate(): ?DateTime {
        return $this->asOfDate;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'asOfDate' => fn(ParseNode $n) => $o->setAsOfDate($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'ledger' => fn(ParseNode $n) => $o->setLedger($n->getFloatValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'reference' => fn(ParseNode $n) => $o->setReference($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(EventLogWithRelations_customerLedgerOpeningBalance_source::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the ledger property value. The ledger property
     * @return float|null
    */
    public function getLedger(): ?float {
        return $this->ledger;
    }

    /**
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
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
     * Gets the source property value. The source property
     * @return EventLogWithRelations_customerLedgerOpeningBalance_source|null
    */
    public function getSource(): ?EventLogWithRelations_customerLedgerOpeningBalance_source {
        return $this->source;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeDateTimeValue('asOfDate', $this->getAsOfDate());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeFloatValue('ledger', $this->getLedger());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeStringValue('reference', $this->getReference());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * @param DateTime|null $value Value to set for the asOfDate property.
    */
    public function setAsOfDate(?DateTime $value): void {
        $this->asOfDate = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the ledger property value. The ledger property
     * @param float|null $value Value to set for the ledger property.
    */
    public function setLedger(?float $value): void {
        $this->ledger = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the reference property value. The reference property
     * @param string|null $value Value to set for the reference property.
    */
    public function setReference(?string $value): void {
        $this->reference = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param EventLogWithRelations_customerLedgerOpeningBalance_source|null $value Value to set for the source property.
    */
    public function setSource(?EventLogWithRelations_customerLedgerOpeningBalance_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
