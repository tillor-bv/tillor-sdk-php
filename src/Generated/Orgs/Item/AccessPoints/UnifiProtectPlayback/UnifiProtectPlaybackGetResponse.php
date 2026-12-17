<?php

namespace Tillor\Generated\Orgs\Item\AccessPoints\UnifiProtectPlayback;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UnifiProtectPlaybackGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var UnifiProtectPlaybackGetResponse_accessPointCameras|null $accessPointCameras The accessPointCameras property
    */
    private ?UnifiProtectPlaybackGetResponse_accessPointCameras $accessPointCameras = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $consoleId The consoleId property
    */
    private ?string $consoleId = null;
    
    /**
     * Instantiates a new UnifiProtectPlaybackGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UnifiProtectPlaybackGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UnifiProtectPlaybackGetResponse {
        return new UnifiProtectPlaybackGetResponse();
    }

    /**
     * Gets the accessPointCameras property value. The accessPointCameras property
     * @return UnifiProtectPlaybackGetResponse_accessPointCameras|null
    */
    public function getAccessPointCameras(): ?UnifiProtectPlaybackGetResponse_accessPointCameras {
        return $this->accessPointCameras;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the consoleId property value. The consoleId property
     * @return string|null
    */
    public function getConsoleId(): ?string {
        return $this->consoleId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessPointCameras' => fn(ParseNode $n) => $o->setAccessPointCameras($n->getObjectValue([UnifiProtectPlaybackGetResponse_accessPointCameras::class, 'createFromDiscriminatorValue'])),
            'consoleId' => fn(ParseNode $n) => $o->setConsoleId($n->getStringValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('accessPointCameras', $this->getAccessPointCameras());
        $writer->writeStringValue('consoleId', $this->getConsoleId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessPointCameras property value. The accessPointCameras property
     * @param UnifiProtectPlaybackGetResponse_accessPointCameras|null $value Value to set for the accessPointCameras property.
    */
    public function setAccessPointCameras(?UnifiProtectPlaybackGetResponse_accessPointCameras $value): void {
        $this->accessPointCameras = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the consoleId property value. The consoleId property
     * @param string|null $value Value to set for the consoleId property.
    */
    public function setConsoleId(?string $value): void {
        $this->consoleId = $value;
    }

}
