<?php

namespace Tillor\Generated\Orgs\Item\Payments\IngestExternal;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class IngestExternalPostRequestBodyMember2 implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $comment The comment property
    */
    private ?string $comment = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var IngestExternalPostRequestBodyMember2_method|null $method The method property
    */
    private ?IngestExternalPostRequestBodyMember2_method $method = null;
    
    /**
     * @var DateTime|null $paidAt The paidAt property
    */
    private ?DateTime $paidAt = null;
    
    /**
     * @var string|null $paymentGroupExternalId The paymentGroupExternalId property
    */
    private ?string $paymentGroupExternalId = null;
    
    /**
     * @var string|null $paymentGroupName The paymentGroupName property
    */
    private ?string $paymentGroupName = null;
    
    /**
     * @var string|null $provider The provider property
    */
    private ?string $provider = null;
    
    /**
     * Instantiates a new IngestExternalPostRequestBodyMember2 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IngestExternalPostRequestBodyMember2
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IngestExternalPostRequestBodyMember2 {
        return new IngestExternalPostRequestBodyMember2();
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
     * Gets the comment property value. The comment property
     * @return string|null
    */
    public function getComment(): ?string {
        return $this->comment;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the externalId property value. The externalId property
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'comment' => fn(ParseNode $n) => $o->setComment($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(IngestExternalPostRequestBodyMember2_method::class)),
            'paidAt' => fn(ParseNode $n) => $o->setPaidAt($n->getDateTimeValue()),
            'paymentGroupExternalId' => fn(ParseNode $n) => $o->setPaymentGroupExternalId($n->getStringValue()),
            'paymentGroupName' => fn(ParseNode $n) => $o->setPaymentGroupName($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
        ];
    }

    /**
     * Gets the method property value. The method property
     * @return IngestExternalPostRequestBodyMember2_method|null
    */
    public function getMethod(): ?IngestExternalPostRequestBodyMember2_method {
        return $this->method;
    }

    /**
     * Gets the paidAt property value. The paidAt property
     * @return DateTime|null
    */
    public function getPaidAt(): ?DateTime {
        return $this->paidAt;
    }

    /**
     * Gets the paymentGroupExternalId property value. The paymentGroupExternalId property
     * @return string|null
    */
    public function getPaymentGroupExternalId(): ?string {
        return $this->paymentGroupExternalId;
    }

    /**
     * Gets the paymentGroupName property value. The paymentGroupName property
     * @return string|null
    */
    public function getPaymentGroupName(): ?string {
        return $this->paymentGroupName;
    }

    /**
     * Gets the provider property value. The provider property
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('comment', $this->getComment());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeDateTimeValue('paidAt', $this->getPaidAt());
        $writer->writeStringValue('paymentGroupExternalId', $this->getPaymentGroupExternalId());
        $writer->writeStringValue('paymentGroupName', $this->getPaymentGroupName());
        $writer->writeStringValue('provider', $this->getProvider());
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
     * Sets the comment property value. The comment property
     * @param string|null $value Value to set for the comment property.
    */
    public function setComment(?string $value): void {
        $this->comment = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param IngestExternalPostRequestBodyMember2_method|null $value Value to set for the method property.
    */
    public function setMethod(?IngestExternalPostRequestBodyMember2_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the paidAt property value. The paidAt property
     * @param DateTime|null $value Value to set for the paidAt property.
    */
    public function setPaidAt(?DateTime $value): void {
        $this->paidAt = $value;
    }

    /**
     * Sets the paymentGroupExternalId property value. The paymentGroupExternalId property
     * @param string|null $value Value to set for the paymentGroupExternalId property.
    */
    public function setPaymentGroupExternalId(?string $value): void {
        $this->paymentGroupExternalId = $value;
    }

    /**
     * Sets the paymentGroupName property value. The paymentGroupName property
     * @param string|null $value Value to set for the paymentGroupName property.
    */
    public function setPaymentGroupName(?string $value): void {
        $this->paymentGroupName = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

}
