<?php

namespace Tillor\Generated\Account\Me;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MeGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var MeGetResponse_credential|null $credential The credential property
    */
    private ?MeGetResponse_credential $credential = null;
    
    /**
     * @var MeGetResponse_session|null $session The session property
    */
    private ?MeGetResponse_session $session = null;
    
    /**
     * @var MeGetResponse_user|null $user The user property
    */
    private ?MeGetResponse_user $user = null;
    
    /**
     * Instantiates a new MeGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeGetResponse {
        return new MeGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the credential property value. The credential property
     * @return MeGetResponse_credential|null
    */
    public function getCredential(): ?MeGetResponse_credential {
        return $this->credential;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'credential' => fn(ParseNode $n) => $o->setCredential($n->getObjectValue([MeGetResponse_credential::class, 'createFromDiscriminatorValue'])),
            'session' => fn(ParseNode $n) => $o->setSession($n->getObjectValue([MeGetResponse_session::class, 'createFromDiscriminatorValue'])),
            'user' => fn(ParseNode $n) => $o->setUser($n->getObjectValue([MeGetResponse_user::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the session property value. The session property
     * @return MeGetResponse_session|null
    */
    public function getSession(): ?MeGetResponse_session {
        return $this->session;
    }

    /**
     * Gets the user property value. The user property
     * @return MeGetResponse_user|null
    */
    public function getUser(): ?MeGetResponse_user {
        return $this->user;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('credential', $this->getCredential());
        $writer->writeObjectValue('session', $this->getSession());
        $writer->writeObjectValue('user', $this->getUser());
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
     * Sets the credential property value. The credential property
     * @param MeGetResponse_credential|null $value Value to set for the credential property.
    */
    public function setCredential(?MeGetResponse_credential $value): void {
        $this->credential = $value;
    }

    /**
     * Sets the session property value. The session property
     * @param MeGetResponse_session|null $value Value to set for the session property.
    */
    public function setSession(?MeGetResponse_session $value): void {
        $this->session = $value;
    }

    /**
     * Sets the user property value. The user property
     * @param MeGetResponse_user|null $value Value to set for the user property.
    */
    public function setUser(?MeGetResponse_user $value): void {
        $this->user = $value;
    }

}
