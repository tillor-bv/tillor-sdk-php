<?php

namespace Tillor\Generated\Orgs\Item\Mqtt\Credentials;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CredentialsPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $brokerUrl The brokerUrl property
    */
    private ?string $brokerUrl = null;
    
    /**
     * @var string|null $clientId The clientId property
    */
    private ?string $clientId = null;
    
    /**
     * @var float|null $expiresAt The expiresAt property
    */
    private ?float $expiresAt = null;
    
    /**
     * @var string|null $token The token property
    */
    private ?string $token = null;
    
    /**
     * @var string|null $topicPrefix The topicPrefix property
    */
    private ?string $topicPrefix = null;
    
    /**
     * Instantiates a new CredentialsPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CredentialsPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CredentialsPostResponse {
        return new CredentialsPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the brokerUrl property value. The brokerUrl property
     * @return string|null
    */
    public function getBrokerUrl(): ?string {
        return $this->brokerUrl;
    }

    /**
     * Gets the clientId property value. The clientId property
     * @return string|null
    */
    public function getClientId(): ?string {
        return $this->clientId;
    }

    /**
     * Gets the expiresAt property value. The expiresAt property
     * @return float|null
    */
    public function getExpiresAt(): ?float {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'brokerUrl' => fn(ParseNode $n) => $o->setBrokerUrl($n->getStringValue()),
            'clientId' => fn(ParseNode $n) => $o->setClientId($n->getStringValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getFloatValue()),
            'token' => fn(ParseNode $n) => $o->setToken($n->getStringValue()),
            'topicPrefix' => fn(ParseNode $n) => $o->setTopicPrefix($n->getStringValue()),
        ];
    }

    /**
     * Gets the token property value. The token property
     * @return string|null
    */
    public function getToken(): ?string {
        return $this->token;
    }

    /**
     * Gets the topicPrefix property value. The topicPrefix property
     * @return string|null
    */
    public function getTopicPrefix(): ?string {
        return $this->topicPrefix;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('brokerUrl', $this->getBrokerUrl());
        $writer->writeStringValue('clientId', $this->getClientId());
        $writer->writeFloatValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('token', $this->getToken());
        $writer->writeStringValue('topicPrefix', $this->getTopicPrefix());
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
     * Sets the brokerUrl property value. The brokerUrl property
     * @param string|null $value Value to set for the brokerUrl property.
    */
    public function setBrokerUrl(?string $value): void {
        $this->brokerUrl = $value;
    }

    /**
     * Sets the clientId property value. The clientId property
     * @param string|null $value Value to set for the clientId property.
    */
    public function setClientId(?string $value): void {
        $this->clientId = $value;
    }

    /**
     * Sets the expiresAt property value. The expiresAt property
     * @param float|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?float $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the token property value. The token property
     * @param string|null $value Value to set for the token property.
    */
    public function setToken(?string $value): void {
        $this->token = $value;
    }

    /**
     * Sets the topicPrefix property value. The topicPrefix property
     * @param string|null $value Value to set for the topicPrefix property.
    */
    public function setTopicPrefix(?string $value): void {
        $this->topicPrefix = $value;
    }

}
