<?php

namespace Tillor\Generated\Orgs\Item\Invoices;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\Payment;

/**
 * Only in the response when the request has `include=paymentInfo`.
*/
class InvoicesGetResponse_items_paymentInfo implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var InvoicesGetResponse_items_paymentInfo_acceptsPayments|null $acceptsPayments The acceptsPayments property
    */
    private ?InvoicesGetResponse_items_paymentInfo_acceptsPayments $acceptsPayments = null;
    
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
     * @var array<Payment>|null $payments The payments property
    */
    private ?array $payments = null;
    
    /**
     * @var InvoicesGetResponse_items_paymentInfo_paymentStatus|null $paymentStatus The paymentStatus property
    */
    private ?InvoicesGetResponse_items_paymentInfo_paymentStatus $paymentStatus = null;
    
    /**
     * Instantiates a new InvoicesGetResponse_items_paymentInfo and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesGetResponse_items_paymentInfo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesGetResponse_items_paymentInfo {
        return new InvoicesGetResponse_items_paymentInfo();
    }

    /**
     * Gets the acceptsPayments property value. The acceptsPayments property
     * @return InvoicesGetResponse_items_paymentInfo_acceptsPayments|null
    */
    public function getAcceptsPayments(): ?InvoicesGetResponse_items_paymentInfo_acceptsPayments {
        return $this->acceptsPayments;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'acceptsPayments' => fn(ParseNode $n) => $o->setAcceptsPayments($n->getObjectValue([InvoicesGetResponse_items_paymentInfo_acceptsPayments::class, 'createFromDiscriminatorValue'])),
            'amountOutstanding' => fn(ParseNode $n) => $o->setAmountOutstanding($n->getFloatValue()),
            'amountPaid' => fn(ParseNode $n) => $o->setAmountPaid($n->getFloatValue()),
            'paymentStatus' => fn(ParseNode $n) => $o->setPaymentStatus($n->getEnumValue(InvoicesGetResponse_items_paymentInfo_paymentStatus::class)),
            'payments' => fn(ParseNode $n) => $o->setPayments($n->getCollectionOfObjectValues([Payment::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the payments property value. The payments property
     * @return array<Payment>|null
    */
    public function getPayments(): ?array {
        return $this->payments;
    }

    /**
     * Gets the paymentStatus property value. The paymentStatus property
     * @return InvoicesGetResponse_items_paymentInfo_paymentStatus|null
    */
    public function getPaymentStatus(): ?InvoicesGetResponse_items_paymentInfo_paymentStatus {
        return $this->paymentStatus;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('acceptsPayments', $this->getAcceptsPayments());
        $writer->writeFloatValue('amountOutstanding', $this->getAmountOutstanding());
        $writer->writeFloatValue('amountPaid', $this->getAmountPaid());
        $writer->writeCollectionOfObjectValues('payments', $this->getPayments());
        $writer->writeEnumValue('paymentStatus', $this->getPaymentStatus());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the acceptsPayments property value. The acceptsPayments property
     * @param InvoicesGetResponse_items_paymentInfo_acceptsPayments|null $value Value to set for the acceptsPayments property.
    */
    public function setAcceptsPayments(?InvoicesGetResponse_items_paymentInfo_acceptsPayments $value): void {
        $this->acceptsPayments = $value;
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
     * Sets the payments property value. The payments property
     * @param array<Payment>|null $value Value to set for the payments property.
    */
    public function setPayments(?array $value): void {
        $this->payments = $value;
    }

    /**
     * Sets the paymentStatus property value. The paymentStatus property
     * @param InvoicesGetResponse_items_paymentInfo_paymentStatus|null $value Value to set for the paymentStatus property.
    */
    public function setPaymentStatus(?InvoicesGetResponse_items_paymentInfo_paymentStatus $value): void {
        $this->paymentStatus = $value;
    }

}
