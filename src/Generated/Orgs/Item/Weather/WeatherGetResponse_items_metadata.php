<?php

namespace Tillor\Generated\Orgs\Item\Weather;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WeatherGetResponse_items_metadata implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var WeatherGetResponse_items_metadata_api|null $api The api property
    */
    private ?WeatherGetResponse_items_metadata_api $api = null;
    
    /**
     * @var string|null $provider The provider property
    */
    private ?string $provider = null;
    
    /**
     * @var WeatherGetResponse_items_metadata_sourceType|null $sourceType The sourceType property
    */
    private ?WeatherGetResponse_items_metadata_sourceType $sourceType = null;
    
    /**
     * Instantiates a new WeatherGetResponse_items_metadata and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WeatherGetResponse_items_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WeatherGetResponse_items_metadata {
        return new WeatherGetResponse_items_metadata();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the api property value. The api property
     * @return WeatherGetResponse_items_metadata_api|null
    */
    public function getApi(): ?WeatherGetResponse_items_metadata_api {
        return $this->api;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'api' => fn(ParseNode $n) => $o->setApi($n->getEnumValue(WeatherGetResponse_items_metadata_api::class)),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'sourceType' => fn(ParseNode $n) => $o->setSourceType($n->getEnumValue(WeatherGetResponse_items_metadata_sourceType::class)),
        ];
    }

    /**
     * Gets the provider property value. The provider property
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the sourceType property value. The sourceType property
     * @return WeatherGetResponse_items_metadata_sourceType|null
    */
    public function getSourceType(): ?WeatherGetResponse_items_metadata_sourceType {
        return $this->sourceType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('api', $this->getApi());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeEnumValue('sourceType', $this->getSourceType());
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
     * Sets the api property value. The api property
     * @param WeatherGetResponse_items_metadata_api|null $value Value to set for the api property.
    */
    public function setApi(?WeatherGetResponse_items_metadata_api $value): void {
        $this->api = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the sourceType property value. The sourceType property
     * @param WeatherGetResponse_items_metadata_sourceType|null $value Value to set for the sourceType property.
    */
    public function setSourceType(?WeatherGetResponse_items_metadata_sourceType $value): void {
        $this->sourceType = $value;
    }

}
