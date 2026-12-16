<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ActivityGetResponse_addedFrom implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ActivityGetResponse_addedFrom_brand|null $brand The brand property
    */
    private ?ActivityGetResponse_addedFrom_brand $brand = null;
    
    /**
     * @var ActivityGetResponse_addedFrom_browser|null $browser The browser property
    */
    private ?ActivityGetResponse_addedFrom_browser $browser = null;
    
    /**
     * @var ActivityGetResponse_addedFrom_model|null $model The model property
    */
    private ?ActivityGetResponse_addedFrom_model $model = null;
    
    /**
     * @var DateTime|null $occurredAt The occurredAt property
    */
    private ?DateTime $occurredAt = null;
    
    /**
     * @var ActivityGetResponse_addedFrom_osVersion|null $osVersion The osVersion property
    */
    private ?ActivityGetResponse_addedFrom_osVersion $osVersion = null;
    
    /**
     * @var ActivityGetResponse_addedFrom_platform|null $platform The platform property
    */
    private ?ActivityGetResponse_addedFrom_platform $platform = null;
    
    /**
     * @var ActivityGetResponse_addedFrom_provider|null $provider The provider property
    */
    private ?ActivityGetResponse_addedFrom_provider $provider = null;
    
    /**
     * Instantiates a new ActivityGetResponse_addedFrom and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_addedFrom
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_addedFrom {
        return new ActivityGetResponse_addedFrom();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the brand property value. The brand property
     * @return ActivityGetResponse_addedFrom_brand|null
    */
    public function getBrand(): ?ActivityGetResponse_addedFrom_brand {
        return $this->brand;
    }

    /**
     * Gets the browser property value. The browser property
     * @return ActivityGetResponse_addedFrom_browser|null
    */
    public function getBrowser(): ?ActivityGetResponse_addedFrom_browser {
        return $this->browser;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'brand' => fn(ParseNode $n) => $o->setBrand($n->getObjectValue([ActivityGetResponse_addedFrom_brand::class, 'createFromDiscriminatorValue'])),
            'browser' => fn(ParseNode $n) => $o->setBrowser($n->getObjectValue([ActivityGetResponse_addedFrom_browser::class, 'createFromDiscriminatorValue'])),
            'model' => fn(ParseNode $n) => $o->setModel($n->getObjectValue([ActivityGetResponse_addedFrom_model::class, 'createFromDiscriminatorValue'])),
            'occurredAt' => fn(ParseNode $n) => $o->setOccurredAt($n->getDateTimeValue()),
            'osVersion' => fn(ParseNode $n) => $o->setOsVersion($n->getObjectValue([ActivityGetResponse_addedFrom_osVersion::class, 'createFromDiscriminatorValue'])),
            'platform' => fn(ParseNode $n) => $o->setPlatform($n->getObjectValue([ActivityGetResponse_addedFrom_platform::class, 'createFromDiscriminatorValue'])),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(ActivityGetResponse_addedFrom_provider::class)),
        ];
    }

    /**
     * Gets the model property value. The model property
     * @return ActivityGetResponse_addedFrom_model|null
    */
    public function getModel(): ?ActivityGetResponse_addedFrom_model {
        return $this->model;
    }

    /**
     * Gets the occurredAt property value. The occurredAt property
     * @return DateTime|null
    */
    public function getOccurredAt(): ?DateTime {
        return $this->occurredAt;
    }

    /**
     * Gets the osVersion property value. The osVersion property
     * @return ActivityGetResponse_addedFrom_osVersion|null
    */
    public function getOsVersion(): ?ActivityGetResponse_addedFrom_osVersion {
        return $this->osVersion;
    }

    /**
     * Gets the platform property value. The platform property
     * @return ActivityGetResponse_addedFrom_platform|null
    */
    public function getPlatform(): ?ActivityGetResponse_addedFrom_platform {
        return $this->platform;
    }

    /**
     * Gets the provider property value. The provider property
     * @return ActivityGetResponse_addedFrom_provider|null
    */
    public function getProvider(): ?ActivityGetResponse_addedFrom_provider {
        return $this->provider;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('brand', $this->getBrand());
        $writer->writeObjectValue('browser', $this->getBrowser());
        $writer->writeObjectValue('model', $this->getModel());
        $writer->writeDateTimeValue('occurredAt', $this->getOccurredAt());
        $writer->writeObjectValue('osVersion', $this->getOsVersion());
        $writer->writeObjectValue('platform', $this->getPlatform());
        $writer->writeEnumValue('provider', $this->getProvider());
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
     * Sets the brand property value. The brand property
     * @param ActivityGetResponse_addedFrom_brand|null $value Value to set for the brand property.
    */
    public function setBrand(?ActivityGetResponse_addedFrom_brand $value): void {
        $this->brand = $value;
    }

    /**
     * Sets the browser property value. The browser property
     * @param ActivityGetResponse_addedFrom_browser|null $value Value to set for the browser property.
    */
    public function setBrowser(?ActivityGetResponse_addedFrom_browser $value): void {
        $this->browser = $value;
    }

    /**
     * Sets the model property value. The model property
     * @param ActivityGetResponse_addedFrom_model|null $value Value to set for the model property.
    */
    public function setModel(?ActivityGetResponse_addedFrom_model $value): void {
        $this->model = $value;
    }

    /**
     * Sets the occurredAt property value. The occurredAt property
     * @param DateTime|null $value Value to set for the occurredAt property.
    */
    public function setOccurredAt(?DateTime $value): void {
        $this->occurredAt = $value;
    }

    /**
     * Sets the osVersion property value. The osVersion property
     * @param ActivityGetResponse_addedFrom_osVersion|null $value Value to set for the osVersion property.
    */
    public function setOsVersion(?ActivityGetResponse_addedFrom_osVersion $value): void {
        $this->osVersion = $value;
    }

    /**
     * Sets the platform property value. The platform property
     * @param ActivityGetResponse_addedFrom_platform|null $value Value to set for the platform property.
    */
    public function setPlatform(?ActivityGetResponse_addedFrom_platform $value): void {
        $this->platform = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param ActivityGetResponse_addedFrom_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?ActivityGetResponse_addedFrom_provider $value): void {
        $this->provider = $value;
    }

}
