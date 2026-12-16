<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\RegisterProvision;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RegisterProvisionPostResponse_tag implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $balance The balance property
    */
    private ?float $balance = null;
    
    /**
     * @var RegisterProvisionPostResponse_tag_blockedAt|null $blockedAt The blockedAt property
    */
    private ?RegisterProvisionPostResponse_tag_blockedAt $blockedAt = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var RegisterProvisionPostResponse_tag_customerId|null $customerId The customerId property
    */
    private ?RegisterProvisionPostResponse_tag_customerId $customerId = null;
    
    /**
     * @var RegisterProvisionPostResponse_tag_displayName|null $displayName The displayName property
    */
    private ?RegisterProvisionPostResponse_tag_displayName $displayName = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $uid The uid property
    */
    private ?string $uid = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new RegisterProvisionPostResponse_tag and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RegisterProvisionPostResponse_tag
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RegisterProvisionPostResponse_tag {
        return new RegisterProvisionPostResponse_tag();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the balance property value. The balance property
     * @return float|null
    */
    public function getBalance(): ?float {
        return $this->balance;
    }

    /**
     * Gets the blockedAt property value. The blockedAt property
     * @return RegisterProvisionPostResponse_tag_blockedAt|null
    */
    public function getBlockedAt(): ?RegisterProvisionPostResponse_tag_blockedAt {
        return $this->blockedAt;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return RegisterProvisionPostResponse_tag_customerId|null
    */
    public function getCustomerId(): ?RegisterProvisionPostResponse_tag_customerId {
        return $this->customerId;
    }

    /**
     * Gets the displayName property value. The displayName property
     * @return RegisterProvisionPostResponse_tag_displayName|null
    */
    public function getDisplayName(): ?RegisterProvisionPostResponse_tag_displayName {
        return $this->displayName;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'balance' => fn(ParseNode $n) => $o->setBalance($n->getFloatValue()),
            'blockedAt' => fn(ParseNode $n) => $o->setBlockedAt($n->getObjectValue([RegisterProvisionPostResponse_tag_blockedAt::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getObjectValue([RegisterProvisionPostResponse_tag_customerId::class, 'createFromDiscriminatorValue'])),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getObjectValue([RegisterProvisionPostResponse_tag_displayName::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'uid' => fn(ParseNode $n) => $o->setUid($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the uid property value. The uid property
     * @return string|null
    */
    public function getUid(): ?string {
        return $this->uid;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('balance', $this->getBalance());
        $writer->writeObjectValue('blockedAt', $this->getBlockedAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customerId', $this->getCustomerId());
        $writer->writeObjectValue('displayName', $this->getDisplayName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('uid', $this->getUid());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the balance property value. The balance property
     * @param float|null $value Value to set for the balance property.
    */
    public function setBalance(?float $value): void {
        $this->balance = $value;
    }

    /**
     * Sets the blockedAt property value. The blockedAt property
     * @param RegisterProvisionPostResponse_tag_blockedAt|null $value Value to set for the blockedAt property.
    */
    public function setBlockedAt(?RegisterProvisionPostResponse_tag_blockedAt $value): void {
        $this->blockedAt = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param RegisterProvisionPostResponse_tag_customerId|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?RegisterProvisionPostResponse_tag_customerId $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the displayName property value. The displayName property
     * @param RegisterProvisionPostResponse_tag_displayName|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?RegisterProvisionPostResponse_tag_displayName $value): void {
        $this->displayName = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the uid property value. The uid property
     * @param string|null $value Value to set for the uid property.
    */
    public function setUid(?string $value): void {
        $this->uid = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
