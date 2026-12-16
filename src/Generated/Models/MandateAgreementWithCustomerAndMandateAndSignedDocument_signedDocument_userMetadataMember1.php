<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $aiSuggestedCustomerId The aiSuggestedCustomerId property
    */
    private ?string $aiSuggestedCustomerId = null;
    
    /**
     * @var float|null $aiSuggestedCustomerSimilarity The aiSuggestedCustomerSimilarity property
    */
    private ?float $aiSuggestedCustomerSimilarity = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_aiSuggestedInsuranceExpirationDate|null $aiSuggestedInsuranceExpirationDate The aiSuggestedInsuranceExpirationDate property
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_aiSuggestedInsuranceExpirationDate $aiSuggestedInsuranceExpirationDate = null;
    
    /**
     * @var string|null $comments The comments property
    */
    private ?string $comments = null;
    
    /**
     * @var string|null $documentType The documentType property
    */
    private ?string $documentType = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_insuranceExpiryDate|null $insuranceExpiryDate The insuranceExpiryDate property
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_insuranceExpiryDate $insuranceExpiryDate = null;
    
    /**
     * Instantiates a new MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 {
        return new MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aiSuggestedCustomerId property value. The aiSuggestedCustomerId property
     * @return string|null
    */
    public function getAiSuggestedCustomerId(): ?string {
        return $this->aiSuggestedCustomerId;
    }

    /**
     * Gets the aiSuggestedCustomerSimilarity property value. The aiSuggestedCustomerSimilarity property
     * @return float|null
    */
    public function getAiSuggestedCustomerSimilarity(): ?float {
        return $this->aiSuggestedCustomerSimilarity;
    }

    /**
     * Gets the aiSuggestedInsuranceExpirationDate property value. The aiSuggestedInsuranceExpirationDate property
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_aiSuggestedInsuranceExpirationDate|null
    */
    public function getAiSuggestedInsuranceExpirationDate(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_aiSuggestedInsuranceExpirationDate {
        return $this->aiSuggestedInsuranceExpirationDate;
    }

    /**
     * Gets the comments property value. The comments property
     * @return string|null
    */
    public function getComments(): ?string {
        return $this->comments;
    }

    /**
     * Gets the documentType property value. The documentType property
     * @return string|null
    */
    public function getDocumentType(): ?string {
        return $this->documentType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aiSuggestedCustomerId' => fn(ParseNode $n) => $o->setAiSuggestedCustomerId($n->getStringValue()),
            'aiSuggestedCustomerSimilarity' => fn(ParseNode $n) => $o->setAiSuggestedCustomerSimilarity($n->getFloatValue()),
            'aiSuggestedInsuranceExpirationDate' => fn(ParseNode $n) => $o->setAiSuggestedInsuranceExpirationDate($n->getObjectValue([MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_aiSuggestedInsuranceExpirationDate::class, 'createFromDiscriminatorValue'])),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getStringValue()),
            'documentType' => fn(ParseNode $n) => $o->setDocumentType($n->getStringValue()),
            'insuranceExpiryDate' => fn(ParseNode $n) => $o->setInsuranceExpiryDate($n->getObjectValue([MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_insuranceExpiryDate::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the insuranceExpiryDate property value. The insuranceExpiryDate property
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_insuranceExpiryDate|null
    */
    public function getInsuranceExpiryDate(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_insuranceExpiryDate {
        return $this->insuranceExpiryDate;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('aiSuggestedCustomerId', $this->getAiSuggestedCustomerId());
        $writer->writeFloatValue('aiSuggestedCustomerSimilarity', $this->getAiSuggestedCustomerSimilarity());
        $writer->writeObjectValue('aiSuggestedInsuranceExpirationDate', $this->getAiSuggestedInsuranceExpirationDate());
        $writer->writeStringValue('comments', $this->getComments());
        $writer->writeStringValue('documentType', $this->getDocumentType());
        $writer->writeObjectValue('insuranceExpiryDate', $this->getInsuranceExpiryDate());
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
     * Sets the aiSuggestedCustomerId property value. The aiSuggestedCustomerId property
     * @param string|null $value Value to set for the aiSuggestedCustomerId property.
    */
    public function setAiSuggestedCustomerId(?string $value): void {
        $this->aiSuggestedCustomerId = $value;
    }

    /**
     * Sets the aiSuggestedCustomerSimilarity property value. The aiSuggestedCustomerSimilarity property
     * @param float|null $value Value to set for the aiSuggestedCustomerSimilarity property.
    */
    public function setAiSuggestedCustomerSimilarity(?float $value): void {
        $this->aiSuggestedCustomerSimilarity = $value;
    }

    /**
     * Sets the aiSuggestedInsuranceExpirationDate property value. The aiSuggestedInsuranceExpirationDate property
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_aiSuggestedInsuranceExpirationDate|null $value Value to set for the aiSuggestedInsuranceExpirationDate property.
    */
    public function setAiSuggestedInsuranceExpirationDate(?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_aiSuggestedInsuranceExpirationDate $value): void {
        $this->aiSuggestedInsuranceExpirationDate = $value;
    }

    /**
     * Sets the comments property value. The comments property
     * @param string|null $value Value to set for the comments property.
    */
    public function setComments(?string $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the documentType property value. The documentType property
     * @param string|null $value Value to set for the documentType property.
    */
    public function setDocumentType(?string $value): void {
        $this->documentType = $value;
    }

    /**
     * Sets the insuranceExpiryDate property value. The insuranceExpiryDate property
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_insuranceExpiryDate|null $value Value to set for the insuranceExpiryDate property.
    */
    public function setInsuranceExpiryDate(?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1_insuranceExpiryDate $value): void {
        $this->insuranceExpiryDate = $value;
    }

}
