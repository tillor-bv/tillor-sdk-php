<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WalletPass implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $accessMethodId The accessMethodId property
    */
    private ?string $accessMethodId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $appleLastRegisteredAt The appleLastRegisteredAt property
    */
    private ?DateTime $appleLastRegisteredAt = null;
    
    /**
     * @var DateTime|null $appleLastUnregisteredAt The appleLastUnregisteredAt property
    */
    private ?DateTime $appleLastUnregisteredAt = null;
    
    /**
     * @var string|null $authenticationToken The authenticationToken property
    */
    private ?string $authenticationToken = null;
    
    /**
     * @var string|null $contentFingerprint The contentFingerprint property
    */
    private ?string $contentFingerprint = null;
    
    /**
     * @var string|null $contentVersion The contentVersion property
    */
    private ?string $contentVersion = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $deviceBrowser The deviceBrowser property
    */
    private ?string $deviceBrowser = null;
    
    /**
     * @var string|null $deviceModel The deviceModel property
    */
    private ?string $deviceModel = null;
    
    /**
     * @var string|null $deviceName The deviceName property
    */
    private ?string $deviceName = null;
    
    /**
     * @var string|null $deviceOs The deviceOs property
    */
    private ?string $deviceOs = null;
    
    /**
     * @var string|null $devicePlatform The devicePlatform property
    */
    private ?string $devicePlatform = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $issuedUserAgent The issuedUserAgent property
    */
    private ?string $issuedUserAgent = null;
    
    /**
     * @var WalletPass_issuedVia|null $issuedVia The issuedVia property
    */
    private ?WalletPass_issuedVia $issuedVia = null;
    
    /**
     * @var WalletPass_kind|null $kind The kind property
    */
    private ?WalletPass_kind $kind = null;
    
    /**
     * @var string|null $nfcTagId The nfcTagId property
    */
    private ?string $nfcTagId = null;
    
    /**
     * @var string|null $passTypeIdentifier The passTypeIdentifier property
    */
    private ?string $passTypeIdentifier = null;
    
    /**
     * @var WalletPass_provider|null $provider The provider property
    */
    private ?WalletPass_provider $provider = null;
    
    /**
     * @var string|null $serialNumber The serialNumber property
    */
    private ?string $serialNumber = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $websiteShortCode The websiteShortCode property
    */
    private ?string $websiteShortCode = null;
    
    /**
     * Instantiates a new WalletPass and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WalletPass
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WalletPass {
        return new WalletPass();
    }

    /**
     * Gets the accessMethodId property value. The accessMethodId property
     * @return string|null
    */
    public function getAccessMethodId(): ?string {
        return $this->accessMethodId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the appleLastRegisteredAt property value. The appleLastRegisteredAt property
     * @return DateTime|null
    */
    public function getAppleLastRegisteredAt(): ?DateTime {
        return $this->appleLastRegisteredAt;
    }

    /**
     * Gets the appleLastUnregisteredAt property value. The appleLastUnregisteredAt property
     * @return DateTime|null
    */
    public function getAppleLastUnregisteredAt(): ?DateTime {
        return $this->appleLastUnregisteredAt;
    }

    /**
     * Gets the authenticationToken property value. The authenticationToken property
     * @return string|null
    */
    public function getAuthenticationToken(): ?string {
        return $this->authenticationToken;
    }

    /**
     * Gets the contentFingerprint property value. The contentFingerprint property
     * @return string|null
    */
    public function getContentFingerprint(): ?string {
        return $this->contentFingerprint;
    }

    /**
     * Gets the contentVersion property value. The contentVersion property
     * @return string|null
    */
    public function getContentVersion(): ?string {
        return $this->contentVersion;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the deviceBrowser property value. The deviceBrowser property
     * @return string|null
    */
    public function getDeviceBrowser(): ?string {
        return $this->deviceBrowser;
    }

    /**
     * Gets the deviceModel property value. The deviceModel property
     * @return string|null
    */
    public function getDeviceModel(): ?string {
        return $this->deviceModel;
    }

    /**
     * Gets the deviceName property value. The deviceName property
     * @return string|null
    */
    public function getDeviceName(): ?string {
        return $this->deviceName;
    }

    /**
     * Gets the deviceOs property value. The deviceOs property
     * @return string|null
    */
    public function getDeviceOs(): ?string {
        return $this->deviceOs;
    }

    /**
     * Gets the devicePlatform property value. The devicePlatform property
     * @return string|null
    */
    public function getDevicePlatform(): ?string {
        return $this->devicePlatform;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessMethodId' => fn(ParseNode $n) => $o->setAccessMethodId($n->getStringValue()),
            'appleLastRegisteredAt' => fn(ParseNode $n) => $o->setAppleLastRegisteredAt($n->getDateTimeValue()),
            'appleLastUnregisteredAt' => fn(ParseNode $n) => $o->setAppleLastUnregisteredAt($n->getDateTimeValue()),
            'authenticationToken' => fn(ParseNode $n) => $o->setAuthenticationToken($n->getStringValue()),
            'contentFingerprint' => fn(ParseNode $n) => $o->setContentFingerprint($n->getStringValue()),
            'contentVersion' => fn(ParseNode $n) => $o->setContentVersion($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'deviceBrowser' => fn(ParseNode $n) => $o->setDeviceBrowser($n->getStringValue()),
            'deviceModel' => fn(ParseNode $n) => $o->setDeviceModel($n->getStringValue()),
            'deviceName' => fn(ParseNode $n) => $o->setDeviceName($n->getStringValue()),
            'deviceOs' => fn(ParseNode $n) => $o->setDeviceOs($n->getStringValue()),
            'devicePlatform' => fn(ParseNode $n) => $o->setDevicePlatform($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'issuedUserAgent' => fn(ParseNode $n) => $o->setIssuedUserAgent($n->getStringValue()),
            'issuedVia' => fn(ParseNode $n) => $o->setIssuedVia($n->getEnumValue(WalletPass_issuedVia::class)),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(WalletPass_kind::class)),
            'nfcTagId' => fn(ParseNode $n) => $o->setNfcTagId($n->getStringValue()),
            'passTypeIdentifier' => fn(ParseNode $n) => $o->setPassTypeIdentifier($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(WalletPass_provider::class)),
            'serialNumber' => fn(ParseNode $n) => $o->setSerialNumber($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'websiteShortCode' => fn(ParseNode $n) => $o->setWebsiteShortCode($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the issuedUserAgent property value. The issuedUserAgent property
     * @return string|null
    */
    public function getIssuedUserAgent(): ?string {
        return $this->issuedUserAgent;
    }

    /**
     * Gets the issuedVia property value. The issuedVia property
     * @return WalletPass_issuedVia|null
    */
    public function getIssuedVia(): ?WalletPass_issuedVia {
        return $this->issuedVia;
    }

    /**
     * Gets the kind property value. The kind property
     * @return WalletPass_kind|null
    */
    public function getKind(): ?WalletPass_kind {
        return $this->kind;
    }

    /**
     * Gets the nfcTagId property value. The nfcTagId property
     * @return string|null
    */
    public function getNfcTagId(): ?string {
        return $this->nfcTagId;
    }

    /**
     * Gets the passTypeIdentifier property value. The passTypeIdentifier property
     * @return string|null
    */
    public function getPassTypeIdentifier(): ?string {
        return $this->passTypeIdentifier;
    }

    /**
     * Gets the provider property value. The provider property
     * @return WalletPass_provider|null
    */
    public function getProvider(): ?WalletPass_provider {
        return $this->provider;
    }

    /**
     * Gets the serialNumber property value. The serialNumber property
     * @return string|null
    */
    public function getSerialNumber(): ?string {
        return $this->serialNumber;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the websiteShortCode property value. The websiteShortCode property
     * @return string|null
    */
    public function getWebsiteShortCode(): ?string {
        return $this->websiteShortCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('accessMethodId', $this->getAccessMethodId());
        $writer->writeDateTimeValue('appleLastRegisteredAt', $this->getAppleLastRegisteredAt());
        $writer->writeDateTimeValue('appleLastUnregisteredAt', $this->getAppleLastUnregisteredAt());
        $writer->writeStringValue('authenticationToken', $this->getAuthenticationToken());
        $writer->writeStringValue('contentFingerprint', $this->getContentFingerprint());
        $writer->writeStringValue('contentVersion', $this->getContentVersion());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('deviceBrowser', $this->getDeviceBrowser());
        $writer->writeStringValue('deviceModel', $this->getDeviceModel());
        $writer->writeStringValue('deviceName', $this->getDeviceName());
        $writer->writeStringValue('deviceOs', $this->getDeviceOs());
        $writer->writeStringValue('devicePlatform', $this->getDevicePlatform());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('issuedUserAgent', $this->getIssuedUserAgent());
        $writer->writeEnumValue('issuedVia', $this->getIssuedVia());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('nfcTagId', $this->getNfcTagId());
        $writer->writeStringValue('passTypeIdentifier', $this->getPassTypeIdentifier());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeStringValue('serialNumber', $this->getSerialNumber());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('websiteShortCode', $this->getWebsiteShortCode());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessMethodId property value. The accessMethodId property
     * @param string|null $value Value to set for the accessMethodId property.
    */
    public function setAccessMethodId(?string $value): void {
        $this->accessMethodId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the appleLastRegisteredAt property value. The appleLastRegisteredAt property
     * @param DateTime|null $value Value to set for the appleLastRegisteredAt property.
    */
    public function setAppleLastRegisteredAt(?DateTime $value): void {
        $this->appleLastRegisteredAt = $value;
    }

    /**
     * Sets the appleLastUnregisteredAt property value. The appleLastUnregisteredAt property
     * @param DateTime|null $value Value to set for the appleLastUnregisteredAt property.
    */
    public function setAppleLastUnregisteredAt(?DateTime $value): void {
        $this->appleLastUnregisteredAt = $value;
    }

    /**
     * Sets the authenticationToken property value. The authenticationToken property
     * @param string|null $value Value to set for the authenticationToken property.
    */
    public function setAuthenticationToken(?string $value): void {
        $this->authenticationToken = $value;
    }

    /**
     * Sets the contentFingerprint property value. The contentFingerprint property
     * @param string|null $value Value to set for the contentFingerprint property.
    */
    public function setContentFingerprint(?string $value): void {
        $this->contentFingerprint = $value;
    }

    /**
     * Sets the contentVersion property value. The contentVersion property
     * @param string|null $value Value to set for the contentVersion property.
    */
    public function setContentVersion(?string $value): void {
        $this->contentVersion = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the deviceBrowser property value. The deviceBrowser property
     * @param string|null $value Value to set for the deviceBrowser property.
    */
    public function setDeviceBrowser(?string $value): void {
        $this->deviceBrowser = $value;
    }

    /**
     * Sets the deviceModel property value. The deviceModel property
     * @param string|null $value Value to set for the deviceModel property.
    */
    public function setDeviceModel(?string $value): void {
        $this->deviceModel = $value;
    }

    /**
     * Sets the deviceName property value. The deviceName property
     * @param string|null $value Value to set for the deviceName property.
    */
    public function setDeviceName(?string $value): void {
        $this->deviceName = $value;
    }

    /**
     * Sets the deviceOs property value. The deviceOs property
     * @param string|null $value Value to set for the deviceOs property.
    */
    public function setDeviceOs(?string $value): void {
        $this->deviceOs = $value;
    }

    /**
     * Sets the devicePlatform property value. The devicePlatform property
     * @param string|null $value Value to set for the devicePlatform property.
    */
    public function setDevicePlatform(?string $value): void {
        $this->devicePlatform = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the issuedUserAgent property value. The issuedUserAgent property
     * @param string|null $value Value to set for the issuedUserAgent property.
    */
    public function setIssuedUserAgent(?string $value): void {
        $this->issuedUserAgent = $value;
    }

    /**
     * Sets the issuedVia property value. The issuedVia property
     * @param WalletPass_issuedVia|null $value Value to set for the issuedVia property.
    */
    public function setIssuedVia(?WalletPass_issuedVia $value): void {
        $this->issuedVia = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param WalletPass_kind|null $value Value to set for the kind property.
    */
    public function setKind(?WalletPass_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the nfcTagId property value. The nfcTagId property
     * @param string|null $value Value to set for the nfcTagId property.
    */
    public function setNfcTagId(?string $value): void {
        $this->nfcTagId = $value;
    }

    /**
     * Sets the passTypeIdentifier property value. The passTypeIdentifier property
     * @param string|null $value Value to set for the passTypeIdentifier property.
    */
    public function setPassTypeIdentifier(?string $value): void {
        $this->passTypeIdentifier = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param WalletPass_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?WalletPass_provider $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the serialNumber property value. The serialNumber property
     * @param string|null $value Value to set for the serialNumber property.
    */
    public function setSerialNumber(?string $value): void {
        $this->serialNumber = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the websiteShortCode property value. The websiteShortCode property
     * @param string|null $value Value to set for the websiteShortCode property.
    */
    public function setWebsiteShortCode(?string $value): void {
        $this->websiteShortCode = $value;
    }

    /**
     * Gets the deviceRawData property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getDeviceRawData(): mixed {
        return $this->additionalData['deviceRawData'] ?? null;
    }

    /**
     * Sets the deviceRawData property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the deviceRawData property.
    */
    public function setDeviceRawData(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['deviceRawData'] = $value;
    }

}
