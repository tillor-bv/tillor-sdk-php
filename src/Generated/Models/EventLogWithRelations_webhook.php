<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Only in the response when the request has `include=webhook`.
*/
class EventLogWithRelations_webhook implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $signingSecret The signingSecret property
    */
    private ?string $signingSecret = null;
    
    /**
     * @var DateTime|null $signingSecretRotatedAt The signingSecretRotatedAt property
    */
    private ?DateTime $signingSecretRotatedAt = null;
    
    /**
     * @var array<string>|null $subscribedEventKeys The subscribedEventKeys property
    */
    private ?array $subscribedEventKeys = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new EventLogWithRelations_webhook and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_webhook
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_webhook {
        return new EventLogWithRelations_webhook();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'signingSecret' => fn(ParseNode $n) => $o->setSigningSecret($n->getStringValue()),
            'signingSecretRotatedAt' => fn(ParseNode $n) => $o->setSigningSecretRotatedAt($n->getDateTimeValue()),
            'subscribedEventKeys' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSubscribedEventKeys($val);
            },
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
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
     * Gets the signingSecret property value. The signingSecret property
     * @return string|null
    */
    public function getSigningSecret(): ?string {
        return $this->signingSecret;
    }

    /**
     * Gets the signingSecretRotatedAt property value. The signingSecretRotatedAt property
     * @return DateTime|null
    */
    public function getSigningSecretRotatedAt(): ?DateTime {
        return $this->signingSecretRotatedAt;
    }

    /**
     * Gets the subscribedEventKeys property value. The subscribedEventKeys property
     * @return array<string>|null
    */
    public function getSubscribedEventKeys(): ?array {
        return $this->subscribedEventKeys;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('signingSecret', $this->getSigningSecret());
        $writer->writeDateTimeValue('signingSecretRotatedAt', $this->getSigningSecretRotatedAt());
        $writer->writeCollectionOfPrimitiveValues('subscribedEventKeys', $this->getSubscribedEventKeys());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the signingSecret property value. The signingSecret property
     * @param string|null $value Value to set for the signingSecret property.
    */
    public function setSigningSecret(?string $value): void {
        $this->signingSecret = $value;
    }

    /**
     * Sets the signingSecretRotatedAt property value. The signingSecretRotatedAt property
     * @param DateTime|null $value Value to set for the signingSecretRotatedAt property.
    */
    public function setSigningSecretRotatedAt(?DateTime $value): void {
        $this->signingSecretRotatedAt = $value;
    }

    /**
     * Sets the subscribedEventKeys property value. The subscribedEventKeys property
     * @param array<string>|null $value Value to set for the subscribedEventKeys property.
    */
    public function setSubscribedEventKeys(?array $value): void {
        $this->subscribedEventKeys = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
