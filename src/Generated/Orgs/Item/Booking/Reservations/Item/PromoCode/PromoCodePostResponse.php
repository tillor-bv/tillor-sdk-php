<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PromoCodePostResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var PromoCodePostResponse_accommodationName|null $accommodationName The accommodationName property
    */
    private ?PromoCodePostResponse_accommodationName $accommodationName = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PromoCodePostResponse_billing|null $billing The billing property
    */
    private ?PromoCodePostResponse_billing $billing = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var PromoCodePostResponse_invoiceDisplayId|null $invoiceDisplayId The invoiceDisplayId property
    */
    private ?PromoCodePostResponse_invoiceDisplayId $invoiceDisplayId = null;
    
    /**
     * @var PromoCodePostResponse_invoiceId|null $invoiceId The invoiceId property
    */
    private ?PromoCodePostResponse_invoiceId $invoiceId = null;
    
    /**
     * @var PromoCodePostResponse_promoCode|null $promoCode The promoCode property
    */
    private ?PromoCodePostResponse_promoCode $promoCode = null;
    
    /**
     * @var PromoCodePostResponse_quote|null $quote The quote property
    */
    private ?PromoCodePostResponse_quote $quote = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var PromoCodePostResponse_terrainTypeId|null $terrainTypeId The terrainTypeId property
    */
    private ?PromoCodePostResponse_terrainTypeId $terrainTypeId = null;
    
    /**
     * Instantiates a new PromoCodePostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse {
        return new PromoCodePostResponse();
    }

    /**
     * Gets the accommodationName property value. The accommodationName property
     * @return PromoCodePostResponse_accommodationName|null
    */
    public function getAccommodationName(): ?PromoCodePostResponse_accommodationName {
        return $this->accommodationName;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the billing property value. The billing property
     * @return PromoCodePostResponse_billing|null
    */
    public function getBilling(): ?PromoCodePostResponse_billing {
        return $this->billing;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accommodationName' => fn(ParseNode $n) => $o->setAccommodationName($n->getObjectValue([PromoCodePostResponse_accommodationName::class, 'createFromDiscriminatorValue'])),
            'billing' => fn(ParseNode $n) => $o->setBilling($n->getObjectValue([PromoCodePostResponse_billing::class, 'createFromDiscriminatorValue'])),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'invoiceDisplayId' => fn(ParseNode $n) => $o->setInvoiceDisplayId($n->getObjectValue([PromoCodePostResponse_invoiceDisplayId::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getObjectValue([PromoCodePostResponse_invoiceId::class, 'createFromDiscriminatorValue'])),
            'promoCode' => fn(ParseNode $n) => $o->setPromoCode($n->getObjectValue([PromoCodePostResponse_promoCode::class, 'createFromDiscriminatorValue'])),
            'quote' => fn(ParseNode $n) => $o->setQuote($n->getObjectValue([PromoCodePostResponse_quote::class, 'createFromDiscriminatorValue'])),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'terrainTypeId' => fn(ParseNode $n) => $o->setTerrainTypeId($n->getObjectValue([PromoCodePostResponse_terrainTypeId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invoiceDisplayId property value. The invoiceDisplayId property
     * @return PromoCodePostResponse_invoiceDisplayId|null
    */
    public function getInvoiceDisplayId(): ?PromoCodePostResponse_invoiceDisplayId {
        return $this->invoiceDisplayId;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return PromoCodePostResponse_invoiceId|null
    */
    public function getInvoiceId(): ?PromoCodePostResponse_invoiceId {
        return $this->invoiceId;
    }

    /**
     * Gets the promoCode property value. The promoCode property
     * @return PromoCodePostResponse_promoCode|null
    */
    public function getPromoCode(): ?PromoCodePostResponse_promoCode {
        return $this->promoCode;
    }

    /**
     * Gets the quote property value. The quote property
     * @return PromoCodePostResponse_quote|null
    */
    public function getQuote(): ?PromoCodePostResponse_quote {
        return $this->quote;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the terrainTypeId property value. The terrainTypeId property
     * @return PromoCodePostResponse_terrainTypeId|null
    */
    public function getTerrainTypeId(): ?PromoCodePostResponse_terrainTypeId {
        return $this->terrainTypeId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('accommodationName', $this->getAccommodationName());
        $writer->writeObjectValue('billing', $this->getBilling());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeObjectValue('invoiceDisplayId', $this->getInvoiceDisplayId());
        $writer->writeObjectValue('invoiceId', $this->getInvoiceId());
        $writer->writeObjectValue('promoCode', $this->getPromoCode());
        $writer->writeObjectValue('quote', $this->getQuote());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeObjectValue('terrainTypeId', $this->getTerrainTypeId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accommodationName property value. The accommodationName property
     * @param PromoCodePostResponse_accommodationName|null $value Value to set for the accommodationName property.
    */
    public function setAccommodationName(?PromoCodePostResponse_accommodationName $value): void {
        $this->accommodationName = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the billing property value. The billing property
     * @param PromoCodePostResponse_billing|null $value Value to set for the billing property.
    */
    public function setBilling(?PromoCodePostResponse_billing $value): void {
        $this->billing = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the invoiceDisplayId property value. The invoiceDisplayId property
     * @param PromoCodePostResponse_invoiceDisplayId|null $value Value to set for the invoiceDisplayId property.
    */
    public function setInvoiceDisplayId(?PromoCodePostResponse_invoiceDisplayId $value): void {
        $this->invoiceDisplayId = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param PromoCodePostResponse_invoiceId|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?PromoCodePostResponse_invoiceId $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the promoCode property value. The promoCode property
     * @param PromoCodePostResponse_promoCode|null $value Value to set for the promoCode property.
    */
    public function setPromoCode(?PromoCodePostResponse_promoCode $value): void {
        $this->promoCode = $value;
    }

    /**
     * Sets the quote property value. The quote property
     * @param PromoCodePostResponse_quote|null $value Value to set for the quote property.
    */
    public function setQuote(?PromoCodePostResponse_quote $value): void {
        $this->quote = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the terrainTypeId property value. The terrainTypeId property
     * @param PromoCodePostResponse_terrainTypeId|null $value Value to set for the terrainTypeId property.
    */
    public function setTerrainTypeId(?PromoCodePostResponse_terrainTypeId $value): void {
        $this->terrainTypeId = $value;
    }

}
