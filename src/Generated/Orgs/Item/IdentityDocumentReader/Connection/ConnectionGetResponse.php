<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentReader\Connection;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConnectionGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ConnectionGetResponse_authority|null $authority The authority property
    */
    private ?ConnectionGetResponse_authority $authority = null;
    
    /**
     * @var ConnectionGetResponse_lastHandshake|null $lastHandshake The lastHandshake property
    */
    private ?ConnectionGetResponse_lastHandshake $lastHandshake = null;
    
    /**
     * Instantiates a new ConnectionGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConnectionGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConnectionGetResponse {
        return new ConnectionGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the authority property value. The authority property
     * @return ConnectionGetResponse_authority|null
    */
    public function getAuthority(): ?ConnectionGetResponse_authority {
        return $this->authority;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'authority' => fn(ParseNode $n) => $o->setAuthority($n->getObjectValue([ConnectionGetResponse_authority::class, 'createFromDiscriminatorValue'])),
            'lastHandshake' => fn(ParseNode $n) => $o->setLastHandshake($n->getObjectValue([ConnectionGetResponse_lastHandshake::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the lastHandshake property value. The lastHandshake property
     * @return ConnectionGetResponse_lastHandshake|null
    */
    public function getLastHandshake(): ?ConnectionGetResponse_lastHandshake {
        return $this->lastHandshake;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('authority', $this->getAuthority());
        $writer->writeObjectValue('lastHandshake', $this->getLastHandshake());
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
     * Sets the authority property value. The authority property
     * @param ConnectionGetResponse_authority|null $value Value to set for the authority property.
    */
    public function setAuthority(?ConnectionGetResponse_authority $value): void {
        $this->authority = $value;
    }

    /**
     * Sets the lastHandshake property value. The lastHandshake property
     * @param ConnectionGetResponse_lastHandshake|null $value Value to set for the lastHandshake property.
    */
    public function setLastHandshake(?ConnectionGetResponse_lastHandshake $value): void {
        $this->lastHandshake = $value;
    }

}
