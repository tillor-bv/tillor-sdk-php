<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeviceGetResponse_verification implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $codeExpiresAt The codeExpiresAt property
    */
    private ?float $codeExpiresAt = null;
    
    /**
     * @var float|null $cooldownExpiresAt The cooldownExpiresAt property
    */
    private ?float $cooldownExpiresAt = null;
    
    /**
     * Instantiates a new DeviceGetResponse_verification and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeviceGetResponse_verification
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeviceGetResponse_verification {
        return new DeviceGetResponse_verification();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the codeExpiresAt property value. The codeExpiresAt property
     * @return float|null
    */
    public function getCodeExpiresAt(): ?float {
        return $this->codeExpiresAt;
    }

    /**
     * Gets the cooldownExpiresAt property value. The cooldownExpiresAt property
     * @return float|null
    */
    public function getCooldownExpiresAt(): ?float {
        return $this->cooldownExpiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'codeExpiresAt' => fn(ParseNode $n) => $o->setCodeExpiresAt($n->getFloatValue()),
            'cooldownExpiresAt' => fn(ParseNode $n) => $o->setCooldownExpiresAt($n->getFloatValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('codeExpiresAt', $this->getCodeExpiresAt());
        $writer->writeFloatValue('cooldownExpiresAt', $this->getCooldownExpiresAt());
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
     * Sets the codeExpiresAt property value. The codeExpiresAt property
     * @param float|null $value Value to set for the codeExpiresAt property.
    */
    public function setCodeExpiresAt(?float $value): void {
        $this->codeExpiresAt = $value;
    }

    /**
     * Sets the cooldownExpiresAt property value. The cooldownExpiresAt property
     * @param float|null $value Value to set for the cooldownExpiresAt property.
    */
    public function setCooldownExpiresAt(?float $value): void {
        $this->cooldownExpiresAt = $value;
    }

}
