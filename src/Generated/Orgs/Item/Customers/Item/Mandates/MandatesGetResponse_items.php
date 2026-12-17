<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Mandates;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\AuditLog;
use Tillor\Generated\Models\EventLog;
use Tillor\Generated\Models\Invoice;
use Tillor\Generated\Models\Payment;

class MandatesGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var MandatesGetResponse_items_agreement|null $agreement Only in the response when the request has `include=agreement`.
    */
    private ?MandatesGetResponse_items_agreement $agreement = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var MandatesGetResponse_items_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?MandatesGetResponse_items_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var array<MandatesGetResponse_items_customerInvoicingSettings>|null $customerInvoicingSettings Only in the response when the request has `include=customerInvoicingSettings`.
    */
    private ?array $customerInvoicingSettings = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<Invoice>|null $invoices Only in the response when the request has `include=invoices`.
    */
    private ?array $invoices = null;
    
    /**
     * @var DateTime|null $lastUsedAt The lastUsedAt property
    */
    private ?DateTime $lastUsedAt = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var float|null $maximumAmount The maximumAmount property
    */
    private ?float $maximumAmount = null;
    
    /**
     * @var MandatesGetResponse_items_paymentMethod|null $paymentMethod The paymentMethod property
    */
    private ?MandatesGetResponse_items_paymentMethod $paymentMethod = null;
    
    /**
     * @var array<Payment>|null $payments Only in the response when the request has `include=payments`.
    */
    private ?array $payments = null;
    
    /**
     * @var MandatesGetResponse_items_provider|null $provider The provider property
    */
    private ?MandatesGetResponse_items_provider $provider = null;
    
    /**
     * @var MandatesGetResponse_items_setupPayment|null $setupPayment Only in the response when the request has `include=setupPayment`.
    */
    private ?MandatesGetResponse_items_setupPayment $setupPayment = null;
    
    /**
     * @var string|null $setupPaymentId The setupPaymentId property
    */
    private ?string $setupPaymentId = null;
    
    /**
     * @var MandatesGetResponse_items_status|null $status The status property
    */
    private ?MandatesGetResponse_items_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new MandatesGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MandatesGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MandatesGetResponse_items {
        return new MandatesGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agreement property value. Only in the response when the request has `include=agreement`.
     * @return MandatesGetResponse_items_agreement|null
    */
    public function getAgreement(): ?MandatesGetResponse_items_agreement {
        return $this->agreement;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return MandatesGetResponse_items_customer|null
    */
    public function getCustomer(): ?MandatesGetResponse_items_customer {
        return $this->customer;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the customerInvoicingSettings property value. Only in the response when the request has `include=customerInvoicingSettings`.
     * @return array<MandatesGetResponse_items_customerInvoicingSettings>|null
    */
    public function getCustomerInvoicingSettings(): ?array {
        return $this->customerInvoicingSettings;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * Gets the expiresAt property value. The expiresAt property
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agreement' => fn(ParseNode $n) => $o->setAgreement($n->getObjectValue([MandatesGetResponse_items_agreement::class, 'createFromDiscriminatorValue'])),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([MandatesGetResponse_items_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'customerInvoicingSettings' => fn(ParseNode $n) => $o->setCustomerInvoicingSettings($n->getCollectionOfObjectValues([MandatesGetResponse_items_customerInvoicingSettings::class, 'createFromDiscriminatorValue'])),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoices' => fn(ParseNode $n) => $o->setInvoices($n->getCollectionOfObjectValues([Invoice::class, 'createFromDiscriminatorValue'])),
            'lastUsedAt' => fn(ParseNode $n) => $o->setLastUsedAt($n->getDateTimeValue()),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'maximumAmount' => fn(ParseNode $n) => $o->setMaximumAmount($n->getFloatValue()),
            'paymentMethod' => fn(ParseNode $n) => $o->setPaymentMethod($n->getEnumValue(MandatesGetResponse_items_paymentMethod::class)),
            'payments' => fn(ParseNode $n) => $o->setPayments($n->getCollectionOfObjectValues([Payment::class, 'createFromDiscriminatorValue'])),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(MandatesGetResponse_items_provider::class)),
            'setupPayment' => fn(ParseNode $n) => $o->setSetupPayment($n->getObjectValue([MandatesGetResponse_items_setupPayment::class, 'createFromDiscriminatorValue'])),
            'setupPaymentId' => fn(ParseNode $n) => $o->setSetupPaymentId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(MandatesGetResponse_items_status::class)),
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
     * Gets the invoices property value. Only in the response when the request has `include=invoices`.
     * @return array<Invoice>|null
    */
    public function getInvoices(): ?array {
        return $this->invoices;
    }

    /**
     * Gets the lastUsedAt property value. The lastUsedAt property
     * @return DateTime|null
    */
    public function getLastUsedAt(): ?DateTime {
        return $this->lastUsedAt;
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return string|null
    */
    public function getMandateId(): ?string {
        return $this->mandateId;
    }

    /**
     * Gets the maximumAmount property value. The maximumAmount property
     * @return float|null
    */
    public function getMaximumAmount(): ?float {
        return $this->maximumAmount;
    }

    /**
     * Gets the paymentMethod property value. The paymentMethod property
     * @return MandatesGetResponse_items_paymentMethod|null
    */
    public function getPaymentMethod(): ?MandatesGetResponse_items_paymentMethod {
        return $this->paymentMethod;
    }

    /**
     * Gets the payments property value. Only in the response when the request has `include=payments`.
     * @return array<Payment>|null
    */
    public function getPayments(): ?array {
        return $this->payments;
    }

    /**
     * Gets the provider property value. The provider property
     * @return MandatesGetResponse_items_provider|null
    */
    public function getProvider(): ?MandatesGetResponse_items_provider {
        return $this->provider;
    }

    /**
     * Gets the setupPayment property value. Only in the response when the request has `include=setupPayment`.
     * @return MandatesGetResponse_items_setupPayment|null
    */
    public function getSetupPayment(): ?MandatesGetResponse_items_setupPayment {
        return $this->setupPayment;
    }

    /**
     * Gets the setupPaymentId property value. The setupPaymentId property
     * @return string|null
    */
    public function getSetupPaymentId(): ?string {
        return $this->setupPaymentId;
    }

    /**
     * Gets the status property value. The status property
     * @return MandatesGetResponse_items_status|null
    */
    public function getStatus(): ?MandatesGetResponse_items_status {
        return $this->status;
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
        $writer->writeObjectValue('agreement', $this->getAgreement());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeCollectionOfObjectValues('customerInvoicingSettings', $this->getCustomerInvoicingSettings());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('invoices', $this->getInvoices());
        $writer->writeDateTimeValue('lastUsedAt', $this->getLastUsedAt());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeFloatValue('maximumAmount', $this->getMaximumAmount());
        $writer->writeEnumValue('paymentMethod', $this->getPaymentMethod());
        $writer->writeCollectionOfObjectValues('payments', $this->getPayments());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeObjectValue('setupPayment', $this->getSetupPayment());
        $writer->writeStringValue('setupPaymentId', $this->getSetupPaymentId());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the agreement property value. Only in the response when the request has `include=agreement`.
     * @param MandatesGetResponse_items_agreement|null $value Value to set for the agreement property.
    */
    public function setAgreement(?MandatesGetResponse_items_agreement $value): void {
        $this->agreement = $value;
    }

    /**
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param MandatesGetResponse_items_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?MandatesGetResponse_items_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the customerInvoicingSettings property value. Only in the response when the request has `include=customerInvoicingSettings`.
     * @param array<MandatesGetResponse_items_customerInvoicingSettings>|null $value Value to set for the customerInvoicingSettings property.
    */
    public function setCustomerInvoicingSettings(?array $value): void {
        $this->customerInvoicingSettings = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the expiresAt property value. The expiresAt property
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoices property value. Only in the response when the request has `include=invoices`.
     * @param array<Invoice>|null $value Value to set for the invoices property.
    */
    public function setInvoices(?array $value): void {
        $this->invoices = $value;
    }

    /**
     * Sets the lastUsedAt property value. The lastUsedAt property
     * @param DateTime|null $value Value to set for the lastUsedAt property.
    */
    public function setLastUsedAt(?DateTime $value): void {
        $this->lastUsedAt = $value;
    }

    /**
     * Sets the mandateId property value. The mandateId property
     * @param string|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?string $value): void {
        $this->mandateId = $value;
    }

    /**
     * Sets the maximumAmount property value. The maximumAmount property
     * @param float|null $value Value to set for the maximumAmount property.
    */
    public function setMaximumAmount(?float $value): void {
        $this->maximumAmount = $value;
    }

    /**
     * Sets the paymentMethod property value. The paymentMethod property
     * @param MandatesGetResponse_items_paymentMethod|null $value Value to set for the paymentMethod property.
    */
    public function setPaymentMethod(?MandatesGetResponse_items_paymentMethod $value): void {
        $this->paymentMethod = $value;
    }

    /**
     * Sets the payments property value. Only in the response when the request has `include=payments`.
     * @param array<Payment>|null $value Value to set for the payments property.
    */
    public function setPayments(?array $value): void {
        $this->payments = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param MandatesGetResponse_items_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?MandatesGetResponse_items_provider $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the setupPayment property value. Only in the response when the request has `include=setupPayment`.
     * @param MandatesGetResponse_items_setupPayment|null $value Value to set for the setupPayment property.
    */
    public function setSetupPayment(?MandatesGetResponse_items_setupPayment $value): void {
        $this->setupPayment = $value;
    }

    /**
     * Sets the setupPaymentId property value. The setupPaymentId property
     * @param string|null $value Value to set for the setupPaymentId property.
    */
    public function setSetupPaymentId(?string $value): void {
        $this->setupPaymentId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param MandatesGetResponse_items_status|null $value Value to set for the status property.
    */
    public function setStatus(?MandatesGetResponse_items_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
