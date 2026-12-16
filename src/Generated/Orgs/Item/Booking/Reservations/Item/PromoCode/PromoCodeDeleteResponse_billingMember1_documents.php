<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PromoCodeDeleteResponse_billingMember1_documents implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountOutstanding The amountOutstanding property
    */
    private ?float $amountOutstanding = null;
    
    /**
     * @var float|null $amountPaid The amountPaid property
    */
    private ?float $amountPaid = null;
    
    /**
     * @var float|null $amountTotal The amountTotal property
    */
    private ?float $amountTotal = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var PromoCodeDeleteResponse_billingMember1_documents_paymentStatus|null $paymentStatus The paymentStatus property
    */
    private ?PromoCodeDeleteResponse_billingMember1_documents_paymentStatus $paymentStatus = null;
    
    /**
     * @var PromoCodeDeleteResponse_billingMember1_documents_status|null $status The status property
    */
    private ?PromoCodeDeleteResponse_billingMember1_documents_status $status = null;
    
    /**
     * @var PromoCodeDeleteResponse_billingMember1_documents_type|null $type The type property
    */
    private ?PromoCodeDeleteResponse_billingMember1_documents_type $type = null;
    
    /**
     * Instantiates a new PromoCodeDeleteResponse_billingMember1_documents and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_billingMember1_documents
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_billingMember1_documents {
        return new PromoCodeDeleteResponse_billingMember1_documents();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountOutstanding property value. The amountOutstanding property
     * @return float|null
    */
    public function getAmountOutstanding(): ?float {
        return $this->amountOutstanding;
    }

    /**
     * Gets the amountPaid property value. The amountPaid property
     * @return float|null
    */
    public function getAmountPaid(): ?float {
        return $this->amountPaid;
    }

    /**
     * Gets the amountTotal property value. The amountTotal property
     * @return float|null
    */
    public function getAmountTotal(): ?float {
        return $this->amountTotal;
    }

    /**
     * Gets the displayId property value. The displayId property
     * @return string|null
    */
    public function getDisplayId(): ?string {
        return $this->displayId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amountOutstanding' => fn(ParseNode $n) => $o->setAmountOutstanding($n->getFloatValue()),
            'amountPaid' => fn(ParseNode $n) => $o->setAmountPaid($n->getFloatValue()),
            'amountTotal' => fn(ParseNode $n) => $o->setAmountTotal($n->getFloatValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'paymentStatus' => fn(ParseNode $n) => $o->setPaymentStatus($n->getEnumValue(PromoCodeDeleteResponse_billingMember1_documents_paymentStatus::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PromoCodeDeleteResponse_billingMember1_documents_status::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PromoCodeDeleteResponse_billingMember1_documents_type::class)),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the paymentStatus property value. The paymentStatus property
     * @return PromoCodeDeleteResponse_billingMember1_documents_paymentStatus|null
    */
    public function getPaymentStatus(): ?PromoCodeDeleteResponse_billingMember1_documents_paymentStatus {
        return $this->paymentStatus;
    }

    /**
     * Gets the status property value. The status property
     * @return PromoCodeDeleteResponse_billingMember1_documents_status|null
    */
    public function getStatus(): ?PromoCodeDeleteResponse_billingMember1_documents_status {
        return $this->status;
    }

    /**
     * Gets the type property value. The type property
     * @return PromoCodeDeleteResponse_billingMember1_documents_type|null
    */
    public function getType(): ?PromoCodeDeleteResponse_billingMember1_documents_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amountOutstanding', $this->getAmountOutstanding());
        $writer->writeFloatValue('amountPaid', $this->getAmountPaid());
        $writer->writeFloatValue('amountTotal', $this->getAmountTotal());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('paymentStatus', $this->getPaymentStatus());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the amountOutstanding property value. The amountOutstanding property
     * @param float|null $value Value to set for the amountOutstanding property.
    */
    public function setAmountOutstanding(?float $value): void {
        $this->amountOutstanding = $value;
    }

    /**
     * Sets the amountPaid property value. The amountPaid property
     * @param float|null $value Value to set for the amountPaid property.
    */
    public function setAmountPaid(?float $value): void {
        $this->amountPaid = $value;
    }

    /**
     * Sets the amountTotal property value. The amountTotal property
     * @param float|null $value Value to set for the amountTotal property.
    */
    public function setAmountTotal(?float $value): void {
        $this->amountTotal = $value;
    }

    /**
     * Sets the displayId property value. The displayId property
     * @param string|null $value Value to set for the displayId property.
    */
    public function setDisplayId(?string $value): void {
        $this->displayId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the paymentStatus property value. The paymentStatus property
     * @param PromoCodeDeleteResponse_billingMember1_documents_paymentStatus|null $value Value to set for the paymentStatus property.
    */
    public function setPaymentStatus(?PromoCodeDeleteResponse_billingMember1_documents_paymentStatus $value): void {
        $this->paymentStatus = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PromoCodeDeleteResponse_billingMember1_documents_status|null $value Value to set for the status property.
    */
    public function setStatus(?PromoCodeDeleteResponse_billingMember1_documents_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param PromoCodeDeleteResponse_billingMember1_documents_type|null $value Value to set for the type property.
    */
    public function setType(?PromoCodeDeleteResponse_billingMember1_documents_type $value): void {
        $this->type = $value;
    }

}
