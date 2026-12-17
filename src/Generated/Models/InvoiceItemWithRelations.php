<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceItemWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<InvoiceItemAction>|null $actions Only in the response when the request has `include=actions`.
    */
    private ?array $actions = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountPerUnit The amountPerUnit property
    */
    private ?float $amountPerUnit = null;
    
    /**
     * @var float|null $amountPerUnitWithTax The amountPerUnitWithTax property
    */
    private ?float $amountPerUnitWithTax = null;
    
    /**
     * @var float|null $amountSubtotal The amountSubtotal property
    */
    private ?float $amountSubtotal = null;
    
    /**
     * @var float|null $amountTax The amountTax property
    */
    private ?float $amountTax = null;
    
    /**
     * @var float|null $amountTotal The amountTotal property
    */
    private ?float $amountTotal = null;
    
    /**
     * @var array<InvoiceItem>|null $childLines Only in the response when the request has `include=childLines`.
    */
    private ?array $childLines = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var float|null $displaySequence The displaySequence property
    */
    private ?float $displaySequence = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var InvoiceItemWithRelations_invoice|null $invoice Only in the response when the request has `include=invoice`.
    */
    private ?InvoiceItemWithRelations_invoice $invoice = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var float|null $ledger The ledger property
    */
    private ?float $ledger = null;
    
    /**
     * @var string|null $parentItemId The parentItemId property
    */
    private ?string $parentItemId = null;
    
    /**
     * @var InvoiceItemWithRelations_parentLine|null $parentLine Only in the response when the request has `include=parentLine`.
    */
    private ?InvoiceItemWithRelations_parentLine $parentLine = null;
    
    /**
     * @var InvoiceItemWithRelations_product|null $product Only in the response when the request has `include=product`.
    */
    private ?InvoiceItemWithRelations_product $product = null;
    
    /**
     * @var string|null $productId The productId property
    */
    private ?string $productId = null;
    
    /**
     * @var float|null $quantity The quantity property
    */
    private ?float $quantity = null;
    
    /**
     * @var string|null $quoteLineKey The quoteLineKey property
    */
    private ?string $quoteLineKey = null;
    
    /**
     * @var InvoiceItemWithRelations_reservation|null $reservation Only in the response when the request has `include=reservation`.
    */
    private ?InvoiceItemWithRelations_reservation $reservation = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var InvoiceItemWithRelations_style|null $style The style property
    */
    private ?InvoiceItemWithRelations_style $style = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var InvoiceItemWithRelations_taxRegime|null $taxRegime The taxRegime property
    */
    private ?InvoiceItemWithRelations_taxRegime $taxRegime = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new InvoiceItemWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceItemWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceItemWithRelations {
        return new InvoiceItemWithRelations();
    }

    /**
     * Gets the actions property value. Only in the response when the request has `include=actions`.
     * @return array<InvoiceItemAction>|null
    */
    public function getActions(): ?array {
        return $this->actions;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountPerUnit property value. The amountPerUnit property
     * @return float|null
    */
    public function getAmountPerUnit(): ?float {
        return $this->amountPerUnit;
    }

    /**
     * Gets the amountPerUnitWithTax property value. The amountPerUnitWithTax property
     * @return float|null
    */
    public function getAmountPerUnitWithTax(): ?float {
        return $this->amountPerUnitWithTax;
    }

    /**
     * Gets the amountSubtotal property value. The amountSubtotal property
     * @return float|null
    */
    public function getAmountSubtotal(): ?float {
        return $this->amountSubtotal;
    }

    /**
     * Gets the amountTax property value. The amountTax property
     * @return float|null
    */
    public function getAmountTax(): ?float {
        return $this->amountTax;
    }

    /**
     * Gets the amountTotal property value. The amountTotal property
     * @return float|null
    */
    public function getAmountTotal(): ?float {
        return $this->amountTotal;
    }

    /**
     * Gets the childLines property value. Only in the response when the request has `include=childLines`.
     * @return array<InvoiceItem>|null
    */
    public function getChildLines(): ?array {
        return $this->childLines;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the displaySequence property value. The displaySequence property
     * @return float|null
    */
    public function getDisplaySequence(): ?float {
        return $this->displaySequence;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actions' => fn(ParseNode $n) => $o->setActions($n->getCollectionOfObjectValues([InvoiceItemAction::class, 'createFromDiscriminatorValue'])),
            'amountPerUnit' => fn(ParseNode $n) => $o->setAmountPerUnit($n->getFloatValue()),
            'amountPerUnitWithTax' => fn(ParseNode $n) => $o->setAmountPerUnitWithTax($n->getFloatValue()),
            'amountSubtotal' => fn(ParseNode $n) => $o->setAmountSubtotal($n->getFloatValue()),
            'amountTax' => fn(ParseNode $n) => $o->setAmountTax($n->getFloatValue()),
            'amountTotal' => fn(ParseNode $n) => $o->setAmountTotal($n->getFloatValue()),
            'childLines' => fn(ParseNode $n) => $o->setChildLines($n->getCollectionOfObjectValues([InvoiceItem::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'displaySequence' => fn(ParseNode $n) => $o->setDisplaySequence($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([InvoiceItemWithRelations_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'ledger' => fn(ParseNode $n) => $o->setLedger($n->getFloatValue()),
            'parentItemId' => fn(ParseNode $n) => $o->setParentItemId($n->getStringValue()),
            'parentLine' => fn(ParseNode $n) => $o->setParentLine($n->getObjectValue([InvoiceItemWithRelations_parentLine::class, 'createFromDiscriminatorValue'])),
            'product' => fn(ParseNode $n) => $o->setProduct($n->getObjectValue([InvoiceItemWithRelations_product::class, 'createFromDiscriminatorValue'])),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getFloatValue()),
            'quoteLineKey' => fn(ParseNode $n) => $o->setQuoteLineKey($n->getStringValue()),
            'reservation' => fn(ParseNode $n) => $o->setReservation($n->getObjectValue([InvoiceItemWithRelations_reservation::class, 'createFromDiscriminatorValue'])),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'style' => fn(ParseNode $n) => $o->setStyle($n->getEnumValue(InvoiceItemWithRelations_style::class)),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'taxRegime' => fn(ParseNode $n) => $o->setTaxRegime($n->getEnumValue(InvoiceItemWithRelations_taxRegime::class)),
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
     * Gets the invoice property value. Only in the response when the request has `include=invoice`.
     * @return InvoiceItemWithRelations_invoice|null
    */
    public function getInvoice(): ?InvoiceItemWithRelations_invoice {
        return $this->invoice;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the ledger property value. The ledger property
     * @return float|null
    */
    public function getLedger(): ?float {
        return $this->ledger;
    }

    /**
     * Gets the parentItemId property value. The parentItemId property
     * @return string|null
    */
    public function getParentItemId(): ?string {
        return $this->parentItemId;
    }

    /**
     * Gets the parentLine property value. Only in the response when the request has `include=parentLine`.
     * @return InvoiceItemWithRelations_parentLine|null
    */
    public function getParentLine(): ?InvoiceItemWithRelations_parentLine {
        return $this->parentLine;
    }

    /**
     * Gets the product property value. Only in the response when the request has `include=product`.
     * @return InvoiceItemWithRelations_product|null
    */
    public function getProduct(): ?InvoiceItemWithRelations_product {
        return $this->product;
    }

    /**
     * Gets the productId property value. The productId property
     * @return string|null
    */
    public function getProductId(): ?string {
        return $this->productId;
    }

    /**
     * Gets the quantity property value. The quantity property
     * @return float|null
    */
    public function getQuantity(): ?float {
        return $this->quantity;
    }

    /**
     * Gets the quoteLineKey property value. The quoteLineKey property
     * @return string|null
    */
    public function getQuoteLineKey(): ?string {
        return $this->quoteLineKey;
    }

    /**
     * Gets the reservation property value. Only in the response when the request has `include=reservation`.
     * @return InvoiceItemWithRelations_reservation|null
    */
    public function getReservation(): ?InvoiceItemWithRelations_reservation {
        return $this->reservation;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the style property value. The style property
     * @return InvoiceItemWithRelations_style|null
    */
    public function getStyle(): ?InvoiceItemWithRelations_style {
        return $this->style;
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
     * @return InvoiceItemWithRelations_taxRegime|null
    */
    public function getTaxRegime(): ?InvoiceItemWithRelations_taxRegime {
        return $this->taxRegime;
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
        $writer->writeCollectionOfObjectValues('actions', $this->getActions());
        $writer->writeFloatValue('amountPerUnit', $this->getAmountPerUnit());
        $writer->writeFloatValue('amountPerUnitWithTax', $this->getAmountPerUnitWithTax());
        $writer->writeFloatValue('amountSubtotal', $this->getAmountSubtotal());
        $writer->writeFloatValue('amountTax', $this->getAmountTax());
        $writer->writeFloatValue('amountTotal', $this->getAmountTotal());
        $writer->writeCollectionOfObjectValues('childLines', $this->getChildLines());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeFloatValue('displaySequence', $this->getDisplaySequence());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeFloatValue('ledger', $this->getLedger());
        $writer->writeStringValue('parentItemId', $this->getParentItemId());
        $writer->writeObjectValue('parentLine', $this->getParentLine());
        $writer->writeObjectValue('product', $this->getProduct());
        $writer->writeStringValue('productId', $this->getProductId());
        $writer->writeFloatValue('quantity', $this->getQuantity());
        $writer->writeStringValue('quoteLineKey', $this->getQuoteLineKey());
        $writer->writeObjectValue('reservation', $this->getReservation());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeEnumValue('style', $this->getStyle());
        $writer->writeFloatValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeEnumValue('taxRegime', $this->getTaxRegime());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actions property value. Only in the response when the request has `include=actions`.
     * @param array<InvoiceItemAction>|null $value Value to set for the actions property.
    */
    public function setActions(?array $value): void {
        $this->actions = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the amountPerUnit property value. The amountPerUnit property
     * @param float|null $value Value to set for the amountPerUnit property.
    */
    public function setAmountPerUnit(?float $value): void {
        $this->amountPerUnit = $value;
    }

    /**
     * Sets the amountPerUnitWithTax property value. The amountPerUnitWithTax property
     * @param float|null $value Value to set for the amountPerUnitWithTax property.
    */
    public function setAmountPerUnitWithTax(?float $value): void {
        $this->amountPerUnitWithTax = $value;
    }

    /**
     * Sets the amountSubtotal property value. The amountSubtotal property
     * @param float|null $value Value to set for the amountSubtotal property.
    */
    public function setAmountSubtotal(?float $value): void {
        $this->amountSubtotal = $value;
    }

    /**
     * Sets the amountTax property value. The amountTax property
     * @param float|null $value Value to set for the amountTax property.
    */
    public function setAmountTax(?float $value): void {
        $this->amountTax = $value;
    }

    /**
     * Sets the amountTotal property value. The amountTotal property
     * @param float|null $value Value to set for the amountTotal property.
    */
    public function setAmountTotal(?float $value): void {
        $this->amountTotal = $value;
    }

    /**
     * Sets the childLines property value. Only in the response when the request has `include=childLines`.
     * @param array<InvoiceItem>|null $value Value to set for the childLines property.
    */
    public function setChildLines(?array $value): void {
        $this->childLines = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the displaySequence property value. The displaySequence property
     * @param float|null $value Value to set for the displaySequence property.
    */
    public function setDisplaySequence(?float $value): void {
        $this->displaySequence = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoice property value. Only in the response when the request has `include=invoice`.
     * @param InvoiceItemWithRelations_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?InvoiceItemWithRelations_invoice $value): void {
        $this->invoice = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the ledger property value. The ledger property
     * @param float|null $value Value to set for the ledger property.
    */
    public function setLedger(?float $value): void {
        $this->ledger = $value;
    }

    /**
     * Sets the parentItemId property value. The parentItemId property
     * @param string|null $value Value to set for the parentItemId property.
    */
    public function setParentItemId(?string $value): void {
        $this->parentItemId = $value;
    }

    /**
     * Sets the parentLine property value. Only in the response when the request has `include=parentLine`.
     * @param InvoiceItemWithRelations_parentLine|null $value Value to set for the parentLine property.
    */
    public function setParentLine(?InvoiceItemWithRelations_parentLine $value): void {
        $this->parentLine = $value;
    }

    /**
     * Sets the product property value. Only in the response when the request has `include=product`.
     * @param InvoiceItemWithRelations_product|null $value Value to set for the product property.
    */
    public function setProduct(?InvoiceItemWithRelations_product $value): void {
        $this->product = $value;
    }

    /**
     * Sets the productId property value. The productId property
     * @param string|null $value Value to set for the productId property.
    */
    public function setProductId(?string $value): void {
        $this->productId = $value;
    }

    /**
     * Sets the quantity property value. The quantity property
     * @param float|null $value Value to set for the quantity property.
    */
    public function setQuantity(?float $value): void {
        $this->quantity = $value;
    }

    /**
     * Sets the quoteLineKey property value. The quoteLineKey property
     * @param string|null $value Value to set for the quoteLineKey property.
    */
    public function setQuoteLineKey(?string $value): void {
        $this->quoteLineKey = $value;
    }

    /**
     * Sets the reservation property value. Only in the response when the request has `include=reservation`.
     * @param InvoiceItemWithRelations_reservation|null $value Value to set for the reservation property.
    */
    public function setReservation(?InvoiceItemWithRelations_reservation $value): void {
        $this->reservation = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the style property value. The style property
     * @param InvoiceItemWithRelations_style|null $value Value to set for the style property.
    */
    public function setStyle(?InvoiceItemWithRelations_style $value): void {
        $this->style = $value;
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
     * @param InvoiceItemWithRelations_taxRegime|null $value Value to set for the taxRegime property.
    */
    public function setTaxRegime(?InvoiceItemWithRelations_taxRegime $value): void {
        $this->taxRegime = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
