<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device\Checkout;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CheckoutPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $mobileAppUrl The mobileAppUrl property
    */
    private ?string $mobileAppUrl = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var string|null $paymentUrl The paymentUrl property
    */
    private ?string $paymentUrl = null;
    
    /**
     * @var CheckoutPostResponse_qrCode|null $qrCode The qrCode property
    */
    private ?CheckoutPostResponse_qrCode $qrCode = null;
    
    /**
     * @var string|null $returnUrl The returnUrl property
    */
    private ?string $returnUrl = null;
    
    /**
     * Instantiates a new CheckoutPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CheckoutPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CheckoutPostResponse {
        return new CheckoutPostResponse();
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
            'mobileAppUrl' => fn(ParseNode $n) => $o->setMobileAppUrl($n->getStringValue()),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'paymentUrl' => fn(ParseNode $n) => $o->setPaymentUrl($n->getStringValue()),
            'qrCode' => fn(ParseNode $n) => $o->setQrCode($n->getObjectValue([CheckoutPostResponse_qrCode::class, 'createFromDiscriminatorValue'])),
            'returnUrl' => fn(ParseNode $n) => $o->setReturnUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the mobileAppUrl property value. The mobileAppUrl property
     * @return string|null
    */
    public function getMobileAppUrl(): ?string {
        return $this->mobileAppUrl;
    }

    /**
     * Gets the paymentId property value. The paymentId property
     * @return string|null
    */
    public function getPaymentId(): ?string {
        return $this->paymentId;
    }

    /**
     * Gets the paymentUrl property value. The paymentUrl property
     * @return string|null
    */
    public function getPaymentUrl(): ?string {
        return $this->paymentUrl;
    }

    /**
     * Gets the qrCode property value. The qrCode property
     * @return CheckoutPostResponse_qrCode|null
    */
    public function getQrCode(): ?CheckoutPostResponse_qrCode {
        return $this->qrCode;
    }

    /**
     * Gets the returnUrl property value. The returnUrl property
     * @return string|null
    */
    public function getReturnUrl(): ?string {
        return $this->returnUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('mobileAppUrl', $this->getMobileAppUrl());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeStringValue('paymentUrl', $this->getPaymentUrl());
        $writer->writeObjectValue('qrCode', $this->getQrCode());
        $writer->writeStringValue('returnUrl', $this->getReturnUrl());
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
     * Sets the mobileAppUrl property value. The mobileAppUrl property
     * @param string|null $value Value to set for the mobileAppUrl property.
    */
    public function setMobileAppUrl(?string $value): void {
        $this->mobileAppUrl = $value;
    }

    /**
     * Sets the paymentId property value. The paymentId property
     * @param string|null $value Value to set for the paymentId property.
    */
    public function setPaymentId(?string $value): void {
        $this->paymentId = $value;
    }

    /**
     * Sets the paymentUrl property value. The paymentUrl property
     * @param string|null $value Value to set for the paymentUrl property.
    */
    public function setPaymentUrl(?string $value): void {
        $this->paymentUrl = $value;
    }

    /**
     * Sets the qrCode property value. The qrCode property
     * @param CheckoutPostResponse_qrCode|null $value Value to set for the qrCode property.
    */
    public function setQrCode(?CheckoutPostResponse_qrCode $value): void {
        $this->qrCode = $value;
    }

    /**
     * Sets the returnUrl property value. The returnUrl property
     * @param string|null $value Value to set for the returnUrl property.
    */
    public function setReturnUrl(?string $value): void {
        $this->returnUrl = $value;
    }

}
