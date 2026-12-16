<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoicesPatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InvoicesPatchRequestBody_autoGenerateUtilityInvoicesDayOfMonth|null $autoGenerateUtilityInvoicesDayOfMonth Day of the month (1-31) on which utility invoices will be automatically generated and sent. If 31 is chosen and the month is shorter, invoices are sent on the last day.
    */
    private ?InvoicesPatchRequestBody_autoGenerateUtilityInvoicesDayOfMonth $autoGenerateUtilityInvoicesDayOfMonth = null;
    
    /**
     * @var InvoicesPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount|null $autoGenerateUtilityInvoicesMinimumAmount Minimum outstanding utility amount required before an invoice is automatically generated. Leave empty to invoice any outstanding amount.
    */
    private ?InvoicesPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount $autoGenerateUtilityInvoicesMinimumAmount = null;
    
    /**
     * @var bool|null $excludeFromAutomatedReminders When true, automations do not send overdue-invoice reminders to this customer. Manual reminders still work.
    */
    private ?bool $excludeFromAutomatedReminders = null;
    
    /**
     * @var InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil|null $excludeFromAutomatedRemindersUntil Last calendar day this customer stays out of automated reminders, in the organization timezone. Empty means the exclusion has no end date.
    */
    private ?InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil $excludeFromAutomatedRemindersUntil = null;
    
    /**
     * @var string|null $peppolRecipientId The peppolRecipientId property
    */
    private ?string $peppolRecipientId = null;
    
    /**
     * @var InvoicesPatchRequestBody_utilityBillMandateId|null $utilityBillMandateId The utilityBillMandateId property
    */
    private ?InvoicesPatchRequestBody_utilityBillMandateId $utilityBillMandateId = null;
    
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
     * @return InvoicesPatchRequestBody_autoGenerateUtilityInvoicesDayOfMonth|null
    */
    public function getAutoGenerateUtilityInvoicesDayOfMonth(): ?InvoicesPatchRequestBody_autoGenerateUtilityInvoicesDayOfMonth {
        return $this->autoGenerateUtilityInvoicesDayOfMonth;
    }

    /**
     * Gets the autoGenerateUtilityInvoicesMinimumAmount property value. Minimum outstanding utility amount required before an invoice is automatically generated. Leave empty to invoice any outstanding amount.
     * @return InvoicesPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount|null
    */
    public function getAutoGenerateUtilityInvoicesMinimumAmount(): ?InvoicesPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount {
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
     * @return InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil|null
    */
    public function getExcludeFromAutomatedRemindersUntil(): ?InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil {
        return $this->excludeFromAutomatedRemindersUntil;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoGenerateUtilityInvoicesDayOfMonth' => fn(ParseNode $n) => $o->setAutoGenerateUtilityInvoicesDayOfMonth($n->getObjectValue([InvoicesPatchRequestBody_autoGenerateUtilityInvoicesDayOfMonth::class, 'createFromDiscriminatorValue'])),
            'autoGenerateUtilityInvoicesMinimumAmount' => fn(ParseNode $n) => $o->setAutoGenerateUtilityInvoicesMinimumAmount($n->getObjectValue([InvoicesPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount::class, 'createFromDiscriminatorValue'])),
            'excludeFromAutomatedReminders' => fn(ParseNode $n) => $o->setExcludeFromAutomatedReminders($n->getBooleanValue()),
            'excludeFromAutomatedRemindersUntil' => fn(ParseNode $n) => $o->setExcludeFromAutomatedRemindersUntil($n->getObjectValue([InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil::class, 'createFromDiscriminatorValue'])),
            'peppolRecipientId' => fn(ParseNode $n) => $o->setPeppolRecipientId($n->getStringValue()),
            'utilityBillMandateId' => fn(ParseNode $n) => $o->setUtilityBillMandateId($n->getObjectValue([InvoicesPatchRequestBody_utilityBillMandateId::class, 'createFromDiscriminatorValue'])),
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
     * @return InvoicesPatchRequestBody_utilityBillMandateId|null
    */
    public function getUtilityBillMandateId(): ?InvoicesPatchRequestBody_utilityBillMandateId {
        return $this->utilityBillMandateId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('autoGenerateUtilityInvoicesDayOfMonth', $this->getAutoGenerateUtilityInvoicesDayOfMonth());
        $writer->writeObjectValue('autoGenerateUtilityInvoicesMinimumAmount', $this->getAutoGenerateUtilityInvoicesMinimumAmount());
        $writer->writeBooleanValue('excludeFromAutomatedReminders', $this->getExcludeFromAutomatedReminders());
        $writer->writeObjectValue('excludeFromAutomatedRemindersUntil', $this->getExcludeFromAutomatedRemindersUntil());
        $writer->writeStringValue('peppolRecipientId', $this->getPeppolRecipientId());
        $writer->writeObjectValue('utilityBillMandateId', $this->getUtilityBillMandateId());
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
     * @param InvoicesPatchRequestBody_autoGenerateUtilityInvoicesDayOfMonth|null $value Value to set for the autoGenerateUtilityInvoicesDayOfMonth property.
    */
    public function setAutoGenerateUtilityInvoicesDayOfMonth(?InvoicesPatchRequestBody_autoGenerateUtilityInvoicesDayOfMonth $value): void {
        $this->autoGenerateUtilityInvoicesDayOfMonth = $value;
    }

    /**
     * Sets the autoGenerateUtilityInvoicesMinimumAmount property value. Minimum outstanding utility amount required before an invoice is automatically generated. Leave empty to invoice any outstanding amount.
     * @param InvoicesPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount|null $value Value to set for the autoGenerateUtilityInvoicesMinimumAmount property.
    */
    public function setAutoGenerateUtilityInvoicesMinimumAmount(?InvoicesPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount $value): void {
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
     * @param InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil|null $value Value to set for the excludeFromAutomatedRemindersUntil property.
    */
    public function setExcludeFromAutomatedRemindersUntil(?InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil $value): void {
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
     * @param InvoicesPatchRequestBody_utilityBillMandateId|null $value Value to set for the utilityBillMandateId property.
    */
    public function setUtilityBillMandateId(?InvoicesPatchRequestBody_utilityBillMandateId $value): void {
        $this->utilityBillMandateId = $value;
    }

}
