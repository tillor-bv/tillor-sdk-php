<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ActivityGetResponse_appleMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var int|null $activeDevices The activeDevices property
    */
    private ?int $activeDevices = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ActivityGetResponse_appleMember1_lastRegisteredAt|null $lastRegisteredAt The lastRegisteredAt property
    */
    private ?ActivityGetResponse_appleMember1_lastRegisteredAt $lastRegisteredAt = null;
    
    /**
     * @var ActivityGetResponse_appleMember1_lastUnregisteredAt|null $lastUnregisteredAt The lastUnregisteredAt property
    */
    private ?ActivityGetResponse_appleMember1_lastUnregisteredAt $lastUnregisteredAt = null;
    
    /**
     * Instantiates a new ActivityGetResponse_appleMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_appleMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_appleMember1 {
        return new ActivityGetResponse_appleMember1();
    }

    /**
     * Gets the activeDevices property value. The activeDevices property
     * @return int|null
    */
    public function getActiveDevices(): ?int {
        return $this->activeDevices;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'activeDevices' => fn(ParseNode $n) => $o->setActiveDevices($n->getIntegerValue()),
            'lastRegisteredAt' => fn(ParseNode $n) => $o->setLastRegisteredAt($n->getObjectValue([ActivityGetResponse_appleMember1_lastRegisteredAt::class, 'createFromDiscriminatorValue'])),
            'lastUnregisteredAt' => fn(ParseNode $n) => $o->setLastUnregisteredAt($n->getObjectValue([ActivityGetResponse_appleMember1_lastUnregisteredAt::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the lastRegisteredAt property value. The lastRegisteredAt property
     * @return ActivityGetResponse_appleMember1_lastRegisteredAt|null
    */
    public function getLastRegisteredAt(): ?ActivityGetResponse_appleMember1_lastRegisteredAt {
        return $this->lastRegisteredAt;
    }

    /**
     * Gets the lastUnregisteredAt property value. The lastUnregisteredAt property
     * @return ActivityGetResponse_appleMember1_lastUnregisteredAt|null
    */
    public function getLastUnregisteredAt(): ?ActivityGetResponse_appleMember1_lastUnregisteredAt {
        return $this->lastUnregisteredAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('activeDevices', $this->getActiveDevices());
        $writer->writeObjectValue('lastRegisteredAt', $this->getLastRegisteredAt());
        $writer->writeObjectValue('lastUnregisteredAt', $this->getLastUnregisteredAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activeDevices property value. The activeDevices property
     * @param int|null $value Value to set for the activeDevices property.
    */
    public function setActiveDevices(?int $value): void {
        $this->activeDevices = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the lastRegisteredAt property value. The lastRegisteredAt property
     * @param ActivityGetResponse_appleMember1_lastRegisteredAt|null $value Value to set for the lastRegisteredAt property.
    */
    public function setLastRegisteredAt(?ActivityGetResponse_appleMember1_lastRegisteredAt $value): void {
        $this->lastRegisteredAt = $value;
    }

    /**
     * Sets the lastUnregisteredAt property value. The lastUnregisteredAt property
     * @param ActivityGetResponse_appleMember1_lastUnregisteredAt|null $value Value to set for the lastUnregisteredAt property.
    */
    public function setLastUnregisteredAt(?ActivityGetResponse_appleMember1_lastUnregisteredAt $value): void {
        $this->lastUnregisteredAt = $value;
    }

}
