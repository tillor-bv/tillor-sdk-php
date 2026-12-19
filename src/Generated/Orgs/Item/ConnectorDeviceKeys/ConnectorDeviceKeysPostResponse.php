<?php

namespace Tillor\Generated\Orgs\Item\ConnectorDeviceKeys;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConnectorDeviceKeysPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $adoptedById The adoptedById property
    */
    private ?string $adoptedById = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $deviceId The deviceId property
    */
    private ?string $deviceId = null;
    
    /**
     * @var string|null $fingerprint The fingerprint property
    */
    private ?string $fingerprint = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastHeartbeatAt The lastHeartbeatAt property
    */
    private ?DateTime $lastHeartbeatAt = null;
    
    /**
     * @var DateTime|null $lastProofAt The lastProofAt property
    */
    private ?DateTime $lastProofAt = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $publicKey The publicKey property
    */
    private ?string $publicKey = null;
    
    /**
     * @var DateTime|null $revokedAt The revokedAt property
    */
    private ?DateTime $revokedAt = null;
    
    /**
     * @var string|null $userId The userId property
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new ConnectorDeviceKeysPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConnectorDeviceKeysPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConnectorDeviceKeysPostResponse {
        return new ConnectorDeviceKeysPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the adoptedById property value. The adoptedById property
     * @return string|null
    */
    public function getAdoptedById(): ?string {
        return $this->adoptedById;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the deviceId property value. The deviceId property
     * @return string|null
    */
    public function getDeviceId(): ?string {
        return $this->deviceId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'adoptedById' => fn(ParseNode $n) => $o->setAdoptedById($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'deviceId' => fn(ParseNode $n) => $o->setDeviceId($n->getStringValue()),
            'fingerprint' => fn(ParseNode $n) => $o->setFingerprint($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastHeartbeatAt' => fn(ParseNode $n) => $o->setLastHeartbeatAt($n->getDateTimeValue()),
            'lastProofAt' => fn(ParseNode $n) => $o->setLastProofAt($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'publicKey' => fn(ParseNode $n) => $o->setPublicKey($n->getStringValue()),
            'revokedAt' => fn(ParseNode $n) => $o->setRevokedAt($n->getDateTimeValue()),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
        ];
    }

    /**
     * Gets the fingerprint property value. The fingerprint property
     * @return string|null
    */
    public function getFingerprint(): ?string {
        return $this->fingerprint;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastHeartbeatAt property value. The lastHeartbeatAt property
     * @return DateTime|null
    */
    public function getLastHeartbeatAt(): ?DateTime {
        return $this->lastHeartbeatAt;
    }

    /**
     * Gets the lastProofAt property value. The lastProofAt property
     * @return DateTime|null
    */
    public function getLastProofAt(): ?DateTime {
        return $this->lastProofAt;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the publicKey property value. The publicKey property
     * @return string|null
    */
    public function getPublicKey(): ?string {
        return $this->publicKey;
    }

    /**
     * Gets the revokedAt property value. The revokedAt property
     * @return DateTime|null
    */
    public function getRevokedAt(): ?DateTime {
        return $this->revokedAt;
    }

    /**
     * Gets the userId property value. The userId property
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('adoptedById', $this->getAdoptedById());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('deviceId', $this->getDeviceId());
        $writer->writeStringValue('fingerprint', $this->getFingerprint());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastHeartbeatAt', $this->getLastHeartbeatAt());
        $writer->writeDateTimeValue('lastProofAt', $this->getLastProofAt());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('publicKey', $this->getPublicKey());
        $writer->writeDateTimeValue('revokedAt', $this->getRevokedAt());
        $writer->writeStringValue('userId', $this->getUserId());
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
     * Sets the adoptedById property value. The adoptedById property
     * @param string|null $value Value to set for the adoptedById property.
    */
    public function setAdoptedById(?string $value): void {
        $this->adoptedById = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the deviceId property value. The deviceId property
     * @param string|null $value Value to set for the deviceId property.
    */
    public function setDeviceId(?string $value): void {
        $this->deviceId = $value;
    }

    /**
     * Sets the fingerprint property value. The fingerprint property
     * @param string|null $value Value to set for the fingerprint property.
    */
    public function setFingerprint(?string $value): void {
        $this->fingerprint = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastHeartbeatAt property value. The lastHeartbeatAt property
     * @param DateTime|null $value Value to set for the lastHeartbeatAt property.
    */
    public function setLastHeartbeatAt(?DateTime $value): void {
        $this->lastHeartbeatAt = $value;
    }

    /**
     * Sets the lastProofAt property value. The lastProofAt property
     * @param DateTime|null $value Value to set for the lastProofAt property.
    */
    public function setLastProofAt(?DateTime $value): void {
        $this->lastProofAt = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the publicKey property value. The publicKey property
     * @param string|null $value Value to set for the publicKey property.
    */
    public function setPublicKey(?string $value): void {
        $this->publicKey = $value;
    }

    /**
     * Sets the revokedAt property value. The revokedAt property
     * @param DateTime|null $value Value to set for the revokedAt property.
    */
    public function setRevokedAt(?DateTime $value): void {
        $this->revokedAt = $value;
    }

    /**
     * Sets the userId property value. The userId property
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

}
