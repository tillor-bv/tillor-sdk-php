<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\CallCard;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CallCardGetResponse_callPlan implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoVoicemailConfigured The autoVoicemailConfigured property
    */
    private ?bool $autoVoicemailConfigured = null;
    
    /**
     * @var bool|null $staticCallRoutingConfigured The staticCallRoutingConfigured property
    */
    private ?bool $staticCallRoutingConfigured = null;
    
    /**
     * Instantiates a new CallCardGetResponse_callPlan and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CallCardGetResponse_callPlan
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CallCardGetResponse_callPlan {
        return new CallCardGetResponse_callPlan();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoVoicemailConfigured property value. The autoVoicemailConfigured property
     * @return bool|null
    */
    public function getAutoVoicemailConfigured(): ?bool {
        return $this->autoVoicemailConfigured;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoVoicemailConfigured' => fn(ParseNode $n) => $o->setAutoVoicemailConfigured($n->getBooleanValue()),
            'staticCallRoutingConfigured' => fn(ParseNode $n) => $o->setStaticCallRoutingConfigured($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the staticCallRoutingConfigured property value. The staticCallRoutingConfigured property
     * @return bool|null
    */
    public function getStaticCallRoutingConfigured(): ?bool {
        return $this->staticCallRoutingConfigured;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoVoicemailConfigured', $this->getAutoVoicemailConfigured());
        $writer->writeBooleanValue('staticCallRoutingConfigured', $this->getStaticCallRoutingConfigured());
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
     * Sets the autoVoicemailConfigured property value. The autoVoicemailConfigured property
     * @param bool|null $value Value to set for the autoVoicemailConfigured property.
    */
    public function setAutoVoicemailConfigured(?bool $value): void {
        $this->autoVoicemailConfigured = $value;
    }

    /**
     * Sets the staticCallRoutingConfigured property value. The staticCallRoutingConfigured property
     * @param bool|null $value Value to set for the staticCallRoutingConfigured property.
    */
    public function setStaticCallRoutingConfigured(?bool $value): void {
        $this->staticCallRoutingConfigured = $value;
    }

}
