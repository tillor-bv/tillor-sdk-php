<?php

namespace Tillor\Generated\Orgs\Item\ControllerStarts;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ControllerStartsGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var ControllerStartsGetResponse_items_controller|null $controller The controller property
    */
    private ?ControllerStartsGetResponse_items_controller $controller = null;
    
    /**
     * @var ControllerStartsGetResponse_items_failureReason|null $failureReason The failureReason property
    */
    private ?ControllerStartsGetResponse_items_failureReason $failureReason = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var ControllerStartsGetResponse_items_moneyReturned|null $moneyReturned The moneyReturned property
    */
    private ?ControllerStartsGetResponse_items_moneyReturned $moneyReturned = null;
    
    /**
     * @var ControllerStartsGetResponse_items_nfcTag|null $nfcTag The nfcTag property
    */
    private ?ControllerStartsGetResponse_items_nfcTag $nfcTag = null;
    
    /**
     * @var DateTime|null $occurredAt The occurredAt property
    */
    private ?DateTime $occurredAt = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var ControllerStartsGetResponse_items_paymentMethod|null $paymentMethod The paymentMethod property
    */
    private ?ControllerStartsGetResponse_items_paymentMethod $paymentMethod = null;
    
    /**
     * @var ControllerStartsGetResponse_items_paymentPoint|null $paymentPoint The paymentPoint property
    */
    private ?ControllerStartsGetResponse_items_paymentPoint $paymentPoint = null;
    
    /**
     * @var ControllerStartsGetResponse_items_refusedReason|null $refusedReason The refusedReason property
    */
    private ?ControllerStartsGetResponse_items_refusedReason $refusedReason = null;
    
    /**
     * @var ControllerStartsGetResponse_items_source|null $source The source property
    */
    private ?ControllerStartsGetResponse_items_source $source = null;
    
    /**
     * @var ControllerStartsGetResponse_items_status|null $status The status property
    */
    private ?ControllerStartsGetResponse_items_status $status = null;
    
    /**
     * Instantiates a new ControllerStartsGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllerStartsGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllerStartsGetResponse_items {
        return new ControllerStartsGetResponse_items();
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
     * Gets the controller property value. The controller property
     * @return ControllerStartsGetResponse_items_controller|null
    */
    public function getController(): ?ControllerStartsGetResponse_items_controller {
        return $this->controller;
    }

    /**
     * Gets the failureReason property value. The failureReason property
     * @return ControllerStartsGetResponse_items_failureReason|null
    */
    public function getFailureReason(): ?ControllerStartsGetResponse_items_failureReason {
        return $this->failureReason;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'controller' => fn(ParseNode $n) => $o->setController($n->getObjectValue([ControllerStartsGetResponse_items_controller::class, 'createFromDiscriminatorValue'])),
            'failureReason' => fn(ParseNode $n) => $o->setFailureReason($n->getEnumValue(ControllerStartsGetResponse_items_failureReason::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'moneyReturned' => fn(ParseNode $n) => $o->setMoneyReturned($n->getEnumValue(ControllerStartsGetResponse_items_moneyReturned::class)),
            'nfcTag' => fn(ParseNode $n) => $o->setNfcTag($n->getObjectValue([ControllerStartsGetResponse_items_nfcTag::class, 'createFromDiscriminatorValue'])),
            'occurredAt' => fn(ParseNode $n) => $o->setOccurredAt($n->getDateTimeValue()),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'paymentMethod' => fn(ParseNode $n) => $o->setPaymentMethod($n->getEnumValue(ControllerStartsGetResponse_items_paymentMethod::class)),
            'paymentPoint' => fn(ParseNode $n) => $o->setPaymentPoint($n->getObjectValue([ControllerStartsGetResponse_items_paymentPoint::class, 'createFromDiscriminatorValue'])),
            'refusedReason' => fn(ParseNode $n) => $o->setRefusedReason($n->getEnumValue(ControllerStartsGetResponse_items_refusedReason::class)),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(ControllerStartsGetResponse_items_source::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ControllerStartsGetResponse_items_status::class)),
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
     * Gets the moneyReturned property value. The moneyReturned property
     * @return ControllerStartsGetResponse_items_moneyReturned|null
    */
    public function getMoneyReturned(): ?ControllerStartsGetResponse_items_moneyReturned {
        return $this->moneyReturned;
    }

    /**
     * Gets the nfcTag property value. The nfcTag property
     * @return ControllerStartsGetResponse_items_nfcTag|null
    */
    public function getNfcTag(): ?ControllerStartsGetResponse_items_nfcTag {
        return $this->nfcTag;
    }

    /**
     * Gets the occurredAt property value. The occurredAt property
     * @return DateTime|null
    */
    public function getOccurredAt(): ?DateTime {
        return $this->occurredAt;
    }

    /**
     * Gets the paymentId property value. The paymentId property
     * @return string|null
    */
    public function getPaymentId(): ?string {
        return $this->paymentId;
    }

    /**
     * Gets the paymentMethod property value. The paymentMethod property
     * @return ControllerStartsGetResponse_items_paymentMethod|null
    */
    public function getPaymentMethod(): ?ControllerStartsGetResponse_items_paymentMethod {
        return $this->paymentMethod;
    }

    /**
     * Gets the paymentPoint property value. The paymentPoint property
     * @return ControllerStartsGetResponse_items_paymentPoint|null
    */
    public function getPaymentPoint(): ?ControllerStartsGetResponse_items_paymentPoint {
        return $this->paymentPoint;
    }

    /**
     * Gets the refusedReason property value. The refusedReason property
     * @return ControllerStartsGetResponse_items_refusedReason|null
    */
    public function getRefusedReason(): ?ControllerStartsGetResponse_items_refusedReason {
        return $this->refusedReason;
    }

    /**
     * Gets the source property value. The source property
     * @return ControllerStartsGetResponse_items_source|null
    */
    public function getSource(): ?ControllerStartsGetResponse_items_source {
        return $this->source;
    }

    /**
     * Gets the status property value. The status property
     * @return ControllerStartsGetResponse_items_status|null
    */
    public function getStatus(): ?ControllerStartsGetResponse_items_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeObjectValue('controller', $this->getController());
        $writer->writeEnumValue('failureReason', $this->getFailureReason());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('moneyReturned', $this->getMoneyReturned());
        $writer->writeObjectValue('nfcTag', $this->getNfcTag());
        $writer->writeDateTimeValue('occurredAt', $this->getOccurredAt());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeEnumValue('paymentMethod', $this->getPaymentMethod());
        $writer->writeObjectValue('paymentPoint', $this->getPaymentPoint());
        $writer->writeEnumValue('refusedReason', $this->getRefusedReason());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the controller property value. The controller property
     * @param ControllerStartsGetResponse_items_controller|null $value Value to set for the controller property.
    */
    public function setController(?ControllerStartsGetResponse_items_controller $value): void {
        $this->controller = $value;
    }

    /**
     * Sets the failureReason property value. The failureReason property
     * @param ControllerStartsGetResponse_items_failureReason|null $value Value to set for the failureReason property.
    */
    public function setFailureReason(?ControllerStartsGetResponse_items_failureReason $value): void {
        $this->failureReason = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the moneyReturned property value. The moneyReturned property
     * @param ControllerStartsGetResponse_items_moneyReturned|null $value Value to set for the moneyReturned property.
    */
    public function setMoneyReturned(?ControllerStartsGetResponse_items_moneyReturned $value): void {
        $this->moneyReturned = $value;
    }

    /**
     * Sets the nfcTag property value. The nfcTag property
     * @param ControllerStartsGetResponse_items_nfcTag|null $value Value to set for the nfcTag property.
    */
    public function setNfcTag(?ControllerStartsGetResponse_items_nfcTag $value): void {
        $this->nfcTag = $value;
    }

    /**
     * Sets the occurredAt property value. The occurredAt property
     * @param DateTime|null $value Value to set for the occurredAt property.
    */
    public function setOccurredAt(?DateTime $value): void {
        $this->occurredAt = $value;
    }

    /**
     * Sets the paymentId property value. The paymentId property
     * @param string|null $value Value to set for the paymentId property.
    */
    public function setPaymentId(?string $value): void {
        $this->paymentId = $value;
    }

    /**
     * Sets the paymentMethod property value. The paymentMethod property
     * @param ControllerStartsGetResponse_items_paymentMethod|null $value Value to set for the paymentMethod property.
    */
    public function setPaymentMethod(?ControllerStartsGetResponse_items_paymentMethod $value): void {
        $this->paymentMethod = $value;
    }

    /**
     * Sets the paymentPoint property value. The paymentPoint property
     * @param ControllerStartsGetResponse_items_paymentPoint|null $value Value to set for the paymentPoint property.
    */
    public function setPaymentPoint(?ControllerStartsGetResponse_items_paymentPoint $value): void {
        $this->paymentPoint = $value;
    }

    /**
     * Sets the refusedReason property value. The refusedReason property
     * @param ControllerStartsGetResponse_items_refusedReason|null $value Value to set for the refusedReason property.
    */
    public function setRefusedReason(?ControllerStartsGetResponse_items_refusedReason $value): void {
        $this->refusedReason = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param ControllerStartsGetResponse_items_source|null $value Value to set for the source property.
    */
    public function setSource(?ControllerStartsGetResponse_items_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ControllerStartsGetResponse_items_status|null $value Value to set for the status property.
    */
    public function setStatus(?ControllerStartsGetResponse_items_status $value): void {
        $this->status = $value;
    }

}
