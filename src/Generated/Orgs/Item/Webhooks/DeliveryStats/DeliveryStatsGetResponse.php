<?php

namespace Tillor\Generated\Orgs\Item\Webhooks\DeliveryStats;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeliveryStatsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<DeliveryStatsGetResponse_byWebhook>|null $byWebhook The byWebhook property
    */
    private ?array $byWebhook = null;
    
    /**
     * @var int|null $pendingRetry The pendingRetry property
    */
    private ?int $pendingRetry = null;
    
    /**
     * @var int|null $permanentlyFailed The permanentlyFailed property
    */
    private ?int $permanentlyFailed = null;
    
    /**
     * Instantiates a new DeliveryStatsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeliveryStatsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeliveryStatsGetResponse {
        return new DeliveryStatsGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the byWebhook property value. The byWebhook property
     * @return array<DeliveryStatsGetResponse_byWebhook>|null
    */
    public function getByWebhook(): ?array {
        return $this->byWebhook;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'byWebhook' => fn(ParseNode $n) => $o->setByWebhook($n->getCollectionOfObjectValues([DeliveryStatsGetResponse_byWebhook::class, 'createFromDiscriminatorValue'])),
            'pendingRetry' => fn(ParseNode $n) => $o->setPendingRetry($n->getIntegerValue()),
            'permanentlyFailed' => fn(ParseNode $n) => $o->setPermanentlyFailed($n->getIntegerValue()),
        ];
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('byWebhook', $this->getByWebhook());
        $writer->writeIntegerValue('pendingRetry', $this->getPendingRetry());
        $writer->writeIntegerValue('permanentlyFailed', $this->getPermanentlyFailed());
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
     * Sets the byWebhook property value. The byWebhook property
     * @param array<DeliveryStatsGetResponse_byWebhook>|null $value Value to set for the byWebhook property.
    */
    public function setByWebhook(?array $value): void {
        $this->byWebhook = $value;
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

}
