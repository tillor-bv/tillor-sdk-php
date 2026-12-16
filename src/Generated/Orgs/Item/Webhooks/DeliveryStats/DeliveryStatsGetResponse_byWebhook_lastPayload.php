<?php

namespace Tillor\Generated\Orgs\Item\Webhooks\DeliveryStats;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DeliveryStatsGetResponse_byWebhook_lastPayloadMember1, string
*/
class DeliveryStatsGetResponse_byWebhook_lastPayload implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DeliveryStatsGetResponse_byWebhook_lastPayloadMember1|null $deliveryStatsGetResponse_byWebhook_lastPayloadMember1 Composed type representation for type DeliveryStatsGetResponse_byWebhook_lastPayloadMember1
    */
    private ?DeliveryStatsGetResponse_byWebhook_lastPayloadMember1 $deliveryStatsGetResponse_byWebhook_lastPayloadMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeliveryStatsGetResponse_byWebhook_lastPayload
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeliveryStatsGetResponse_byWebhook_lastPayload {
        $result = new DeliveryStatsGetResponse_byWebhook_lastPayload();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setDeliveryStatsGetResponseByWebhookLastPayloadMember1(new DeliveryStatsGetResponse_byWebhook_lastPayloadMember1());
        }
        return $result;
    }

    /**
     * Gets the deliveryStatsGetResponse_byWebhook_lastPayloadMember1 property value. Composed type representation for type DeliveryStatsGetResponse_byWebhook_lastPayloadMember1
     * @return DeliveryStatsGetResponse_byWebhook_lastPayloadMember1|null
    */
    public function getDeliveryStatsGetResponseByWebhookLastPayloadMember1(): ?DeliveryStatsGetResponse_byWebhook_lastPayloadMember1 {
        return $this->deliveryStatsGetResponse_byWebhook_lastPayloadMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDeliveryStatsGetResponseByWebhookLastPayloadMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDeliveryStatsGetResponseByWebhookLastPayloadMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getDeliveryStatsGetResponseByWebhookLastPayloadMember1());
        }
    }

    /**
     * Sets the deliveryStatsGetResponse_byWebhook_lastPayloadMember1 property value. Composed type representation for type DeliveryStatsGetResponse_byWebhook_lastPayloadMember1
     * @param DeliveryStatsGetResponse_byWebhook_lastPayloadMember1|null $value Value to set for the deliveryStatsGetResponse_byWebhook_lastPayloadMember1 property.
    */
    public function setDeliveryStatsGetResponseByWebhookLastPayloadMember1(?DeliveryStatsGetResponse_byWebhook_lastPayloadMember1 $value): void {
        $this->deliveryStatsGetResponse_byWebhook_lastPayloadMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
