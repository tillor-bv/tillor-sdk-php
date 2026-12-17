<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\OnlineCheckoutMethod;

class DeviceGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DeviceGetResponse_agreement|null $agreement The agreement property
    */
    private ?DeviceGetResponse_agreement $agreement = null;
    
    /**
     * @var float|null $applePayAmount The applePayAmount property
    */
    private ?float $applePayAmount = null;
    
    /**
     * @var array<OnlineCheckoutMethod>|null $checkoutMethods The checkoutMethods property
    */
    private ?array $checkoutMethods = null;
    
    /**
     * @var DeviceGetResponse_creditor|null $creditor The creditor property
    */
    private ?DeviceGetResponse_creditor $creditor = null;
    
    /**
     * @var DeviceGetResponse_debtorAddress|null $debtorAddress The debtorAddress property
    */
    private ?DeviceGetResponse_debtorAddress $debtorAddress = null;
    
    /**
     * @var DeviceGetResponse_firstPaymentState|null $firstPaymentState The firstPaymentState property
    */
    private ?DeviceGetResponse_firstPaymentState $firstPaymentState = null;
    
    /**
     * @var string|null $maskedIban The maskedIban property
    */
    private ?string $maskedIban = null;
    
    /**
     * @var string|null $maskedVerificationTarget The maskedVerificationTarget property
    */
    private ?string $maskedVerificationTarget = null;
    
    /**
     * @var string|null $organizationName The organizationName property
    */
    private ?string $organizationName = null;
    
    /**
     * @var string|null $signedDocumentUrl The signedDocumentUrl property
    */
    private ?string $signedDocumentUrl = null;
    
    /**
     * @var DeviceGetResponse_verification|null $verification The verification property
    */
    private ?DeviceGetResponse_verification $verification = null;
    
    /**
     * @var DeviceGetResponse_verificationChannel|null $verificationChannel The verificationChannel property
    */
    private ?DeviceGetResponse_verificationChannel $verificationChannel = null;
    
    /**
     * Instantiates a new DeviceGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeviceGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeviceGetResponse {
        return new DeviceGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agreement property value. The agreement property
     * @return DeviceGetResponse_agreement|null
    */
    public function getAgreement(): ?DeviceGetResponse_agreement {
        return $this->agreement;
    }

    /**
     * Gets the applePayAmount property value. The applePayAmount property
     * @return float|null
    */
    public function getApplePayAmount(): ?float {
        return $this->applePayAmount;
    }

    /**
     * Gets the checkoutMethods property value. The checkoutMethods property
     * @return array<OnlineCheckoutMethod>|null
    */
    public function getCheckoutMethods(): ?array {
        return $this->checkoutMethods;
    }

    /**
     * Gets the creditor property value. The creditor property
     * @return DeviceGetResponse_creditor|null
    */
    public function getCreditor(): ?DeviceGetResponse_creditor {
        return $this->creditor;
    }

    /**
     * Gets the debtorAddress property value. The debtorAddress property
     * @return DeviceGetResponse_debtorAddress|null
    */
    public function getDebtorAddress(): ?DeviceGetResponse_debtorAddress {
        return $this->debtorAddress;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agreement' => fn(ParseNode $n) => $o->setAgreement($n->getObjectValue([DeviceGetResponse_agreement::class, 'createFromDiscriminatorValue'])),
            'applePayAmount' => fn(ParseNode $n) => $o->setApplePayAmount($n->getFloatValue()),
            'checkoutMethods' => fn(ParseNode $n) => $o->setCheckoutMethods($n->getCollectionOfObjectValues([OnlineCheckoutMethod::class, 'createFromDiscriminatorValue'])),
            'creditor' => fn(ParseNode $n) => $o->setCreditor($n->getObjectValue([DeviceGetResponse_creditor::class, 'createFromDiscriminatorValue'])),
            'debtorAddress' => fn(ParseNode $n) => $o->setDebtorAddress($n->getObjectValue([DeviceGetResponse_debtorAddress::class, 'createFromDiscriminatorValue'])),
            'firstPaymentState' => fn(ParseNode $n) => $o->setFirstPaymentState($n->getEnumValue(DeviceGetResponse_firstPaymentState::class)),
            'maskedIban' => fn(ParseNode $n) => $o->setMaskedIban($n->getStringValue()),
            'maskedVerificationTarget' => fn(ParseNode $n) => $o->setMaskedVerificationTarget($n->getStringValue()),
            'organizationName' => fn(ParseNode $n) => $o->setOrganizationName($n->getStringValue()),
            'signedDocumentUrl' => fn(ParseNode $n) => $o->setSignedDocumentUrl($n->getStringValue()),
            'verification' => fn(ParseNode $n) => $o->setVerification($n->getObjectValue([DeviceGetResponse_verification::class, 'createFromDiscriminatorValue'])),
            'verificationChannel' => fn(ParseNode $n) => $o->setVerificationChannel($n->getEnumValue(DeviceGetResponse_verificationChannel::class)),
        ];
    }

    /**
     * Gets the firstPaymentState property value. The firstPaymentState property
     * @return DeviceGetResponse_firstPaymentState|null
    */
    public function getFirstPaymentState(): ?DeviceGetResponse_firstPaymentState {
        return $this->firstPaymentState;
    }

    /**
     * Gets the maskedIban property value. The maskedIban property
     * @return string|null
    */
    public function getMaskedIban(): ?string {
        return $this->maskedIban;
    }

    /**
     * Gets the maskedVerificationTarget property value. The maskedVerificationTarget property
     * @return string|null
    */
    public function getMaskedVerificationTarget(): ?string {
        return $this->maskedVerificationTarget;
    }

    /**
     * Gets the organizationName property value. The organizationName property
     * @return string|null
    */
    public function getOrganizationName(): ?string {
        return $this->organizationName;
    }

    /**
     * Gets the signedDocumentUrl property value. The signedDocumentUrl property
     * @return string|null
    */
    public function getSignedDocumentUrl(): ?string {
        return $this->signedDocumentUrl;
    }

    /**
     * Gets the verification property value. The verification property
     * @return DeviceGetResponse_verification|null
    */
    public function getVerification(): ?DeviceGetResponse_verification {
        return $this->verification;
    }

    /**
     * Gets the verificationChannel property value. The verificationChannel property
     * @return DeviceGetResponse_verificationChannel|null
    */
    public function getVerificationChannel(): ?DeviceGetResponse_verificationChannel {
        return $this->verificationChannel;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('agreement', $this->getAgreement());
        $writer->writeFloatValue('applePayAmount', $this->getApplePayAmount());
        $writer->writeCollectionOfObjectValues('checkoutMethods', $this->getCheckoutMethods());
        $writer->writeObjectValue('creditor', $this->getCreditor());
        $writer->writeObjectValue('debtorAddress', $this->getDebtorAddress());
        $writer->writeEnumValue('firstPaymentState', $this->getFirstPaymentState());
        $writer->writeStringValue('maskedIban', $this->getMaskedIban());
        $writer->writeStringValue('maskedVerificationTarget', $this->getMaskedVerificationTarget());
        $writer->writeStringValue('organizationName', $this->getOrganizationName());
        $writer->writeStringValue('signedDocumentUrl', $this->getSignedDocumentUrl());
        $writer->writeObjectValue('verification', $this->getVerification());
        $writer->writeEnumValue('verificationChannel', $this->getVerificationChannel());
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
     * Sets the agreement property value. The agreement property
     * @param DeviceGetResponse_agreement|null $value Value to set for the agreement property.
    */
    public function setAgreement(?DeviceGetResponse_agreement $value): void {
        $this->agreement = $value;
    }

    /**
     * Sets the applePayAmount property value. The applePayAmount property
     * @param float|null $value Value to set for the applePayAmount property.
    */
    public function setApplePayAmount(?float $value): void {
        $this->applePayAmount = $value;
    }

    /**
     * Sets the checkoutMethods property value. The checkoutMethods property
     * @param array<OnlineCheckoutMethod>|null $value Value to set for the checkoutMethods property.
    */
    public function setCheckoutMethods(?array $value): void {
        $this->checkoutMethods = $value;
    }

    /**
     * Sets the creditor property value. The creditor property
     * @param DeviceGetResponse_creditor|null $value Value to set for the creditor property.
    */
    public function setCreditor(?DeviceGetResponse_creditor $value): void {
        $this->creditor = $value;
    }

    /**
     * Sets the debtorAddress property value. The debtorAddress property
     * @param DeviceGetResponse_debtorAddress|null $value Value to set for the debtorAddress property.
    */
    public function setDebtorAddress(?DeviceGetResponse_debtorAddress $value): void {
        $this->debtorAddress = $value;
    }

    /**
     * Sets the firstPaymentState property value. The firstPaymentState property
     * @param DeviceGetResponse_firstPaymentState|null $value Value to set for the firstPaymentState property.
    */
    public function setFirstPaymentState(?DeviceGetResponse_firstPaymentState $value): void {
        $this->firstPaymentState = $value;
    }

    /**
     * Sets the maskedIban property value. The maskedIban property
     * @param string|null $value Value to set for the maskedIban property.
    */
    public function setMaskedIban(?string $value): void {
        $this->maskedIban = $value;
    }

    /**
     * Sets the maskedVerificationTarget property value. The maskedVerificationTarget property
     * @param string|null $value Value to set for the maskedVerificationTarget property.
    */
    public function setMaskedVerificationTarget(?string $value): void {
        $this->maskedVerificationTarget = $value;
    }

    /**
     * Sets the organizationName property value. The organizationName property
     * @param string|null $value Value to set for the organizationName property.
    */
    public function setOrganizationName(?string $value): void {
        $this->organizationName = $value;
    }

    /**
     * Sets the signedDocumentUrl property value. The signedDocumentUrl property
     * @param string|null $value Value to set for the signedDocumentUrl property.
    */
    public function setSignedDocumentUrl(?string $value): void {
        $this->signedDocumentUrl = $value;
    }

    /**
     * Sets the verification property value. The verification property
     * @param DeviceGetResponse_verification|null $value Value to set for the verification property.
    */
    public function setVerification(?DeviceGetResponse_verification $value): void {
        $this->verification = $value;
    }

    /**
     * Sets the verificationChannel property value. The verificationChannel property
     * @param DeviceGetResponse_verificationChannel|null $value Value to set for the verificationChannel property.
    */
    public function setVerificationChannel(?DeviceGetResponse_verificationChannel $value): void {
        $this->verificationChannel = $value;
    }

}
