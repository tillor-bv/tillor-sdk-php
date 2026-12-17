<?php

namespace Tillor\Generated\Orgs\Item\Webhooks\RetryDeliveries;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes RetryDeliveriesPostResponseMember1, RetryDeliveriesPostResponseMember2
*/
class RetryDeliveriesPostResponse implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var RetryDeliveriesPostResponseMember1|null $retryDeliveriesPostResponseMember1 Composed type representation for type RetryDeliveriesPostResponseMember1
    */
    private ?RetryDeliveriesPostResponseMember1 $retryDeliveriesPostResponseMember1 = null;
    
    /**
     * @var RetryDeliveriesPostResponseMember2|null $retryDeliveriesPostResponseMember2 Composed type representation for type RetryDeliveriesPostResponseMember2
    */
    private ?RetryDeliveriesPostResponseMember2 $retryDeliveriesPostResponseMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RetryDeliveriesPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RetryDeliveriesPostResponse {
        $result = new RetryDeliveriesPostResponse();
        $result->setRetryDeliveriesPostResponseMember1(new RetryDeliveriesPostResponseMember1());
        $result->setRetryDeliveriesPostResponseMember2(new RetryDeliveriesPostResponseMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getRetryDeliveriesPostResponseMember1() !== null || $this->getRetryDeliveriesPostResponseMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getRetryDeliveriesPostResponseMember1(), $this->getRetryDeliveriesPostResponseMember2());
        }
        return [];
    }

    /**
     * Gets the retryDeliveriesPostResponseMember1 property value. Composed type representation for type RetryDeliveriesPostResponseMember1
     * @return RetryDeliveriesPostResponseMember1|null
    */
    public function getRetryDeliveriesPostResponseMember1(): ?RetryDeliveriesPostResponseMember1 {
        return $this->retryDeliveriesPostResponseMember1;
    }

    /**
     * Gets the retryDeliveriesPostResponseMember2 property value. Composed type representation for type RetryDeliveriesPostResponseMember2
     * @return RetryDeliveriesPostResponseMember2|null
    */
    public function getRetryDeliveriesPostResponseMember2(): ?RetryDeliveriesPostResponseMember2 {
        return $this->retryDeliveriesPostResponseMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getRetryDeliveriesPostResponseMember1(), $this->getRetryDeliveriesPostResponseMember2());
    }

    /**
     * Sets the retryDeliveriesPostResponseMember1 property value. Composed type representation for type RetryDeliveriesPostResponseMember1
     * @param RetryDeliveriesPostResponseMember1|null $value Value to set for the retryDeliveriesPostResponseMember1 property.
    */
    public function setRetryDeliveriesPostResponseMember1(?RetryDeliveriesPostResponseMember1 $value): void {
        $this->retryDeliveriesPostResponseMember1 = $value;
    }

    /**
     * Sets the retryDeliveriesPostResponseMember2 property value. Composed type representation for type RetryDeliveriesPostResponseMember2
     * @param RetryDeliveriesPostResponseMember2|null $value Value to set for the retryDeliveriesPostResponseMember2 property.
    */
    public function setRetryDeliveriesPostResponseMember2(?RetryDeliveriesPostResponseMember2 $value): void {
        $this->retryDeliveriesPostResponseMember2 = $value;
    }

}
