<?php

namespace Tillor\Generated\Orgs\Item\Webhooks\DeliveryStats;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeliveryStatsGetResponse_byWebhook implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var DeliveryStatsGetResponse_byWebhook_lastError|null $lastError The lastError property
    */
    private ?DeliveryStatsGetResponse_byWebhook_lastError $lastError = null;
    
    /**
     * @var DeliveryStatsGetResponse_byWebhook_lastPayload|null $lastPayload The lastPayload property
    */
    private ?DeliveryStatsGetResponse_byWebhook_lastPayload $lastPayload = null;
    
    /**
     * @var int|null $pendingRetry The pendingRetry property
    */
    private ?int $pendingRetry = null;
    
    /**
     * @var int|null $permanentlyFailed The permanentlyFailed property
    */
    private ?int $permanentlyFailed = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * @var string|null $webhookId The webhookId property
    */
    private ?string $webhookId = null;
    
    /**
     * Instantiates a new DeliveryStatsGetResponse_byWebhook and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeliveryStatsGetResponse_byWebhook
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeliveryStatsGetResponse_byWebhook {
        return new DeliveryStatsGetResponse_byWebhook();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'lastError' => fn(ParseNode $n) => $o->setLastError($n->getObjectValue([DeliveryStatsGetResponse_byWebhook_lastError::class, 'createFromDiscriminatorValue'])),
            'lastPayload' => fn(ParseNode $n) => $o->setLastPayload($n->getObjectValue([DeliveryStatsGetResponse_byWebhook_lastPayload::class, 'createFromDiscriminatorValue'])),
            'pendingRetry' => fn(ParseNode $n) => $o->setPendingRetry($n->getIntegerValue()),
            'permanentlyFailed' => fn(ParseNode $n) => $o->setPermanentlyFailed($n->getIntegerValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
            'webhookId' => fn(ParseNode $n) => $o->setWebhookId($n->getStringValue()),
        ];
    }

    /**
     * Gets the lastError property value. The lastError property
     * @return DeliveryStatsGetResponse_byWebhook_lastError|null
    */
    public function getLastError(): ?DeliveryStatsGetResponse_byWebhook_lastError {
        return $this->lastError;
    }

    /**
     * Gets the lastPayload property value. The lastPayload property
     * @return DeliveryStatsGetResponse_byWebhook_lastPayload|null
    */
    public function getLastPayload(): ?DeliveryStatsGetResponse_byWebhook_lastPayload {
        return $this->lastPayload;
    }

    /**
     * Gets the pendingRetry property value. The pendingRetry property
     * @return int|null
    */
    public function getPendingRetry(): ?int {
        return $this->pendingRetry;
    }

    /**
     * Gets the permanentlyFailed property value. The permanentlyFailed property
     * @return int|null
    */
    public function getPermanentlyFailed(): ?int {
        return $this->permanentlyFailed;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Gets the webhookId property value. The webhookId property
     * @return string|null
    */
    public function getWebhookId(): ?string {
        return $this->webhookId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeObjectValue('lastError', $this->getLastError());
        $writer->writeObjectValue('lastPayload', $this->getLastPayload());
        $writer->writeIntegerValue('pendingRetry', $this->getPendingRetry());
        $writer->writeIntegerValue('permanentlyFailed', $this->getPermanentlyFailed());
        $writer->writeStringValue('url', $this->getUrl());
        $writer->writeStringValue('webhookId', $this->getWebhookId());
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
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the lastError property value. The lastError property
     * @param DeliveryStatsGetResponse_byWebhook_lastError|null $value Value to set for the lastError property.
    */
    public function setLastError(?DeliveryStatsGetResponse_byWebhook_lastError $value): void {
        $this->lastError = $value;
    }

    /**
     * Sets the lastPayload property value. The lastPayload property
     * @param DeliveryStatsGetResponse_byWebhook_lastPayload|null $value Value to set for the lastPayload property.
    */
    public function setLastPayload(?DeliveryStatsGetResponse_byWebhook_lastPayload $value): void {
        $this->lastPayload = $value;
    }

    /**
     * Sets the pendingRetry property value. The pendingRetry property
     * @param int|null $value Value to set for the pendingRetry property.
    */
    public function setPendingRetry(?int $value): void {
        $this->pendingRetry = $value;
    }

    /**
     * Sets the permanentlyFailed property value. The permanentlyFailed property
     * @param int|null $value Value to set for the permanentlyFailed property.
    */
    public function setPermanentlyFailed(?int $value): void {
        $this->permanentlyFailed = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

    /**
     * Sets the webhookId property value. The webhookId property
     * @param string|null $value Value to set for the webhookId property.
    */
    public function setWebhookId(?string $value): void {
        $this->webhookId = $value;
    }

}
