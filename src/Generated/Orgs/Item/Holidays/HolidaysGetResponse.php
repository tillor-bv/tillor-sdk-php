<?php

namespace Tillor\Generated\Orgs\Item\Holidays;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class HolidaysGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $countryIsoCode The countryIsoCode property
    */
    private ?string $countryIsoCode = null;
    
    /**
     * @var array<HolidaysGetResponse_items>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var string|null $languageIsoCode The languageIsoCode property
    */
    private ?string $languageIsoCode = null;
    
    /**
     * Instantiates a new HolidaysGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return HolidaysGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): HolidaysGetResponse {
        return new HolidaysGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the countryIsoCode property value. The countryIsoCode property
     * @return string|null
    */
    public function getCountryIsoCode(): ?string {
        return $this->countryIsoCode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'countryIsoCode' => fn(ParseNode $n) => $o->setCountryIsoCode($n->getStringValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([HolidaysGetResponse_items::class, 'createFromDiscriminatorValue'])),
            'languageIsoCode' => fn(ParseNode $n) => $o->setLanguageIsoCode($n->getStringValue()),
        ];
    }

    /**
     * Gets the items property value. The items property
     * @return array<HolidaysGetResponse_items>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the languageIsoCode property value. The languageIsoCode property
     * @return string|null
    */
    public function getLanguageIsoCode(): ?string {
        return $this->languageIsoCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('countryIsoCode', $this->getCountryIsoCode());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeStringValue('languageIsoCode', $this->getLanguageIsoCode());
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
     * Sets the countryIsoCode property value. The countryIsoCode property
     * @param string|null $value Value to set for the countryIsoCode property.
    */
    public function setCountryIsoCode(?string $value): void {
        $this->countryIsoCode = $value;
    }

    /**
     * Sets the items property value. The items property
     * @param array<HolidaysGetResponse_items>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the languageIsoCode property value. The languageIsoCode property
     * @param string|null $value Value to set for the languageIsoCode property.
    */
    public function setLanguageIsoCode(?string $value): void {
        $this->languageIsoCode = $value;
    }

}
