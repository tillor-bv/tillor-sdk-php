<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\CallCard;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\Customer;

class CallCardGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CallCardGetResponse_callPlan|null $callPlan The callPlan property
    */
    private ?CallCardGetResponse_callPlan $callPlan = null;
    
    /**
     * @var CallCardGetResponse_communicationSettings|null $communicationSettings The communicationSettings property
    */
    private ?CallCardGetResponse_communicationSettings $communicationSettings = null;
    
    /**
     * @var Customer|null $customer The customer property
    */
    private ?Customer $customer = null;
    
    /**
     * Instantiates a new CallCardGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CallCardGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CallCardGetResponse {
        return new CallCardGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the callPlan property value. The callPlan property
     * @return CallCardGetResponse_callPlan|null
    */
    public function getCallPlan(): ?CallCardGetResponse_callPlan {
        return $this->callPlan;
    }

    /**
     * Gets the communicationSettings property value. The communicationSettings property
     * @return CallCardGetResponse_communicationSettings|null
    */
    public function getCommunicationSettings(): ?CallCardGetResponse_communicationSettings {
        return $this->communicationSettings;
    }

    /**
     * Gets the customer property value. The customer property
     * @return Customer|null
    */
    public function getCustomer(): ?Customer {
        return $this->customer;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'callPlan' => fn(ParseNode $n) => $o->setCallPlan($n->getObjectValue([CallCardGetResponse_callPlan::class, 'createFromDiscriminatorValue'])),
            'communicationSettings' => fn(ParseNode $n) => $o->setCommunicationSettings($n->getObjectValue([CallCardGetResponse_communicationSettings::class, 'createFromDiscriminatorValue'])),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([Customer::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('callPlan', $this->getCallPlan());
        $writer->writeObjectValue('communicationSettings', $this->getCommunicationSettings());
        $writer->writeObjectValue('customer', $this->getCustomer());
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
     * Sets the callPlan property value. The callPlan property
     * @param CallCardGetResponse_callPlan|null $value Value to set for the callPlan property.
    */
    public function setCallPlan(?CallCardGetResponse_callPlan $value): void {
        $this->callPlan = $value;
    }

    /**
     * Sets the communicationSettings property value. The communicationSettings property
     * @param CallCardGetResponse_communicationSettings|null $value Value to set for the communicationSettings property.
    */
    public function setCommunicationSettings(?CallCardGetResponse_communicationSettings $value): void {
        $this->communicationSettings = $value;
    }

    /**
     * Sets the customer property value. The customer property
     * @param Customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?Customer $value): void {
        $this->customer = $value;
    }

}
