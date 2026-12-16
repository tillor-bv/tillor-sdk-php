<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\ParticipantProfile;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ParticipantProfileGetResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ParticipantProfileGetResponse_profileUrl|null $profileUrl The profileUrl property
    */
    private ?ParticipantProfileGetResponse_profileUrl $profileUrl = null;
    
    /**
     * @var ParticipantProfileGetResponse_username|null $username The username property
    */
    private ?ParticipantProfileGetResponse_username $username = null;
    
    /**
     * Instantiates a new ParticipantProfileGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ParticipantProfileGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ParticipantProfileGetResponse {
        return new ParticipantProfileGetResponse();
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
            'profileUrl' => fn(ParseNode $n) => $o->setProfileUrl($n->getObjectValue([ParticipantProfileGetResponse_profileUrl::class, 'createFromDiscriminatorValue'])),
            'username' => fn(ParseNode $n) => $o->setUsername($n->getObjectValue([ParticipantProfileGetResponse_username::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the profileUrl property value. The profileUrl property
     * @return ParticipantProfileGetResponse_profileUrl|null
    */
    public function getProfileUrl(): ?ParticipantProfileGetResponse_profileUrl {
        return $this->profileUrl;
    }

    /**
     * Gets the username property value. The username property
     * @return ParticipantProfileGetResponse_username|null
    */
    public function getUsername(): ?ParticipantProfileGetResponse_username {
        return $this->username;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('profileUrl', $this->getProfileUrl());
        $writer->writeObjectValue('username', $this->getUsername());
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
     * Sets the profileUrl property value. The profileUrl property
     * @param ParticipantProfileGetResponse_profileUrl|null $value Value to set for the profileUrl property.
    */
    public function setProfileUrl(?ParticipantProfileGetResponse_profileUrl $value): void {
        $this->profileUrl = $value;
    }

    /**
     * Sets the username property value. The username property
     * @param ParticipantProfileGetResponse_username|null $value Value to set for the username property.
    */
    public function setUsername(?ParticipantProfileGetResponse_username $value): void {
        $this->username = $value;
    }

}
