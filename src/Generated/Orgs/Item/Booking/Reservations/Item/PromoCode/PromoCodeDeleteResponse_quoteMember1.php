<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PromoCodeDeleteResponse_quoteMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $checkIn The checkIn property
    */
    private ?string $checkIn = null;
    
    /**
     * @var string|null $checkOut The checkOut property
    */
    private ?string $checkOut = null;
    
    /**
     * @var float|null $deposit The deposit property
    */
    private ?float $deposit = null;
    
    /**
     * @var float|null $discount The discount property
    */
    private ?float $discount = null;
    
    /**
     * @var array<PromoCodeDeleteResponse_quoteMember1_issues>|null $issues The issues property
    */
    private ?array $issues = null;
    
    /**
     * @var array<PromoCodeDeleteResponse_quoteMember1_lines>|null $lines The lines property
    */
    private ?array $lines = null;
    
    /**
     * @var array<PromoCodeDeleteResponse_quoteMember1_nightPrices>|null $nightPrices The nightPrices property
    */
    private ?array $nightPrices = null;
    
    /**
     * @var int|null $nights The nights property
    */
    private ?int $nights = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_promo|null $promo The promo property
    */
    private ?PromoCodeDeleteResponse_quoteMember1_promo $promo = null;
    
    /**
     * @var float|null $subtotal The subtotal property
    */
    private ?float $subtotal = null;
    
    /**
     * @var float|null $taxTotal The taxTotal property
    */
    private ?float $taxTotal = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * @var bool|null $valid The valid property
    */
    private ?bool $valid = null;
    
    /**
     * Instantiates a new PromoCodeDeleteResponse_quoteMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_quoteMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_quoteMember1 {
        return new PromoCodeDeleteResponse_quoteMember1();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the checkIn property value. The checkIn property
     * @return string|null
    */
    public function getCheckIn(): ?string {
        return $this->checkIn;
    }

    /**
     * Gets the checkOut property value. The checkOut property
     * @return string|null
    */
    public function getCheckOut(): ?string {
        return $this->checkOut;
    }

    /**
     * Gets the deposit property value. The deposit property
     * @return float|null
    */
    public function getDeposit(): ?float {
        return $this->deposit;
    }

    /**
     * Gets the discount property value. The discount property
     * @return float|null
    */
    public function getDiscount(): ?float {
        return $this->discount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'checkIn' => fn(ParseNode $n) => $o->setCheckIn($n->getStringValue()),
            'checkOut' => fn(ParseNode $n) => $o->setCheckOut($n->getStringValue()),
            'deposit' => fn(ParseNode $n) => $o->setDeposit($n->getFloatValue()),
            'discount' => fn(ParseNode $n) => $o->setDiscount($n->getFloatValue()),
            'issues' => fn(ParseNode $n) => $o->setIssues($n->getCollectionOfObjectValues([PromoCodeDeleteResponse_quoteMember1_issues::class, 'createFromDiscriminatorValue'])),
            'lines' => fn(ParseNode $n) => $o->setLines($n->getCollectionOfObjectValues([PromoCodeDeleteResponse_quoteMember1_lines::class, 'createFromDiscriminatorValue'])),
            'nightPrices' => fn(ParseNode $n) => $o->setNightPrices($n->getCollectionOfObjectValues([PromoCodeDeleteResponse_quoteMember1_nightPrices::class, 'createFromDiscriminatorValue'])),
            'nights' => fn(ParseNode $n) => $o->setNights($n->getIntegerValue()),
            'promo' => fn(ParseNode $n) => $o->setPromo($n->getObjectValue([PromoCodeDeleteResponse_quoteMember1_promo::class, 'createFromDiscriminatorValue'])),
            'subtotal' => fn(ParseNode $n) => $o->setSubtotal($n->getFloatValue()),
            'taxTotal' => fn(ParseNode $n) => $o->setTaxTotal($n->getFloatValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
            'valid' => fn(ParseNode $n) => $o->setValid($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the issues property value. The issues property
     * @return array<PromoCodeDeleteResponse_quoteMember1_issues>|null
    */
    public function getIssues(): ?array {
        return $this->issues;
    }

    /**
     * Gets the lines property value. The lines property
     * @return array<PromoCodeDeleteResponse_quoteMember1_lines>|null
    */
    public function getLines(): ?array {
        return $this->lines;
    }

    /**
     * Gets the nightPrices property value. The nightPrices property
     * @return array<PromoCodeDeleteResponse_quoteMember1_nightPrices>|null
    */
    public function getNightPrices(): ?array {
        return $this->nightPrices;
    }

    /**
     * Gets the nights property value. The nights property
     * @return int|null
    */
    public function getNights(): ?int {
        return $this->nights;
    }

    /**
     * Gets the promo property value. The promo property
     * @return PromoCodeDeleteResponse_quoteMember1_promo|null
    */
    public function getPromo(): ?PromoCodeDeleteResponse_quoteMember1_promo {
        return $this->promo;
    }

    /**
     * Gets the subtotal property value. The subtotal property
     * @return float|null
    */
    public function getSubtotal(): ?float {
        return $this->subtotal;
    }

    /**
     * Gets the taxTotal property value. The taxTotal property
     * @return float|null
    */
    public function getTaxTotal(): ?float {
        return $this->taxTotal;
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Gets the valid property value. The valid property
     * @return bool|null
    */
    public function getValid(): ?bool {
        return $this->valid;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('checkIn', $this->getCheckIn());
        $writer->writeStringValue('checkOut', $this->getCheckOut());
        $writer->writeFloatValue('deposit', $this->getDeposit());
        $writer->writeFloatValue('discount', $this->getDiscount());
        $writer->writeCollectionOfObjectValues('issues', $this->getIssues());
        $writer->writeCollectionOfObjectValues('lines', $this->getLines());
        $writer->writeCollectionOfObjectValues('nightPrices', $this->getNightPrices());
        $writer->writeIntegerValue('nights', $this->getNights());
        $writer->writeObjectValue('promo', $this->getPromo());
        $writer->writeFloatValue('subtotal', $this->getSubtotal());
        $writer->writeFloatValue('taxTotal', $this->getTaxTotal());
        $writer->writeFloatValue('total', $this->getTotal());
        $writer->writeBooleanValue('valid', $this->getValid());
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
     * Sets the checkIn property value. The checkIn property
     * @param string|null $value Value to set for the checkIn property.
    */
    public function setCheckIn(?string $value): void {
        $this->checkIn = $value;
    }

    /**
     * Sets the checkOut property value. The checkOut property
     * @param string|null $value Value to set for the checkOut property.
    */
    public function setCheckOut(?string $value): void {
        $this->checkOut = $value;
    }

    /**
     * Sets the deposit property value. The deposit property
     * @param float|null $value Value to set for the deposit property.
    */
    public function setDeposit(?float $value): void {
        $this->deposit = $value;
    }

    /**
     * Sets the discount property value. The discount property
     * @param float|null $value Value to set for the discount property.
    */
    public function setDiscount(?float $value): void {
        $this->discount = $value;
    }

    /**
     * Sets the issues property value. The issues property
     * @param array<PromoCodeDeleteResponse_quoteMember1_issues>|null $value Value to set for the issues property.
    */
    public function setIssues(?array $value): void {
        $this->issues = $value;
    }

    /**
     * Sets the lines property value. The lines property
     * @param array<PromoCodeDeleteResponse_quoteMember1_lines>|null $value Value to set for the lines property.
    */
    public function setLines(?array $value): void {
        $this->lines = $value;
    }

    /**
     * Sets the nightPrices property value. The nightPrices property
     * @param array<PromoCodeDeleteResponse_quoteMember1_nightPrices>|null $value Value to set for the nightPrices property.
    */
    public function setNightPrices(?array $value): void {
        $this->nightPrices = $value;
    }

    /**
     * Sets the nights property value. The nights property
     * @param int|null $value Value to set for the nights property.
    */
    public function setNights(?int $value): void {
        $this->nights = $value;
    }

    /**
     * Sets the promo property value. The promo property
     * @param PromoCodeDeleteResponse_quoteMember1_promo|null $value Value to set for the promo property.
    */
    public function setPromo(?PromoCodeDeleteResponse_quoteMember1_promo $value): void {
        $this->promo = $value;
    }

    /**
     * Sets the subtotal property value. The subtotal property
     * @param float|null $value Value to set for the subtotal property.
    */
    public function setSubtotal(?float $value): void {
        $this->subtotal = $value;
    }

    /**
     * Sets the taxTotal property value. The taxTotal property
     * @param float|null $value Value to set for the taxTotal property.
    */
    public function setTaxTotal(?float $value): void {
        $this->taxTotal = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

    /**
     * Sets the valid property value. The valid property
     * @param bool|null $value Value to set for the valid property.
    */
    public function setValid(?bool $value): void {
        $this->valid = $value;
    }

}
