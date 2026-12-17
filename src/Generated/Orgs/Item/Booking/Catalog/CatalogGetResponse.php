<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CatalogGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<CatalogGetResponse_accommodations>|null $accommodations The accommodations property
    */
    private ?array $accommodations = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<CatalogGetResponse_closures>|null $closures The closures property
    */
    private ?array $closures = null;
    
    /**
     * @var array<CatalogGetResponse_extras>|null $extras The extras property
    */
    private ?array $extras = null;
    
    /**
     * @var array<CatalogGetResponse_promoCodes>|null $promoCodes The promoCodes property
    */
    private ?array $promoCodes = null;
    
    /**
     * @var array<CatalogGetResponse_rates>|null $rates The rates property
    */
    private ?array $rates = null;
    
    /**
     * Instantiates a new CatalogGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse {
        return new CatalogGetResponse();
    }

    /**
     * Gets the accommodations property value. The accommodations property
     * @return array<CatalogGetResponse_accommodations>|null
    */
    public function getAccommodations(): ?array {
        return $this->accommodations;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the closures property value. The closures property
     * @return array<CatalogGetResponse_closures>|null
    */
    public function getClosures(): ?array {
        return $this->closures;
    }

    /**
     * Gets the extras property value. The extras property
     * @return array<CatalogGetResponse_extras>|null
    */
    public function getExtras(): ?array {
        return $this->extras;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accommodations' => fn(ParseNode $n) => $o->setAccommodations($n->getCollectionOfObjectValues([CatalogGetResponse_accommodations::class, 'createFromDiscriminatorValue'])),
            'closures' => fn(ParseNode $n) => $o->setClosures($n->getCollectionOfObjectValues([CatalogGetResponse_closures::class, 'createFromDiscriminatorValue'])),
            'extras' => fn(ParseNode $n) => $o->setExtras($n->getCollectionOfObjectValues([CatalogGetResponse_extras::class, 'createFromDiscriminatorValue'])),
            'promoCodes' => fn(ParseNode $n) => $o->setPromoCodes($n->getCollectionOfObjectValues([CatalogGetResponse_promoCodes::class, 'createFromDiscriminatorValue'])),
            'rates' => fn(ParseNode $n) => $o->setRates($n->getCollectionOfObjectValues([CatalogGetResponse_rates::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the promoCodes property value. The promoCodes property
     * @return array<CatalogGetResponse_promoCodes>|null
    */
    public function getPromoCodes(): ?array {
        return $this->promoCodes;
    }

    /**
     * Gets the rates property value. The rates property
     * @return array<CatalogGetResponse_rates>|null
    */
    public function getRates(): ?array {
        return $this->rates;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('accommodations', $this->getAccommodations());
        $writer->writeCollectionOfObjectValues('closures', $this->getClosures());
        $writer->writeCollectionOfObjectValues('extras', $this->getExtras());
        $writer->writeCollectionOfObjectValues('promoCodes', $this->getPromoCodes());
        $writer->writeCollectionOfObjectValues('rates', $this->getRates());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accommodations property value. The accommodations property
     * @param array<CatalogGetResponse_accommodations>|null $value Value to set for the accommodations property.
    */
    public function setAccommodations(?array $value): void {
        $this->accommodations = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the closures property value. The closures property
     * @param array<CatalogGetResponse_closures>|null $value Value to set for the closures property.
    */
    public function setClosures(?array $value): void {
        $this->closures = $value;
    }

    /**
     * Sets the extras property value. The extras property
     * @param array<CatalogGetResponse_extras>|null $value Value to set for the extras property.
    */
    public function setExtras(?array $value): void {
        $this->extras = $value;
    }

    /**
     * Sets the promoCodes property value. The promoCodes property
     * @param array<CatalogGetResponse_promoCodes>|null $value Value to set for the promoCodes property.
    */
    public function setPromoCodes(?array $value): void {
        $this->promoCodes = $value;
    }

    /**
     * Sets the rates property value. The rates property
     * @param array<CatalogGetResponse_rates>|null $value Value to set for the rates property.
    */
    public function setRates(?array $value): void {
        $this->rates = $value;
    }

}
