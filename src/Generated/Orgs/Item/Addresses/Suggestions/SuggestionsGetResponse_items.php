<?php

namespace Tillor\Generated\Orgs\Item\Addresses\Suggestions;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SuggestionsGetResponse_items implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $address The address property
    */
    private ?string $address = null;
    
    /**
     * @var SuggestionsGetResponse_items_box|null $box The box property
    */
    private ?SuggestionsGetResponse_items_box $box = null;
    
    /**
     * @var SuggestionsGetResponse_items_city|null $city The city property
    */
    private ?SuggestionsGetResponse_items_city $city = null;
    
    /**
     * @var SuggestionsGetResponse_items_countryCode|null $countryCode The countryCode property
    */
    private ?SuggestionsGetResponse_items_countryCode $countryCode = null;
    
    /**
     * @var SuggestionsGetResponse_items_houseNumber|null $houseNumber The houseNumber property
    */
    private ?SuggestionsGetResponse_items_houseNumber $houseNumber = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $street The street property
    */
    private ?string $street = null;
    
    /**
     * @var SuggestionsGetResponse_items_zipCode|null $zipCode The zipCode property
    */
    private ?SuggestionsGetResponse_items_zipCode $zipCode = null;
    
    /**
     * Instantiates a new SuggestionsGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SuggestionsGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SuggestionsGetResponse_items {
        return new SuggestionsGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. The address property
     * @return string|null
    */
    public function getAddress(): ?string {
        return $this->address;
    }

    /**
     * Gets the box property value. The box property
     * @return SuggestionsGetResponse_items_box|null
    */
    public function getBox(): ?SuggestionsGetResponse_items_box {
        return $this->box;
    }

    /**
     * Gets the city property value. The city property
     * @return SuggestionsGetResponse_items_city|null
    */
    public function getCity(): ?SuggestionsGetResponse_items_city {
        return $this->city;
    }

    /**
     * Gets the countryCode property value. The countryCode property
     * @return SuggestionsGetResponse_items_countryCode|null
    */
    public function getCountryCode(): ?SuggestionsGetResponse_items_countryCode {
        return $this->countryCode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getStringValue()),
            'box' => fn(ParseNode $n) => $o->setBox($n->getObjectValue([SuggestionsGetResponse_items_box::class, 'createFromDiscriminatorValue'])),
            'city' => fn(ParseNode $n) => $o->setCity($n->getObjectValue([SuggestionsGetResponse_items_city::class, 'createFromDiscriminatorValue'])),
            'countryCode' => fn(ParseNode $n) => $o->setCountryCode($n->getObjectValue([SuggestionsGetResponse_items_countryCode::class, 'createFromDiscriminatorValue'])),
            'houseNumber' => fn(ParseNode $n) => $o->setHouseNumber($n->getObjectValue([SuggestionsGetResponse_items_houseNumber::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'street' => fn(ParseNode $n) => $o->setStreet($n->getStringValue()),
            'zipCode' => fn(ParseNode $n) => $o->setZipCode($n->getObjectValue([SuggestionsGetResponse_items_zipCode::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the houseNumber property value. The houseNumber property
     * @return SuggestionsGetResponse_items_houseNumber|null
    */
    public function getHouseNumber(): ?SuggestionsGetResponse_items_houseNumber {
        return $this->houseNumber;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the street property value. The street property
     * @return string|null
    */
    public function getStreet(): ?string {
        return $this->street;
    }

    /**
     * Gets the zipCode property value. The zipCode property
     * @return SuggestionsGetResponse_items_zipCode|null
    */
    public function getZipCode(): ?SuggestionsGetResponse_items_zipCode {
        return $this->zipCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('address', $this->getAddress());
        $writer->writeObjectValue('box', $this->getBox());
        $writer->writeObjectValue('city', $this->getCity());
        $writer->writeObjectValue('countryCode', $this->getCountryCode());
        $writer->writeObjectValue('houseNumber', $this->getHouseNumber());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('street', $this->getStreet());
        $writer->writeObjectValue('zipCode', $this->getZipCode());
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
     * Sets the address property value. The address property
     * @param string|null $value Value to set for the address property.
    */
    public function setAddress(?string $value): void {
        $this->address = $value;
    }

    /**
     * Sets the box property value. The box property
     * @param SuggestionsGetResponse_items_box|null $value Value to set for the box property.
    */
    public function setBox(?SuggestionsGetResponse_items_box $value): void {
        $this->box = $value;
    }

    /**
     * Sets the city property value. The city property
     * @param SuggestionsGetResponse_items_city|null $value Value to set for the city property.
    */
    public function setCity(?SuggestionsGetResponse_items_city $value): void {
        $this->city = $value;
    }

    /**
     * Sets the countryCode property value. The countryCode property
     * @param SuggestionsGetResponse_items_countryCode|null $value Value to set for the countryCode property.
    */
    public function setCountryCode(?SuggestionsGetResponse_items_countryCode $value): void {
        $this->countryCode = $value;
    }

    /**
     * Sets the houseNumber property value. The houseNumber property
     * @param SuggestionsGetResponse_items_houseNumber|null $value Value to set for the houseNumber property.
    */
    public function setHouseNumber(?SuggestionsGetResponse_items_houseNumber $value): void {
        $this->houseNumber = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the street property value. The street property
     * @param string|null $value Value to set for the street property.
    */
    public function setStreet(?string $value): void {
        $this->street = $value;
    }

    /**
     * Sets the zipCode property value. The zipCode property
     * @param SuggestionsGetResponse_items_zipCode|null $value Value to set for the zipCode property.
    */
    public function setZipCode(?SuggestionsGetResponse_items_zipCode $value): void {
        $this->zipCode = $value;
    }

}
