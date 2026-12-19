<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessMethodsGetResponse_items_walletRegistrations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $deviceCount The deviceCount property
    */
    private ?float $deviceCount = null;
    
    /**
     * @var array<AccessMethodsGetResponse_items_walletRegistrations_devices>|null $devices The devices property
    */
    private ?array $devices = null;
    
    /**
     * @var AccessMethodsGetResponse_items_walletRegistrations_issuedVia|null $issuedVia The issuedVia property
    */
    private ?AccessMethodsGetResponse_items_walletRegistrations_issuedVia $issuedVia = null;
    
    /**
     * @var DateTime|null $lastAddedAt The lastAddedAt property
    */
    private ?DateTime $lastAddedAt = null;
    
    /**
     * @var DateTime|null $lastSyncedAt The lastSyncedAt property
    */
    private ?DateTime $lastSyncedAt = null;
    
    /**
     * @var DateTime|null $lastUpdatedAt The lastUpdatedAt property
    */
    private ?DateTime $lastUpdatedAt = null;
    
    /**
     * @var AccessMethodsGetResponse_items_walletRegistrations_provider|null $provider The provider property
    */
    private ?AccessMethodsGetResponse_items_walletRegistrations_provider $provider = null;
    
    /**
     * Instantiates a new AccessMethodsGetResponse_items_walletRegistrations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodsGetResponse_items_walletRegistrations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodsGetResponse_items_walletRegistrations {
        return new AccessMethodsGetResponse_items_walletRegistrations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the deviceCount property value. The deviceCount property
     * @return float|null
    */
    public function getDeviceCount(): ?float {
        return $this->deviceCount;
    }

    /**
     * Gets the devices property value. The devices property
     * @return array<AccessMethodsGetResponse_items_walletRegistrations_devices>|null
    */
    public function getDevices(): ?array {
        return $this->devices;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'deviceCount' => fn(ParseNode $n) => $o->setDeviceCount($n->getFloatValue()),
            'devices' => fn(ParseNode $n) => $o->setDevices($n->getCollectionOfObjectValues([AccessMethodsGetResponse_items_walletRegistrations_devices::class, 'createFromDiscriminatorValue'])),
            'issuedVia' => fn(ParseNode $n) => $o->setIssuedVia($n->getEnumValue(AccessMethodsGetResponse_items_walletRegistrations_issuedVia::class)),
            'lastAddedAt' => fn(ParseNode $n) => $o->setLastAddedAt($n->getDateTimeValue()),
            'lastSyncedAt' => fn(ParseNode $n) => $o->setLastSyncedAt($n->getDateTimeValue()),
            'lastUpdatedAt' => fn(ParseNode $n) => $o->setLastUpdatedAt($n->getDateTimeValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(AccessMethodsGetResponse_items_walletRegistrations_provider::class)),
        ];
    }

    /**
     * Gets the issuedVia property value. The issuedVia property
     * @return AccessMethodsGetResponse_items_walletRegistrations_issuedVia|null
    */
    public function getIssuedVia(): ?AccessMethodsGetResponse_items_walletRegistrations_issuedVia {
        return $this->issuedVia;
    }

    /**
     * Gets the lastAddedAt property value. The lastAddedAt property
     * @return DateTime|null
    */
    public function getLastAddedAt(): ?DateTime {
        return $this->lastAddedAt;
    }

    /**
     * Gets the lastSyncedAt property value. The lastSyncedAt property
     * @return DateTime|null
    */
    public function getLastSyncedAt(): ?DateTime {
        return $this->lastSyncedAt;
    }

    /**
     * Gets the lastUpdatedAt property value. The lastUpdatedAt property
     * @return DateTime|null
    */
    public function getLastUpdatedAt(): ?DateTime {
        return $this->lastUpdatedAt;
    }

    /**
     * Gets the provider property value. The provider property
     * @return AccessMethodsGetResponse_items_walletRegistrations_provider|null
    */
    public function getProvider(): ?AccessMethodsGetResponse_items_walletRegistrations_provider {
        return $this->provider;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('deviceCount', $this->getDeviceCount());
        $writer->writeCollectionOfObjectValues('devices', $this->getDevices());
        $writer->writeEnumValue('issuedVia', $this->getIssuedVia());
        $writer->writeDateTimeValue('lastAddedAt', $this->getLastAddedAt());
        $writer->writeDateTimeValue('lastSyncedAt', $this->getLastSyncedAt());
        $writer->writeDateTimeValue('lastUpdatedAt', $this->getLastUpdatedAt());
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
     * Sets the deviceCount property value. The deviceCount property
     * @param float|null $value Value to set for the deviceCount property.
    */
    public function setDeviceCount(?float $value): void {
        $this->deviceCount = $value;
    }

    /**
     * Sets the devices property value. The devices property
     * @param array<AccessMethodsGetResponse_items_walletRegistrations_devices>|null $value Value to set for the devices property.
    */
    public function setDevices(?array $value): void {
        $this->devices = $value;
    }

    /**
     * Sets the issuedVia property value. The issuedVia property
     * @param AccessMethodsGetResponse_items_walletRegistrations_issuedVia|null $value Value to set for the issuedVia property.
    */
    public function setIssuedVia(?AccessMethodsGetResponse_items_walletRegistrations_issuedVia $value): void {
        $this->issuedVia = $value;
    }

    /**
     * Sets the lastAddedAt property value. The lastAddedAt property
     * @param DateTime|null $value Value to set for the lastAddedAt property.
    */
    public function setLastAddedAt(?DateTime $value): void {
        $this->lastAddedAt = $value;
    }

    /**
     * Sets the lastSyncedAt property value. The lastSyncedAt property
     * @param DateTime|null $value Value to set for the lastSyncedAt property.
    */
    public function setLastSyncedAt(?DateTime $value): void {
        $this->lastSyncedAt = $value;
    }

    /**
     * Sets the lastUpdatedAt property value. The lastUpdatedAt property
     * @param DateTime|null $value Value to set for the lastUpdatedAt property.
    */
    public function setLastUpdatedAt(?DateTime $value): void {
        $this->lastUpdatedAt = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param AccessMethodsGetResponse_items_walletRegistrations_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?AccessMethodsGetResponse_items_walletRegistrations_provider $value): void {
        $this->provider = $value;
    }

}
