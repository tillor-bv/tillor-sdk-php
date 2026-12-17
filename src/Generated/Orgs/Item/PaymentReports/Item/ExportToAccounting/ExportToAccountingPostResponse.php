<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports\Item\ExportToAccounting;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ExportToAccountingPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $apiUrl The apiUrl property
    */
    private ?string $apiUrl = null;
    
    /**
     * @var string|null $publicAccessToken The publicAccessToken property
    */
    private ?string $publicAccessToken = null;
    
    /**
     * @var string|null $runId The runId property
    */
    private ?string $runId = null;
    
    /**
     * Instantiates a new ExportToAccountingPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExportToAccountingPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExportToAccountingPostResponse {
        return new ExportToAccountingPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the apiUrl property value. The apiUrl property
     * @return string|null
    */
    public function getApiUrl(): ?string {
        return $this->apiUrl;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'apiUrl' => fn(ParseNode $n) => $o->setApiUrl($n->getStringValue()),
            'publicAccessToken' => fn(ParseNode $n) => $o->setPublicAccessToken($n->getStringValue()),
            'runId' => fn(ParseNode $n) => $o->setRunId($n->getStringValue()),
        ];
    }

    /**
     * Gets the publicAccessToken property value. The publicAccessToken property
     * @return string|null
    */
    public function getPublicAccessToken(): ?string {
        return $this->publicAccessToken;
    }

    /**
     * Gets the runId property value. The runId property
     * @return string|null
    */
    public function getRunId(): ?string {
        return $this->runId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('apiUrl', $this->getApiUrl());
        $writer->writeStringValue('publicAccessToken', $this->getPublicAccessToken());
        $writer->writeStringValue('runId', $this->getRunId());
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
     * Sets the apiUrl property value. The apiUrl property
     * @param string|null $value Value to set for the apiUrl property.
    */
    public function setApiUrl(?string $value): void {
        $this->apiUrl = $value;
    }

    /**
     * Sets the publicAccessToken property value. The publicAccessToken property
     * @param string|null $value Value to set for the publicAccessToken property.
    */
    public function setPublicAccessToken(?string $value): void {
        $this->publicAccessToken = $value;
    }

    /**
     * Sets the runId property value. The runId property
     * @param string|null $value Value to set for the runId property.
    */
    public function setRunId(?string $value): void {
        $this->runId = $value;
    }

}
