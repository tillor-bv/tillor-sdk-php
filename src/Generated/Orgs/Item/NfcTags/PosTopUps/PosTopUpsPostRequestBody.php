<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\PosTopUps;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PosTopUpsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var string|null $installationId The installationId property
    */
    private ?string $installationId = null;
    
    /**
     * @var PosTopUpsPostRequestBody_method|null $method The method property
    */
    private ?PosTopUpsPostRequestBody_method $method = null;
    
    /**
     * @var string|null $nfcTagId The nfcTagId property
    */
    private ?string $nfcTagId = null;
    
    /**
     * @var string|null $topupId The topupId property
    */
    private ?string $topupId = null;
    
    /**
     * Instantiates a new PosTopUpsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PosTopUpsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PosTopUpsPostRequestBody {
        return new PosTopUpsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'installationId' => fn(ParseNode $n) => $o->setInstallationId($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(PosTopUpsPostRequestBody_method::class)),
            'nfcTagId' => fn(ParseNode $n) => $o->setNfcTagId($n->getStringValue()),
            'topupId' => fn(ParseNode $n) => $o->setTopupId($n->getStringValue()),
        ];
    }

    /**
     * Gets the installationId property value. The installationId property
     * @return string|null
    */
    public function getInstallationId(): ?string {
        return $this->installationId;
    }

    /**
     * Gets the method property value. The method property
     * @return PosTopUpsPostRequestBody_method|null
    */
    public function getMethod(): ?PosTopUpsPostRequestBody_method {
        return $this->method;
    }

    /**
     * Gets the nfcTagId property value. The nfcTagId property
     * @return string|null
    */
    public function getNfcTagId(): ?string {
        return $this->nfcTagId;
    }

    /**
     * Gets the topupId property value. The topupId property
     * @return string|null
    */
    public function getTopupId(): ?string {
        return $this->topupId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('installationId', $this->getInstallationId());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeStringValue('nfcTagId', $this->getNfcTagId());
        $writer->writeStringValue('topupId', $this->getTopupId());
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
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the installationId property value. The installationId property
     * @param string|null $value Value to set for the installationId property.
    */
    public function setInstallationId(?string $value): void {
        $this->installationId = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param PosTopUpsPostRequestBody_method|null $value Value to set for the method property.
    */
    public function setMethod(?PosTopUpsPostRequestBody_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the nfcTagId property value. The nfcTagId property
     * @param string|null $value Value to set for the nfcTagId property.
    */
    public function setNfcTagId(?string $value): void {
        $this->nfcTagId = $value;
    }

    /**
     * Sets the topupId property value. The topupId property
     * @param string|null $value Value to set for the topupId property.
    */
    public function setTopupId(?string $value): void {
        $this->topupId = $value;
    }

}
