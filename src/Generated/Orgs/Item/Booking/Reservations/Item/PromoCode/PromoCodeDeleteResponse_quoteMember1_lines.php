<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PromoCodeDeleteResponse_quoteMember1_lines implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $extraId The extraId property
    */
    private ?string $extraId = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_lines_kind|null $kind The kind property
    */
    private ?PromoCodeDeleteResponse_quoteMember1_lines_kind $kind = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_lines_label|null $label The label property
    */
    private ?PromoCodeDeleteResponse_quoteMember1_lines_label $label = null;
    
    /**
     * @var string|null $periodEnd The periodEnd property
    */
    private ?string $periodEnd = null;
    
    /**
     * @var string|null $periodStart The periodStart property
    */
    private ?string $periodStart = null;
    
    /**
     * @var float|null $quantity The quantity property
    */
    private ?float $quantity = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * @var float|null $unitPrice The unitPrice property
    */
    private ?float $unitPrice = null;
    
    /**
     * Instantiates a new PromoCodeDeleteResponse_quoteMember1_lines and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_quoteMember1_lines
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_quoteMember1_lines {
        return new PromoCodeDeleteResponse_quoteMember1_lines();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the extraId property value. The extraId property
     * @return string|null
    */
    public function getExtraId(): ?string {
        return $this->extraId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'extraId' => fn(ParseNode $n) => $o->setExtraId($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(PromoCodeDeleteResponse_quoteMember1_lines_kind::class)),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getObjectValue([PromoCodeDeleteResponse_quoteMember1_lines_label::class, 'createFromDiscriminatorValue'])),
            'periodEnd' => fn(ParseNode $n) => $o->setPeriodEnd($n->getStringValue()),
            'periodStart' => fn(ParseNode $n) => $o->setPeriodStart($n->getStringValue()),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getFloatValue()),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
            'unitPrice' => fn(ParseNode $n) => $o->setUnitPrice($n->getFloatValue()),
        ];
    }

    /**
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the kind property value. The kind property
     * @return PromoCodeDeleteResponse_quoteMember1_lines_kind|null
    */
    public function getKind(): ?PromoCodeDeleteResponse_quoteMember1_lines_kind {
        return $this->kind;
    }

    /**
     * Gets the label property value. The label property
     * @return PromoCodeDeleteResponse_quoteMember1_lines_label|null
    */
    public function getLabel(): ?PromoCodeDeleteResponse_quoteMember1_lines_label {
        return $this->label;
    }

    /**
     * Gets the periodEnd property value. The periodEnd property
     * @return string|null
    */
    public function getPeriodEnd(): ?string {
        return $this->periodEnd;
    }

    /**
     * Gets the periodStart property value. The periodStart property
     * @return string|null
    */
    public function getPeriodStart(): ?string {
        return $this->periodStart;
    }

    /**
     * Gets the quantity property value. The quantity property
     * @return float|null
    */
    public function getQuantity(): ?float {
        return $this->quantity;
    }

    /**
     * Gets the taxPercentage property value. The taxPercentage property
     * @return float|null
    */
    public function getTaxPercentage(): ?float {
        return $this->taxPercentage;
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Gets the unitPrice property value. The unitPrice property
     * @return float|null
    */
    public function getUnitPrice(): ?float {
        return $this->unitPrice;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('extraId', $this->getExtraId());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeObjectValue('label', $this->getLabel());
        $writer->writeStringValue('periodEnd', $this->getPeriodEnd());
        $writer->writeStringValue('periodStart', $this->getPeriodStart());
        $writer->writeFloatValue('quantity', $this->getQuantity());
        $writer->writeFloatValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeFloatValue('total', $this->getTotal());
        $writer->writeFloatValue('unitPrice', $this->getUnitPrice());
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
     * Sets the extraId property value. The extraId property
     * @param string|null $value Value to set for the extraId property.
    */
    public function setExtraId(?string $value): void {
        $this->extraId = $value;
    }

    /**
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param PromoCodeDeleteResponse_quoteMember1_lines_kind|null $value Value to set for the kind property.
    */
    public function setKind(?PromoCodeDeleteResponse_quoteMember1_lines_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param PromoCodeDeleteResponse_quoteMember1_lines_label|null $value Value to set for the label property.
    */
    public function setLabel(?PromoCodeDeleteResponse_quoteMember1_lines_label $value): void {
        $this->label = $value;
    }

    /**
     * Sets the periodEnd property value. The periodEnd property
     * @param string|null $value Value to set for the periodEnd property.
    */
    public function setPeriodEnd(?string $value): void {
        $this->periodEnd = $value;
    }

    /**
     * Sets the periodStart property value. The periodStart property
     * @param string|null $value Value to set for the periodStart property.
    */
    public function setPeriodStart(?string $value): void {
        $this->periodStart = $value;
    }

    /**
     * Sets the quantity property value. The quantity property
     * @param float|null $value Value to set for the quantity property.
    */
    public function setQuantity(?float $value): void {
        $this->quantity = $value;
    }

    /**
     * Sets the taxPercentage property value. The taxPercentage property
     * @param float|null $value Value to set for the taxPercentage property.
    */
    public function setTaxPercentage(?float $value): void {
        $this->taxPercentage = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

    /**
     * Sets the unitPrice property value. The unitPrice property
     * @param float|null $value Value to set for the unitPrice property.
    */
    public function setUnitPrice(?float $value): void {
        $this->unitPrice = $value;
    }

}
