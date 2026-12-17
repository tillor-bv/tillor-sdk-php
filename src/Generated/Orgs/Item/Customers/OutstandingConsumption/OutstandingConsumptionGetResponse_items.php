<?php

namespace Tillor\Generated\Orgs\Item\Customers\OutstandingConsumption;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\CustomerConsumptionSummary;

class OutstandingConsumptionGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $autoBillDayOfMonth The autoBillDayOfMonth property
    */
    private ?float $autoBillDayOfMonth = null;
    
    /**
     * @var bool|null $autoBillEnabled The autoBillEnabled property
    */
    private ?bool $autoBillEnabled = null;
    
    /**
     * @var OutstandingConsumptionGetResponse_items_customer|null $customer The customer property
    */
    private ?OutstandingConsumptionGetResponse_items_customer $customer = null;
    
    /**
     * @var DateTime|null $lastUtilityInvoiceDate The lastUtilityInvoiceDate property
    */
    private ?DateTime $lastUtilityInvoiceDate = null;
    
    /**
     * @var CustomerConsumptionSummary|null $summary The summary property
    */
    private ?CustomerConsumptionSummary $summary = null;
    
    /**
     * @var string|null $utilityBillMandateId The utilityBillMandateId property
    */
    private ?string $utilityBillMandateId = null;
    
    /**
     * Instantiates a new OutstandingConsumptionGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OutstandingConsumptionGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OutstandingConsumptionGetResponse_items {
        return new OutstandingConsumptionGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoBillDayOfMonth property value. The autoBillDayOfMonth property
     * @return float|null
    */
    public function getAutoBillDayOfMonth(): ?float {
        return $this->autoBillDayOfMonth;
    }

    /**
     * Gets the autoBillEnabled property value. The autoBillEnabled property
     * @return bool|null
    */
    public function getAutoBillEnabled(): ?bool {
        return $this->autoBillEnabled;
    }

    /**
     * Gets the customer property value. The customer property
     * @return OutstandingConsumptionGetResponse_items_customer|null
    */
    public function getCustomer(): ?OutstandingConsumptionGetResponse_items_customer {
        return $this->customer;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoBillDayOfMonth' => fn(ParseNode $n) => $o->setAutoBillDayOfMonth($n->getFloatValue()),
            'autoBillEnabled' => fn(ParseNode $n) => $o->setAutoBillEnabled($n->getBooleanValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([OutstandingConsumptionGetResponse_items_customer::class, 'createFromDiscriminatorValue'])),
            'lastUtilityInvoiceDate' => fn(ParseNode $n) => $o->setLastUtilityInvoiceDate($n->getDateTimeValue()),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getObjectValue([CustomerConsumptionSummary::class, 'createFromDiscriminatorValue'])),
            'utilityBillMandateId' => fn(ParseNode $n) => $o->setUtilityBillMandateId($n->getStringValue()),
        ];
    }

    /**
     * Gets the lastUtilityInvoiceDate property value. The lastUtilityInvoiceDate property
     * @return DateTime|null
    */
    public function getLastUtilityInvoiceDate(): ?DateTime {
        return $this->lastUtilityInvoiceDate;
    }

    /**
     * Gets the summary property value. The summary property
     * @return CustomerConsumptionSummary|null
    */
    public function getSummary(): ?CustomerConsumptionSummary {
        return $this->summary;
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
        $writer->writeFloatValue('autoBillDayOfMonth', $this->getAutoBillDayOfMonth());
        $writer->writeBooleanValue('autoBillEnabled', $this->getAutoBillEnabled());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeDateTimeValue('lastUtilityInvoiceDate', $this->getLastUtilityInvoiceDate());
        $writer->writeObjectValue('summary', $this->getSummary());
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
     * Sets the autoBillDayOfMonth property value. The autoBillDayOfMonth property
     * @param float|null $value Value to set for the autoBillDayOfMonth property.
    */
    public function setAutoBillDayOfMonth(?float $value): void {
        $this->autoBillDayOfMonth = $value;
    }

    /**
     * Sets the autoBillEnabled property value. The autoBillEnabled property
     * @param bool|null $value Value to set for the autoBillEnabled property.
    */
    public function setAutoBillEnabled(?bool $value): void {
        $this->autoBillEnabled = $value;
    }

    /**
     * Sets the customer property value. The customer property
     * @param OutstandingConsumptionGetResponse_items_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?OutstandingConsumptionGetResponse_items_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the lastUtilityInvoiceDate property value. The lastUtilityInvoiceDate property
     * @param DateTime|null $value Value to set for the lastUtilityInvoiceDate property.
    */
    public function setLastUtilityInvoiceDate(?DateTime $value): void {
        $this->lastUtilityInvoiceDate = $value;
    }

    /**
     * Sets the summary property value. The summary property
     * @param CustomerConsumptionSummary|null $value Value to set for the summary property.
    */
    public function setSummary(?CustomerConsumptionSummary $value): void {
        $this->summary = $value;
    }

    /**
     * Sets the utilityBillMandateId property value. The utilityBillMandateId property
     * @param string|null $value Value to set for the utilityBillMandateId property.
    */
    public function setUtilityBillMandateId(?string $value): void {
        $this->utilityBillMandateId = $value;
    }

}
