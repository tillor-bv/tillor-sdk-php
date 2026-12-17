<?php

namespace Tillor\Generated\Orgs\Item\Search;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SearchGetResponse_paymentReport_hits implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $mollieSettlementId The mollieSettlementId property
    */
    private ?string $mollieSettlementId = null;
    
    /**
     * @var float|null $paymentCount The paymentCount property
    */
    private ?float $paymentCount = null;
    
    /**
     * @var DateTime|null $reportDate The reportDate property
    */
    private ?DateTime $reportDate = null;
    
    /**
     * @var float|null $score The score property
    */
    private ?float $score = null;
    
    /**
     * @var SearchGetResponse_paymentReport_hits_status|null $status The status property
    */
    private ?SearchGetResponse_paymentReport_hits_status $status = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var float|null $totalAmount The totalAmount property
    */
    private ?float $totalAmount = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new SearchGetResponse_paymentReport_hits and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_paymentReport_hits
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_paymentReport_hits {
        return new SearchGetResponse_paymentReport_hits();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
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
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'mollieSettlementId' => fn(ParseNode $n) => $o->setMollieSettlementId($n->getStringValue()),
            'paymentCount' => fn(ParseNode $n) => $o->setPaymentCount($n->getFloatValue()),
            'reportDate' => fn(ParseNode $n) => $o->setReportDate($n->getDateTimeValue()),
            'score' => fn(ParseNode $n) => $o->setScore($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SearchGetResponse_paymentReport_hits_status::class)),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'totalAmount' => fn(ParseNode $n) => $o->setTotalAmount($n->getFloatValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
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
     * Gets the mollieSettlementId property value. The mollieSettlementId property
     * @return string|null
    */
    public function getMollieSettlementId(): ?string {
        return $this->mollieSettlementId;
    }

    /**
     * Gets the paymentCount property value. The paymentCount property
     * @return float|null
    */
    public function getPaymentCount(): ?float {
        return $this->paymentCount;
    }

    /**
     * Gets the reportDate property value. The reportDate property
     * @return DateTime|null
    */
    public function getReportDate(): ?DateTime {
        return $this->reportDate;
    }

    /**
     * Gets the score property value. The score property
     * @return float|null
    */
    public function getScore(): ?float {
        return $this->score;
    }

    /**
     * Gets the status property value. The status property
     * @return SearchGetResponse_paymentReport_hits_status|null
    */
    public function getStatus(): ?SearchGetResponse_paymentReport_hits_status {
        return $this->status;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the totalAmount property value. The totalAmount property
     * @return float|null
    */
    public function getTotalAmount(): ?float {
        return $this->totalAmount;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('mollieSettlementId', $this->getMollieSettlementId());
        $writer->writeFloatValue('paymentCount', $this->getPaymentCount());
        $writer->writeDateTimeValue('reportDate', $this->getReportDate());
        $writer->writeFloatValue('score', $this->getScore());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeFloatValue('totalAmount', $this->getTotalAmount());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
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
     * Sets the mollieSettlementId property value. The mollieSettlementId property
     * @param string|null $value Value to set for the mollieSettlementId property.
    */
    public function setMollieSettlementId(?string $value): void {
        $this->mollieSettlementId = $value;
    }

    /**
     * Sets the paymentCount property value. The paymentCount property
     * @param float|null $value Value to set for the paymentCount property.
    */
    public function setPaymentCount(?float $value): void {
        $this->paymentCount = $value;
    }

    /**
     * Sets the reportDate property value. The reportDate property
     * @param DateTime|null $value Value to set for the reportDate property.
    */
    public function setReportDate(?DateTime $value): void {
        $this->reportDate = $value;
    }

    /**
     * Sets the score property value. The score property
     * @param float|null $value Value to set for the score property.
    */
    public function setScore(?float $value): void {
        $this->score = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SearchGetResponse_paymentReport_hits_status|null $value Value to set for the status property.
    */
    public function setStatus(?SearchGetResponse_paymentReport_hits_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the totalAmount property value. The totalAmount property
     * @param float|null $value Value to set for the totalAmount property.
    */
    public function setTotalAmount(?float $value): void {
        $this->totalAmount = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
