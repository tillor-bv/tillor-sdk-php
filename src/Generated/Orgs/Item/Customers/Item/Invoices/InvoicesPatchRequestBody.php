<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\Date;

class InvoicesPatchRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $autoGenerateUtilityInvoicesDayOfMonth Day of the month (1-31) on which utility invoices will be automatically generated and sent. If 31 is chosen and the month is shorter, invoices are sent on the last day.
    */
    private ?float $autoGenerateUtilityInvoicesDayOfMonth = null;
    
    /**
     * @var float|null $autoGenerateUtilityInvoicesMinimumAmount Minimum outstanding utility amount required before an invoice is automatically generated. Leave empty to invoice any outstanding amount.
    */
    private ?float $autoGenerateUtilityInvoicesMinimumAmount = null;
    
    /**
     * @var bool|null $excludeFromAutomatedReminders When true, automations do not send overdue-invoice reminders to this customer. Manual reminders still work.
    */
    private ?bool $excludeFromAutomatedReminders = null;
    
    /**
     * @var Date|null $excludeFromAutomatedRemindersUntil Last calendar day this customer stays out of automated reminders, in the organization timezone. Empty means the exclusion has no end date.
    */
    private ?Date $excludeFromAutomatedRemindersUntil = null;
    
    /**
     * @var string|null $peppolRecipientId The peppolRecipientId property
    */
    private ?string $peppolRecipientId = null;
    
    /**
     * @var string|null $utilityBillMandateId The utilityBillMandateId property
    */
    private ?string $utilityBillMandateId = null;
    
    /**
     * Instantiates a new InvoicesPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesPatchRequestBody {
        return new InvoicesPatchRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoGenerateUtilityInvoicesDayOfMonth property value. Day of the month (1-31) on which utility invoices will be automatically generated and sent. If 31 is chosen and the month is shorter, invoices are sent on the last day.
     * @return float|null
    */
    public function getAutoGenerateUtilityInvoicesDayOfMonth(): ?float {
        return $this->autoGenerateUtilityInvoicesDayOfMonth;
    }

    /**
     * Gets the autoGenerateUtilityInvoicesMinimumAmount property value. Minimum outstanding utility amount required before an invoice is automatically generated. Leave empty to invoice any outstanding amount.
     * @return float|null
    */
    public function getAutoGenerateUtilityInvoicesMinimumAmount(): ?float {
        return $this->autoGenerateUtilityInvoicesMinimumAmount;
    }

    /**
     * Gets the excludeFromAutomatedReminders property value. When true, automations do not send overdue-invoice reminders to this customer. Manual reminders still work.
     * @return bool|null
    */
    public function getExcludeFromAutomatedReminders(): ?bool {
        return $this->excludeFromAutomatedReminders;
    }

    /**
     * Gets the excludeFromAutomatedRemindersUntil property value. Last calendar day this customer stays out of automated reminders, in the organization timezone. Empty means the exclusion has no end date.
     * @return Date|null
    */
    public function getExcludeFromAutomatedRemindersUntil(): ?Date {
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
            'excludeFromAutomatedReminders' => fn(ParseNode $n) => $o->setExcludeFromAutomatedReminders($n->getBooleanValue()),
            'excludeFromAutomatedRemindersUntil' => fn(ParseNode $n) => $o->setExcludeFromAutomatedRemindersUntil($n->getDateValue()),
            'peppolRecipientId' => fn(ParseNode $n) => $o->setPeppolRecipientId($n->getStringValue()),
            'utilityBillMandateId' => fn(ParseNode $n) => $o->setUtilityBillMandateId($n->getStringValue()),
        ];
    }

    /**
     * Gets the peppolRecipientId property value. The peppolRecipientId property
     * @return string|null
    */
    public function getPeppolRecipientId(): ?string {
        return $this->peppolRecipientId;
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
        $writer->writeBooleanValue('excludeFromAutomatedReminders', $this->getExcludeFromAutomatedReminders());
        $writer->writeDateValue('excludeFromAutomatedRemindersUntil', $this->getExcludeFromAutomatedRemindersUntil());
        $writer->writeStringValue('peppolRecipientId', $this->getPeppolRecipientId());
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
     * Sets the autoGenerateUtilityInvoicesDayOfMonth property value. Day of the month (1-31) on which utility invoices will be automatically generated and sent. If 31 is chosen and the month is shorter, invoices are sent on the last day.
     * @param float|null $value Value to set for the autoGenerateUtilityInvoicesDayOfMonth property.
    */
    public function setAutoGenerateUtilityInvoicesDayOfMonth(?float $value): void {
        $this->autoGenerateUtilityInvoicesDayOfMonth = $value;
    }

    /**
     * Sets the autoGenerateUtilityInvoicesMinimumAmount property value. Minimum outstanding utility amount required before an invoice is automatically generated. Leave empty to invoice any outstanding amount.
     * @param float|null $value Value to set for the autoGenerateUtilityInvoicesMinimumAmount property.
    */
    public function setAutoGenerateUtilityInvoicesMinimumAmount(?float $value): void {
        $this->autoGenerateUtilityInvoicesMinimumAmount = $value;
    }

    /**
     * Sets the excludeFromAutomatedReminders property value. When true, automations do not send overdue-invoice reminders to this customer. Manual reminders still work.
     * @param bool|null $value Value to set for the excludeFromAutomatedReminders property.
    */
    public function setExcludeFromAutomatedReminders(?bool $value): void {
        $this->excludeFromAutomatedReminders = $value;
    }

    /**
     * Sets the excludeFromAutomatedRemindersUntil property value. Last calendar day this customer stays out of automated reminders, in the organization timezone. Empty means the exclusion has no end date.
     * @param Date|null $value Value to set for the excludeFromAutomatedRemindersUntil property.
    */
    public function setExcludeFromAutomatedRemindersUntil(?Date $value): void {
        $this->excludeFromAutomatedRemindersUntil = $value;
    }

    /**
     * Sets the peppolRecipientId property value. The peppolRecipientId property
     * @param string|null $value Value to set for the peppolRecipientId property.
    */
    public function setPeppolRecipientId(?string $value): void {
        $this->peppolRecipientId = $value;
    }

    /**
     * Sets the utilityBillMandateId property value. The utilityBillMandateId property
     * @param string|null $value Value to set for the utilityBillMandateId property.
    */
    public function setUtilityBillMandateId(?string $value): void {
        $this->utilityBillMandateId = $value;
    }

}
