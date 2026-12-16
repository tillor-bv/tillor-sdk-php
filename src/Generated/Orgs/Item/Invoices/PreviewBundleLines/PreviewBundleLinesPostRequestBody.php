<?php

namespace Tillor\Generated\Orgs\Item\Invoices\PreviewBundleLines;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewBundleLinesPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $anchorItemListIndex The anchorItemListIndex property
    */
    private ?int $anchorItemListIndex = null;
    
    /**
     * @var float|null $anchorLineQuantity The anchorLineQuantity property
    */
    private ?float $anchorLineQuantity = null;
    
    /**
     * @var string|null $anchorProductId The anchorProductId property
    */
    private ?string $anchorProductId = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var array<PreviewBundleLinesPostRequestBody_existingAnchorSnapshots>|null $existingAnchorSnapshots The existingAnchorSnapshots property
    */
    private ?array $existingAnchorSnapshots = null;
    
    /**
     * @var PreviewBundleLinesPostRequestBody_invoiceBillingAnchorEndDateIso|null $invoiceBillingAnchorEndDateIso The invoiceBillingAnchorEndDateIso property
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceBillingAnchorEndDateIso $invoiceBillingAnchorEndDateIso = null;
    
    /**
     * @var array<PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext>|null $invoiceItemsForBillOnceContext The invoiceItemsForBillOnceContext property
    */
    private ?array $invoiceItemsForBillOnceContext = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * Instantiates a new PreviewBundleLinesPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewBundleLinesPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewBundleLinesPostRequestBody {
        return new PreviewBundleLinesPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the anchorItemListIndex property value. The anchorItemListIndex property
     * @return int|null
    */
    public function getAnchorItemListIndex(): ?int {
        return $this->anchorItemListIndex;
    }

    /**
     * Gets the anchorLineQuantity property value. The anchorLineQuantity property
     * @return float|null
    */
    public function getAnchorLineQuantity(): ?float {
        return $this->anchorLineQuantity;
    }

    /**
     * Gets the anchorProductId property value. The anchorProductId property
     * @return string|null
    */
    public function getAnchorProductId(): ?string {
        return $this->anchorProductId;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the existingAnchorSnapshots property value. The existingAnchorSnapshots property
     * @return array<PreviewBundleLinesPostRequestBody_existingAnchorSnapshots>|null
    */
    public function getExistingAnchorSnapshots(): ?array {
        return $this->existingAnchorSnapshots;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'anchorItemListIndex' => fn(ParseNode $n) => $o->setAnchorItemListIndex($n->getIntegerValue()),
            'anchorLineQuantity' => fn(ParseNode $n) => $o->setAnchorLineQuantity($n->getFloatValue()),
            'anchorProductId' => fn(ParseNode $n) => $o->setAnchorProductId($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'existingAnchorSnapshots' => fn(ParseNode $n) => $o->setExistingAnchorSnapshots($n->getCollectionOfObjectValues([PreviewBundleLinesPostRequestBody_existingAnchorSnapshots::class, 'createFromDiscriminatorValue'])),
            'invoiceBillingAnchorEndDateIso' => fn(ParseNode $n) => $o->setInvoiceBillingAnchorEndDateIso($n->getObjectValue([PreviewBundleLinesPostRequestBody_invoiceBillingAnchorEndDateIso::class, 'createFromDiscriminatorValue'])),
            'invoiceItemsForBillOnceContext' => fn(ParseNode $n) => $o->setInvoiceItemsForBillOnceContext($n->getCollectionOfObjectValues([PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext::class, 'createFromDiscriminatorValue'])),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
        ];
    }

    /**
     * Gets the invoiceBillingAnchorEndDateIso property value. The invoiceBillingAnchorEndDateIso property
     * @return PreviewBundleLinesPostRequestBody_invoiceBillingAnchorEndDateIso|null
    */
    public function getInvoiceBillingAnchorEndDateIso(): ?PreviewBundleLinesPostRequestBody_invoiceBillingAnchorEndDateIso {
        return $this->invoiceBillingAnchorEndDateIso;
    }

    /**
     * Gets the invoiceItemsForBillOnceContext property value. The invoiceItemsForBillOnceContext property
     * @return array<PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext>|null
    */
    public function getInvoiceItemsForBillOnceContext(): ?array {
        return $this->invoiceItemsForBillOnceContext;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return string|null
    */
    public function getTerrainId(): ?string {
        return $this->terrainId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('anchorItemListIndex', $this->getAnchorItemListIndex());
        $writer->writeFloatValue('anchorLineQuantity', $this->getAnchorLineQuantity());
        $writer->writeStringValue('anchorProductId', $this->getAnchorProductId());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeCollectionOfObjectValues('existingAnchorSnapshots', $this->getExistingAnchorSnapshots());
        $writer->writeObjectValue('invoiceBillingAnchorEndDateIso', $this->getInvoiceBillingAnchorEndDateIso());
        $writer->writeCollectionOfObjectValues('invoiceItemsForBillOnceContext', $this->getInvoiceItemsForBillOnceContext());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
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
     * Sets the anchorItemListIndex property value. The anchorItemListIndex property
     * @param int|null $value Value to set for the anchorItemListIndex property.
    */
    public function setAnchorItemListIndex(?int $value): void {
        $this->anchorItemListIndex = $value;
    }

    /**
     * Sets the anchorLineQuantity property value. The anchorLineQuantity property
     * @param float|null $value Value to set for the anchorLineQuantity property.
    */
    public function setAnchorLineQuantity(?float $value): void {
        $this->anchorLineQuantity = $value;
    }

    /**
     * Sets the anchorProductId property value. The anchorProductId property
     * @param string|null $value Value to set for the anchorProductId property.
    */
    public function setAnchorProductId(?string $value): void {
        $this->anchorProductId = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the existingAnchorSnapshots property value. The existingAnchorSnapshots property
     * @param array<PreviewBundleLinesPostRequestBody_existingAnchorSnapshots>|null $value Value to set for the existingAnchorSnapshots property.
    */
    public function setExistingAnchorSnapshots(?array $value): void {
        $this->existingAnchorSnapshots = $value;
    }

    /**
     * Sets the invoiceBillingAnchorEndDateIso property value. The invoiceBillingAnchorEndDateIso property
     * @param PreviewBundleLinesPostRequestBody_invoiceBillingAnchorEndDateIso|null $value Value to set for the invoiceBillingAnchorEndDateIso property.
    */
    public function setInvoiceBillingAnchorEndDateIso(?PreviewBundleLinesPostRequestBody_invoiceBillingAnchorEndDateIso $value): void {
        $this->invoiceBillingAnchorEndDateIso = $value;
    }

    /**
     * Sets the invoiceItemsForBillOnceContext property value. The invoiceItemsForBillOnceContext property
     * @param array<PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext>|null $value Value to set for the invoiceItemsForBillOnceContext property.
    */
    public function setInvoiceItemsForBillOnceContext(?array $value): void {
        $this->invoiceItemsForBillOnceContext = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param string|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?string $value): void {
        $this->terrainId = $value;
    }

}
