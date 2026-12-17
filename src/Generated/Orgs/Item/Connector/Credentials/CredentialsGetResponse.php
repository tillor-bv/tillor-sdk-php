<?php

namespace Tillor\Generated\Orgs\Item\Connector\Credentials;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CredentialsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $clientId The clientId property
    */
    private ?string $clientId = null;
    
    /**
     * @var float|null $expiresAt The expiresAt property
    */
    private ?float $expiresAt = null;
    
    /**
     * @var string|null $hostname The hostname property
    */
    private ?string $hostname = null;
    
    /**
     * @var string|null $jwt The jwt property
    */
    private ?string $jwt = null;
    
    /**
     * @var float|null $port The port property
    */
    private ?float $port = null;
    
    /**
     * @var string|null $topicPrefix The topicPrefix property
    */
    private ?string $topicPrefix = null;
    
    /**
     * @var string|null $username The username property
    */
    private ?string $username = null;
    
    /**
     * Instantiates a new CredentialsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CredentialsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CredentialsGetResponse {
        return new CredentialsGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
            'clientId' => fn(ParseNode $n) => $o->setClientId($n->getStringValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getFloatValue()),
            'hostname' => fn(ParseNode $n) => $o->setHostname($n->getStringValue()),
            'jwt' => fn(ParseNode $n) => $o->setJwt($n->getStringValue()),
            'port' => fn(ParseNode $n) => $o->setPort($n->getFloatValue()),
            'topicPrefix' => fn(ParseNode $n) => $o->setTopicPrefix($n->getStringValue()),
            'username' => fn(ParseNode $n) => $o->setUsername($n->getStringValue()),
        ];
    }

    /**
     * Gets the hostname property value. The hostname property
     * @return string|null
    */
    public function getHostname(): ?string {
        return $this->hostname;
    }

    /**
     * Gets the jwt property value. The jwt property
     * @return string|null
    */
    public function getJwt(): ?string {
        return $this->jwt;
    }

    /**
     * Gets the port property value. The port property
     * @return float|null
    */
    public function getPort(): ?float {
        return $this->port;
    }

    /**
     * Gets the topicPrefix property value. The topicPrefix property
     * @return string|null
    */
    public function getTopicPrefix(): ?string {
        return $this->topicPrefix;
    }

    /**
     * Gets the username property value. The username property
     * @return string|null
    */
    public function getUsername(): ?string {
        return $this->username;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('clientId', $this->getClientId());
        $writer->writeFloatValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('hostname', $this->getHostname());
        $writer->writeStringValue('jwt', $this->getJwt());
        $writer->writeFloatValue('port', $this->getPort());
        $writer->writeStringValue('topicPrefix', $this->getTopicPrefix());
        $writer->writeStringValue('username', $this->getUsername());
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
     * Sets the hostname property value. The hostname property
     * @param string|null $value Value to set for the hostname property.
    */
    public function setHostname(?string $value): void {
        $this->hostname = $value;
    }

    /**
     * Sets the jwt property value. The jwt property
     * @param string|null $value Value to set for the jwt property.
    */
    public function setJwt(?string $value): void {
        $this->jwt = $value;
    }

    /**
     * Sets the port property value. The port property
     * @param float|null $value Value to set for the port property.
    */
    public function setPort(?float $value): void {
        $this->port = $value;
    }

    /**
     * Sets the topicPrefix property value. The topicPrefix property
     * @param string|null $value Value to set for the topicPrefix property.
    */
    public function setTopicPrefix(?string $value): void {
        $this->topicPrefix = $value;
    }

    /**
     * Sets the username property value. The username property
     * @param string|null $value Value to set for the username property.
    */
    public function setUsername(?string $value): void {
        $this->username = $value;
    }

}
