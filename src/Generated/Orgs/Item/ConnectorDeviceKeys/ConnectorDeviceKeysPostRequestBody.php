<?php

namespace Tillor\Generated\Orgs\Item\ConnectorDeviceKeys;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConnectorDeviceKeysPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $enrollmentProof The enrollmentProof property
    */
    private ?string $enrollmentProof = null;
    
    /**
     * @var string|null $fingerprint The fingerprint property
    */
    private ?string $fingerprint = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $publicKey The publicKey property
    */
    private ?string $publicKey = null;
    
    /**
     * Instantiates a new ConnectorDeviceKeysPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConnectorDeviceKeysPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConnectorDeviceKeysPostRequestBody {
        return new ConnectorDeviceKeysPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enrollmentProof property value. The enrollmentProof property
     * @return string|null
    */
    public function getEnrollmentProof(): ?string {
        return $this->enrollmentProof;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'enrollmentProof' => fn(ParseNode $n) => $o->setEnrollmentProof($n->getStringValue()),
            'fingerprint' => fn(ParseNode $n) => $o->setFingerprint($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'publicKey' => fn(ParseNode $n) => $o->setPublicKey($n->getStringValue()),
        ];
    }

    /**
     * Gets the fingerprint property value. The fingerprint property
     * @return string|null
    */
    public function getFingerprint(): ?string {
        return $this->fingerprint;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the publicKey property value. The publicKey property
     * @return string|null
    */
    public function getPublicKey(): ?string {
        return $this->publicKey;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('enrollmentProof', $this->getEnrollmentProof());
        $writer->writeStringValue('fingerprint', $this->getFingerprint());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('publicKey', $this->getPublicKey());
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
     * Sets the enrollmentProof property value. The enrollmentProof property
     * @param string|null $value Value to set for the enrollmentProof property.
    */
    public function setEnrollmentProof(?string $value): void {
        $this->enrollmentProof = $value;
    }

    /**
     * Sets the fingerprint property value. The fingerprint property
     * @param string|null $value Value to set for the fingerprint property.
    */
    public function setFingerprint(?string $value): void {
        $this->fingerprint = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the publicKey property value. The publicKey property
     * @param string|null $value Value to set for the publicKey property.
    */
    public function setPublicKey(?string $value): void {
        $this->publicKey = $value;
    }

}
