<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class QuoteGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $accommodationName The accommodationName property
    */
    private ?string $accommodationName = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var QuoteGetResponse_billing|null $billing The billing property
    */
    private ?QuoteGetResponse_billing $billing = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $invoiceDisplayId The invoiceDisplayId property
    */
    private ?string $invoiceDisplayId = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var QuoteGetResponse_promoCode|null $promoCode The promoCode property
    */
    private ?QuoteGetResponse_promoCode $promoCode = null;
    
    /**
     * @var QuoteGetResponse_quote|null $quote The quote property
    */
    private ?QuoteGetResponse_quote $quote = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var string|null $terrainTypeId The terrainTypeId property
    */
    private ?string $terrainTypeId = null;
    
    /**
     * Instantiates a new QuoteGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteGetResponse {
        return new QuoteGetResponse();
    }

    /**
     * Gets the accommodationName property value. The accommodationName property
     * @return string|null
    */
    public function getAccommodationName(): ?string {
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
     * @return QuoteGetResponse_billing|null
    */
    public function getBilling(): ?QuoteGetResponse_billing {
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
            'accommodationName' => fn(ParseNode $n) => $o->setAccommodationName($n->getStringValue()),
            'billing' => fn(ParseNode $n) => $o->setBilling($n->getObjectValue([QuoteGetResponse_billing::class, 'createFromDiscriminatorValue'])),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'invoiceDisplayId' => fn(ParseNode $n) => $o->setInvoiceDisplayId($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'promoCode' => fn(ParseNode $n) => $o->setPromoCode($n->getObjectValue([QuoteGetResponse_promoCode::class, 'createFromDiscriminatorValue'])),
            'quote' => fn(ParseNode $n) => $o->setQuote($n->getObjectValue([QuoteGetResponse_quote::class, 'createFromDiscriminatorValue'])),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'terrainTypeId' => fn(ParseNode $n) => $o->setTerrainTypeId($n->getStringValue()),
        ];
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
     * Gets the promoCode property value. The promoCode property
     * @return QuoteGetResponse_promoCode|null
    */
    public function getPromoCode(): ?QuoteGetResponse_promoCode {
        return $this->promoCode;
    }

    /**
     * Gets the quote property value. The quote property
     * @return QuoteGetResponse_quote|null
    */
    public function getQuote(): ?QuoteGetResponse_quote {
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
     * @return string|null
    */
    public function getTerrainTypeId(): ?string {
        return $this->terrainTypeId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('accommodationName', $this->getAccommodationName());
        $writer->writeObjectValue('billing', $this->getBilling());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('invoiceDisplayId', $this->getInvoiceDisplayId());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeObjectValue('promoCode', $this->getPromoCode());
        $writer->writeObjectValue('quote', $this->getQuote());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeStringValue('terrainTypeId', $this->getTerrainTypeId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accommodationName property value. The accommodationName property
     * @param string|null $value Value to set for the accommodationName property.
    */
    public function setAccommodationName(?string $value): void {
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
     * @param QuoteGetResponse_billing|null $value Value to set for the billing property.
    */
    public function setBilling(?QuoteGetResponse_billing $value): void {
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
     * Sets the promoCode property value. The promoCode property
     * @param QuoteGetResponse_promoCode|null $value Value to set for the promoCode property.
    */
    public function setPromoCode(?QuoteGetResponse_promoCode $value): void {
        $this->promoCode = $value;
    }

    /**
     * Sets the quote property value. The quote property
     * @param QuoteGetResponse_quote|null $value Value to set for the quote property.
    */
    public function setQuote(?QuoteGetResponse_quote $value): void {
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
     * @param string|null $value Value to set for the terrainTypeId property.
    */
    public function setTerrainTypeId(?string $value): void {
        $this->terrainTypeId = $value;
    }

}
