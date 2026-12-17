<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=customerInvoicingSettings`.
*/
class EventLogWithRelations_customerInvoicingSettings implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $autoGenerateUtilityInvoicesDayOfMonth The autoGenerateUtilityInvoicesDayOfMonth property
    */
    private ?float $autoGenerateUtilityInvoicesDayOfMonth = null;
    
    /**
     * @var float|null $autoGenerateUtilityInvoicesMinimumAmount The autoGenerateUtilityInvoicesMinimumAmount property
    */
    private ?float $autoGenerateUtilityInvoicesMinimumAmount = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var bool|null $excludeFromAutomatedReminders The excludeFromAutomatedReminders property
    */
    private ?bool $excludeFromAutomatedReminders = null;
    
    /**
     * @var DateTime|null $excludeFromAutomatedRemindersUntil The excludeFromAutomatedRemindersUntil property
    */
    private ?DateTime $excludeFromAutomatedRemindersUntil = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $peppolRecipientId The peppolRecipientId property
    */
    private ?string $peppolRecipientId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $utilityBillMandateId The utilityBillMandateId property
    */
    private ?string $utilityBillMandateId = null;
    
    /**
     * Instantiates a new EventLogWithRelations_customerInvoicingSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_customerInvoicingSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_customerInvoicingSettings {
        return new EventLogWithRelations_customerInvoicingSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoGenerateUtilityInvoicesDayOfMonth property value. The autoGenerateUtilityInvoicesDayOfMonth property
     * @return float|null
    */
    public function getAutoGenerateUtilityInvoicesDayOfMonth(): ?float {
        return $this->autoGenerateUtilityInvoicesDayOfMonth;
    }

    /**
     * Gets the autoGenerateUtilityInvoicesMinimumAmount property value. The autoGenerateUtilityInvoicesMinimumAmount property
     * @return float|null
    */
    public function getAutoGenerateUtilityInvoicesMinimumAmount(): ?float {
        return $this->autoGenerateUtilityInvoicesMinimumAmount;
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
     * Gets the excludeFromAutomatedReminders property value. The excludeFromAutomatedReminders property
     * @return bool|null
    */
    public function getExcludeFromAutomatedReminders(): ?bool {
        return $this->excludeFromAutomatedReminders;
    }

    /**
     * Gets the excludeFromAutomatedRemindersUntil property value. The excludeFromAutomatedRemindersUntil property
     * @return DateTime|null
    */
    public function getExcludeFromAutomatedRemindersUntil(): ?DateTime {
        return $this->excludeFromAutomatedRemindersUntil;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoGenerateUtilityInvoicesDayOfMonth' => fn(ParseNode $n) => $o->setAutoGenerateUtilityInvoicesDayOfMonth($n->getFloatValue()),
            'autoGenerateUtilityInvoicesMinimumAmount' => fn(ParseNode $n) => $o->setAutoGenerateUtilityInvoicesMinimumAmount($n->getFloatValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'excludeFromAutomatedReminders' => fn(ParseNode $n) => $o->setExcludeFromAutomatedReminders($n->getBooleanValue()),
            'excludeFromAutomatedRemindersUntil' => fn(ParseNode $n) => $o->setExcludeFromAutomatedRemindersUntil($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'peppolRecipientId' => fn(ParseNode $n) => $o->setPeppolRecipientId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'utilityBillMandateId' => fn(ParseNode $n) => $o->setUtilityBillMandateId($n->getStringValue()),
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
     * Gets the peppolRecipientId property value. The peppolRecipientId property
     * @return string|null
    */
    public function getPeppolRecipientId(): ?string {
        return $this->peppolRecipientId;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the utilityBillMandateId property value. The utilityBillMandateId property
     * @return string|null
    */
    public function getUtilityBillMandateId(): ?string {
        return $this->utilityBillMandateId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('autoGenerateUtilityInvoicesDayOfMonth', $this->getAutoGenerateUtilityInvoicesDayOfMonth());
        $writer->writeFloatValue('autoGenerateUtilityInvoicesMinimumAmount', $this->getAutoGenerateUtilityInvoicesMinimumAmount());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeBooleanValue('excludeFromAutomatedReminders', $this->getExcludeFromAutomatedReminders());
        $writer->writeDateTimeValue('excludeFromAutomatedRemindersUntil', $this->getExcludeFromAutomatedRemindersUntil());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('peppolRecipientId', $this->getPeppolRecipientId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('utilityBillMandateId', $this->getUtilityBillMandateId());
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
     * Sets the autoGenerateUtilityInvoicesDayOfMonth property value. The autoGenerateUtilityInvoicesDayOfMonth property
     * @param float|null $value Value to set for the autoGenerateUtilityInvoicesDayOfMonth property.
    */
    public function setAutoGenerateUtilityInvoicesDayOfMonth(?float $value): void {
        $this->autoGenerateUtilityInvoicesDayOfMonth = $value;
    }

    /**
     * Sets the autoGenerateUtilityInvoicesMinimumAmount property value. The autoGenerateUtilityInvoicesMinimumAmount property
     * @param float|null $value Value to set for the autoGenerateUtilityInvoicesMinimumAmount property.
    */
    public function setAutoGenerateUtilityInvoicesMinimumAmount(?float $value): void {
        $this->autoGenerateUtilityInvoicesMinimumAmount = $value;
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
     * Sets the excludeFromAutomatedReminders property value. The excludeFromAutomatedReminders property
     * @param bool|null $value Value to set for the excludeFromAutomatedReminders property.
    */
    public function setExcludeFromAutomatedReminders(?bool $value): void {
        $this->excludeFromAutomatedReminders = $value;
    }

    /**
     * Sets the excludeFromAutomatedRemindersUntil property value. The excludeFromAutomatedRemindersUntil property
     * @param DateTime|null $value Value to set for the excludeFromAutomatedRemindersUntil property.
    */
    public function setExcludeFromAutomatedRemindersUntil(?DateTime $value): void {
        $this->excludeFromAutomatedRemindersUntil = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the peppolRecipientId property value. The peppolRecipientId property
     * @param string|null $value Value to set for the peppolRecipientId property.
    */
    public function setPeppolRecipientId(?string $value): void {
        $this->peppolRecipientId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the utilityBillMandateId property value. The utilityBillMandateId property
     * @param string|null $value Value to set for the utilityBillMandateId property.
    */
    public function setUtilityBillMandateId(?string $value): void {
        $this->utilityBillMandateId = $value;
    }

}
