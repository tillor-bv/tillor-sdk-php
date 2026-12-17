<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesGetResponse_latestNativeRelease implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $runtimeVersion The runtimeVersion property
    */
    private ?string $runtimeVersion = null;
    
    /**
     * @var float|null $versionCode The versionCode property
    */
    private ?float $versionCode = null;
    
    /**
     * @var string|null $versionName The versionName property
    */
    private ?string $versionName = null;
    
    /**
     * Instantiates a new NativeDevicesGetResponse_latestNativeRelease and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesGetResponse_latestNativeRelease
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesGetResponse_latestNativeRelease {
        return new NativeDevicesGetResponse_latestNativeRelease();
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
            'runtimeVersion' => fn(ParseNode $n) => $o->setRuntimeVersion($n->getStringValue()),
            'versionCode' => fn(ParseNode $n) => $o->setVersionCode($n->getFloatValue()),
            'versionName' => fn(ParseNode $n) => $o->setVersionName($n->getStringValue()),
        ];
    }

    /**
     * Gets the runtimeVersion property value. The runtimeVersion property
     * @return string|null
    */
    public function getRuntimeVersion(): ?string {
        return $this->runtimeVersion;
    }

    /**
     * Gets the versionCode property value. The versionCode property
     * @return float|null
    */
    public function getVersionCode(): ?float {
        return $this->versionCode;
    }

    /**
     * Gets the versionName property value. The versionName property
     * @return string|null
    */
    public function getVersionName(): ?string {
        return $this->versionName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('runtimeVersion', $this->getRuntimeVersion());
        $writer->writeFloatValue('versionCode', $this->getVersionCode());
        $writer->writeStringValue('versionName', $this->getVersionName());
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
     * Sets the runtimeVersion property value. The runtimeVersion property
     * @param string|null $value Value to set for the runtimeVersion property.
    */
    public function setRuntimeVersion(?string $value): void {
        $this->runtimeVersion = $value;
    }

    /**
     * Sets the versionCode property value. The versionCode property
     * @param float|null $value Value to set for the versionCode property.
    */
    public function setVersionCode(?float $value): void {
        $this->versionCode = $value;
    }

    /**
     * Sets the versionName property value. The versionName property
     * @param string|null $value Value to set for the versionName property.
    */
    public function setVersionName(?string $value): void {
        $this->versionName = $value;
    }

}
