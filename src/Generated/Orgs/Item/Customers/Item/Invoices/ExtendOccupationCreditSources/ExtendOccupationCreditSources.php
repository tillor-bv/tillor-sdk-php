<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices\ExtendOccupationCreditSources;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ExtendOccupationCreditSources implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountPerUnitWithTax The amountPerUnitWithTax property
    */
    private ?float $amountPerUnitWithTax = null;
    
    /**
     * @var float|null $amountTotal The amountTotal property
    */
    private ?float $amountTotal = null;
    
    /**
     * @var ExtendOccupationCreditSources_billingPeriod|null $billingPeriod The billingPeriod property
    */
    private ?ExtendOccupationCreditSources_billingPeriod $billingPeriod = null;
    
    /**
     * @var float|null $creditedAmountTotal The creditedAmountTotal property
    */
    private ?float $creditedAmountTotal = null;
    
    /**
     * @var float|null $creditedQuantity The creditedQuantity property
    */
    private ?float $creditedQuantity = null;
    
    /**
     * @var ExtendOccupationCreditSources_description|null $description The description property
    */
    private ?ExtendOccupationCreditSources_description $description = null;
    
    /**
     * @var string|null $endDate The endDate property
    */
    private ?string $endDate = null;
    
    /**
     * @var DateTime|null $invoiceDate The invoiceDate property
    */
    private ?DateTime $invoiceDate = null;
    
    /**
     * @var string|null $invoiceDisplayId The invoiceDisplayId property
    */
    private ?string $invoiceDisplayId = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $invoiceItemId The invoiceItemId property
    */
    private ?string $invoiceItemId = null;
    
    /**
     * @var float|null $quantity The quantity property
    */
    private ?float $quantity = null;
    
    /**
     * @var float|null $remainingAmountTotal The remainingAmountTotal property
    */
    private ?float $remainingAmountTotal = null;
    
    /**
     * @var float|null $remainingQuantity The remainingQuantity property
    */
    private ?float $remainingQuantity = null;
    
    /**
     * @var string|null $startDate The startDate property
    */
    private ?string $startDate = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var ExtendOccupationCreditSources_taxRegime|null $taxRegime The taxRegime property
    */
    private ?ExtendOccupationCreditSources_taxRegime $taxRegime = null;
    
    /**
     * Instantiates a new ExtendOccupationCreditSources and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtendOccupationCreditSources
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtendOccupationCreditSources {
        return new ExtendOccupationCreditSources();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountPerUnitWithTax property value. The amountPerUnitWithTax property
     * @return float|null
    */
    public function getAmountPerUnitWithTax(): ?float {
        return $this->amountPerUnitWithTax;
    }

    /**
     * Gets the amountTotal property value. The amountTotal property
     * @return float|null
    */
    public function getAmountTotal(): ?float {
        return $this->amountTotal;
    }

    /**
     * Gets the billingPeriod property value. The billingPeriod property
     * @return ExtendOccupationCreditSources_billingPeriod|null
    */
    public function getBillingPeriod(): ?ExtendOccupationCreditSources_billingPeriod {
        return $this->billingPeriod;
    }

    /**
     * Gets the creditedAmountTotal property value. The creditedAmountTotal property
     * @return float|null
    */
    public function getCreditedAmountTotal(): ?float {
        return $this->creditedAmountTotal;
    }

    /**
     * Gets the creditedQuantity property value. The creditedQuantity property
     * @return float|null
    */
    public function getCreditedQuantity(): ?float {
        return $this->creditedQuantity;
    }

    /**
     * Gets the description property value. The description property
     * @return ExtendOccupationCreditSources_description|null
    */
    public function getDescription(): ?ExtendOccupationCreditSources_description {
        return $this->description;
    }

    /**
     * Gets the endDate property value. The endDate property
     * @return string|null
    */
    public function getEndDate(): ?string {
        return $this->endDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amountPerUnitWithTax' => fn(ParseNode $n) => $o->setAmountPerUnitWithTax($n->getFloatValue()),
            'amountTotal' => fn(ParseNode $n) => $o->setAmountTotal($n->getFloatValue()),
            'billingPeriod' => fn(ParseNode $n) => $o->setBillingPeriod($n->getObjectValue([ExtendOccupationCreditSources_billingPeriod::class, 'createFromDiscriminatorValue'])),
            'creditedAmountTotal' => fn(ParseNode $n) => $o->setCreditedAmountTotal($n->getFloatValue()),
            'creditedQuantity' => fn(ParseNode $n) => $o->setCreditedQuantity($n->getFloatValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([ExtendOccupationCreditSources_description::class, 'createFromDiscriminatorValue'])),
            'endDate' => fn(ParseNode $n) => $o->setEndDate($n->getStringValue()),
            'invoiceDate' => fn(ParseNode $n) => $o->setInvoiceDate($n->getDateTimeValue()),
            'invoiceDisplayId' => fn(ParseNode $n) => $o->setInvoiceDisplayId($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'invoiceItemId' => fn(ParseNode $n) => $o->setInvoiceItemId($n->getStringValue()),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getFloatValue()),
            'remainingAmountTotal' => fn(ParseNode $n) => $o->setRemainingAmountTotal($n->getFloatValue()),
            'remainingQuantity' => fn(ParseNode $n) => $o->setRemainingQuantity($n->getFloatValue()),
            'startDate' => fn(ParseNode $n) => $o->setStartDate($n->getStringValue()),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'taxRegime' => fn(ParseNode $n) => $o->setTaxRegime($n->getEnumValue(ExtendOccupationCreditSources_taxRegime::class)),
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
     * Gets the invoiceDisplayId property value. The invoiceDisplayId property
     * @return string|null
    */
    public function getInvoiceDisplayId(): ?string {
        return $this->invoiceDisplayId;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the invoiceItemId property value. The invoiceItemId property
     * @return string|null
    */
    public function getInvoiceItemId(): ?string {
        return $this->invoiceItemId;
    }

    /**
     * Gets the quantity property value. The quantity property
     * @return float|null
    */
    public function getQuantity(): ?float {
        return $this->quantity;
    }

    /**
     * Gets the remainingAmountTotal property value. The remainingAmountTotal property
     * @return float|null
    */
    public function getRemainingAmountTotal(): ?float {
        return $this->remainingAmountTotal;
    }

    /**
     * Gets the remainingQuantity property value. The remainingQuantity property
     * @return float|null
    */
    public function getRemainingQuantity(): ?float {
        return $this->remainingQuantity;
    }

    /**
     * Gets the startDate property value. The startDate property
     * @return string|null
    */
    public function getStartDate(): ?string {
        return $this->startDate;
    }

    /**
     * Gets the taxPercentage property value. The taxPercentage property
     * @return float|null
    */
    public function getTaxPercentage(): ?float {
        return $this->taxPercentage;
    }

    /**
     * Gets the taxRegime property value. The taxRegime property
     * @return ExtendOccupationCreditSources_taxRegime|null
    */
    public function getTaxRegime(): ?ExtendOccupationCreditSources_taxRegime {
        return $this->taxRegime;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amountPerUnitWithTax', $this->getAmountPerUnitWithTax());
        $writer->writeFloatValue('amountTotal', $this->getAmountTotal());
        $writer->writeObjectValue('billingPeriod', $this->getBillingPeriod());
        $writer->writeFloatValue('creditedAmountTotal', $this->getCreditedAmountTotal());
        $writer->writeFloatValue('creditedQuantity', $this->getCreditedQuantity());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeStringValue('endDate', $this->getEndDate());
        $writer->writeDateTimeValue('invoiceDate', $this->getInvoiceDate());
        $writer->writeStringValue('invoiceDisplayId', $this->getInvoiceDisplayId());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('invoiceItemId', $this->getInvoiceItemId());
        $writer->writeFloatValue('quantity', $this->getQuantity());
        $writer->writeFloatValue('remainingAmountTotal', $this->getRemainingAmountTotal());
        $writer->writeFloatValue('remainingQuantity', $this->getRemainingQuantity());
        $writer->writeStringValue('startDate', $this->getStartDate());
        $writer->writeFloatValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeEnumValue('taxRegime', $this->getTaxRegime());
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
     * Sets the amountPerUnitWithTax property value. The amountPerUnitWithTax property
     * @param float|null $value Value to set for the amountPerUnitWithTax property.
    */
    public function setAmountPerUnitWithTax(?float $value): void {
        $this->amountPerUnitWithTax = $value;
    }

    /**
     * Sets the amountTotal property value. The amountTotal property
     * @param float|null $value Value to set for the amountTotal property.
    */
    public function setAmountTotal(?float $value): void {
        $this->amountTotal = $value;
    }

    /**
     * Sets the billingPeriod property value. The billingPeriod property
     * @param ExtendOccupationCreditSources_billingPeriod|null $value Value to set for the billingPeriod property.
    */
    public function setBillingPeriod(?ExtendOccupationCreditSources_billingPeriod $value): void {
        $this->billingPeriod = $value;
    }

    /**
     * Sets the creditedAmountTotal property value. The creditedAmountTotal property
     * @param float|null $value Value to set for the creditedAmountTotal property.
    */
    public function setCreditedAmountTotal(?float $value): void {
        $this->creditedAmountTotal = $value;
    }

    /**
     * Sets the creditedQuantity property value. The creditedQuantity property
     * @param float|null $value Value to set for the creditedQuantity property.
    */
    public function setCreditedQuantity(?float $value): void {
        $this->creditedQuantity = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param ExtendOccupationCreditSources_description|null $value Value to set for the description property.
    */
    public function setDescription(?ExtendOccupationCreditSources_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the endDate property value. The endDate property
     * @param string|null $value Value to set for the endDate property.
    */
    public function setEndDate(?string $value): void {
        $this->endDate = $value;
    }

    /**
     * Sets the invoiceDate property value. The invoiceDate property
     * @param DateTime|null $value Value to set for the invoiceDate property.
    */
    public function setInvoiceDate(?DateTime $value): void {
        $this->invoiceDate = $value;
    }

    /**
     * Sets the invoiceDisplayId property value. The invoiceDisplayId property
     * @param string|null $value Value to set for the invoiceDisplayId property.
    */
    public function setInvoiceDisplayId(?string $value): void {
        $this->invoiceDisplayId = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the invoiceItemId property value. The invoiceItemId property
     * @param string|null $value Value to set for the invoiceItemId property.
    */
    public function setInvoiceItemId(?string $value): void {
        $this->invoiceItemId = $value;
    }

    /**
     * Sets the quantity property value. The quantity property
     * @param float|null $value Value to set for the quantity property.
    */
    public function setQuantity(?float $value): void {
        $this->quantity = $value;
    }

    /**
     * Sets the remainingAmountTotal property value. The remainingAmountTotal property
     * @param float|null $value Value to set for the remainingAmountTotal property.
    */
    public function setRemainingAmountTotal(?float $value): void {
        $this->remainingAmountTotal = $value;
    }

    /**
     * Sets the remainingQuantity property value. The remainingQuantity property
     * @param float|null $value Value to set for the remainingQuantity property.
    */
    public function setRemainingQuantity(?float $value): void {
        $this->remainingQuantity = $value;
    }

    /**
     * Sets the startDate property value. The startDate property
     * @param string|null $value Value to set for the startDate property.
    */
    public function setStartDate(?string $value): void {
        $this->startDate = $value;
    }

    /**
     * Sets the taxPercentage property value. The taxPercentage property
     * @param float|null $value Value to set for the taxPercentage property.
    */
    public function setTaxPercentage(?float $value): void {
        $this->taxPercentage = $value;
    }

    /**
     * Sets the taxRegime property value. The taxRegime property
     * @param ExtendOccupationCreditSources_taxRegime|null $value Value to set for the taxRegime property.
    */
    public function setTaxRegime(?ExtendOccupationCreditSources_taxRegime $value): void {
        $this->taxRegime = $value;
    }

}
