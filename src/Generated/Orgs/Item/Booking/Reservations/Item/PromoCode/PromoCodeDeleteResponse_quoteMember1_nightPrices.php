<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PromoCodeDeleteResponse_quoteMember1_nightPrices implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $date The date property
    */
    private ?string $date = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_nightPrices_price|null $price The price property
    */
    private ?PromoCodeDeleteResponse_quoteMember1_nightPrices_price $price = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_nightPrices_rateId|null $rateId The rateId property
    */
    private ?PromoCodeDeleteResponse_quoteMember1_nightPrices_rateId $rateId = null;
    
    /**
     * Instantiates a new PromoCodeDeleteResponse_quoteMember1_nightPrices and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_quoteMember1_nightPrices
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_quoteMember1_nightPrices {
        return new PromoCodeDeleteResponse_quoteMember1_nightPrices();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the date property value. The date property
     * @return string|null
    */
    public function getDate(): ?string {
        return $this->date;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'date' => fn(ParseNode $n) => $o->setDate($n->getStringValue()),
            'price' => fn(ParseNode $n) => $o->setPrice($n->getObjectValue([PromoCodeDeleteResponse_quoteMember1_nightPrices_price::class, 'createFromDiscriminatorValue'])),
            'rateId' => fn(ParseNode $n) => $o->setRateId($n->getObjectValue([PromoCodeDeleteResponse_quoteMember1_nightPrices_rateId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the price property value. The price property
     * @return PromoCodeDeleteResponse_quoteMember1_nightPrices_price|null
    */
    public function getPrice(): ?PromoCodeDeleteResponse_quoteMember1_nightPrices_price {
        return $this->price;
    }

    /**
     * Gets the rateId property value. The rateId property
     * @return PromoCodeDeleteResponse_quoteMember1_nightPrices_rateId|null
    */
    public function getRateId(): ?PromoCodeDeleteResponse_quoteMember1_nightPrices_rateId {
        return $this->rateId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('date', $this->getDate());
        $writer->writeObjectValue('price', $this->getPrice());
        $writer->writeObjectValue('rateId', $this->getRateId());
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
     * Sets the date property value. The date property
     * @param string|null $value Value to set for the date property.
    */
    public function setDate(?string $value): void {
        $this->date = $value;
    }

    /**
     * Sets the price property value. The price property
     * @param PromoCodeDeleteResponse_quoteMember1_nightPrices_price|null $value Value to set for the price property.
    */
    public function setPrice(?PromoCodeDeleteResponse_quoteMember1_nightPrices_price $value): void {
        $this->price = $value;
    }

    /**
     * Sets the rateId property value. The rateId property
     * @param PromoCodeDeleteResponse_quoteMember1_nightPrices_rateId|null $value Value to set for the rateId property.
    */
    public function setRateId(?PromoCodeDeleteResponse_quoteMember1_nightPrices_rateId $value): void {
        $this->rateId = $value;
    }

}
