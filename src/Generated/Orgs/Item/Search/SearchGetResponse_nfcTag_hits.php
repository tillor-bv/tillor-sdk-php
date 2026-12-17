<?php

namespace Tillor\Generated\Orgs\Item\Search;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SearchGetResponse_nfcTag_hits implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DateTime|null $activatedFrom The activatedFrom property
    */
    private ?DateTime $activatedFrom = null;
    
    /**
     * @var DateTime|null $activatedUntil The activatedUntil property
    */
    private ?DateTime $activatedUntil = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $balance The balance property
    */
    private ?float $balance = null;
    
    /**
     * @var DateTime|null $blockedAt The blockedAt property
    */
    private ?DateTime $blockedAt = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $displayName The displayName property
    */
    private ?string $displayName = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $ndefUrl The ndefUrl property
    */
    private ?string $ndefUrl = null;
    
    /**
     * @var DateTime|null $ndefUrlSeenAt The ndefUrlSeenAt property
    */
    private ?DateTime $ndefUrlSeenAt = null;
    
    /**
     * @var float|null $physicalBalance The physicalBalance property
    */
    private ?float $physicalBalance = null;
    
    /**
     * @var DateTime|null $physicalCheckedAt The physicalCheckedAt property
    */
    private ?DateTime $physicalCheckedAt = null;
    
    /**
     * @var float|null $score The score property
    */
    private ?float $score = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var SearchGetResponse_nfcTag_hits_type|null $type The type property
    */
    private ?SearchGetResponse_nfcTag_hits_type $type = null;
    
    /**
     * @var string|null $uid The uid property
    */
    private ?string $uid = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new SearchGetResponse_nfcTag_hits and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_nfcTag_hits
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_nfcTag_hits {
        return new SearchGetResponse_nfcTag_hits();
    }

    /**
     * Gets the activatedFrom property value. The activatedFrom property
     * @return DateTime|null
    */
    public function getActivatedFrom(): ?DateTime {
        return $this->activatedFrom;
    }

    /**
     * Gets the activatedUntil property value. The activatedUntil property
     * @return DateTime|null
    */
    public function getActivatedUntil(): ?DateTime {
        return $this->activatedUntil;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the balance property value. The balance property
     * @return float|null
    */
    public function getBalance(): ?float {
        return $this->balance;
    }

    /**
     * Gets the blockedAt property value. The blockedAt property
     * @return DateTime|null
    */
    public function getBlockedAt(): ?DateTime {
        return $this->blockedAt;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the displayName property value. The displayName property
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->displayName;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'activatedFrom' => fn(ParseNode $n) => $o->setActivatedFrom($n->getDateTimeValue()),
            'activatedUntil' => fn(ParseNode $n) => $o->setActivatedUntil($n->getDateTimeValue()),
            'balance' => fn(ParseNode $n) => $o->setBalance($n->getFloatValue()),
            'blockedAt' => fn(ParseNode $n) => $o->setBlockedAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'ndefUrl' => fn(ParseNode $n) => $o->setNdefUrl($n->getStringValue()),
            'ndefUrlSeenAt' => fn(ParseNode $n) => $o->setNdefUrlSeenAt($n->getDateTimeValue()),
            'physicalBalance' => fn(ParseNode $n) => $o->setPhysicalBalance($n->getFloatValue()),
            'physicalCheckedAt' => fn(ParseNode $n) => $o->setPhysicalCheckedAt($n->getDateTimeValue()),
            'score' => fn(ParseNode $n) => $o->setScore($n->getFloatValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(SearchGetResponse_nfcTag_hits_type::class)),
            'uid' => fn(ParseNode $n) => $o->setUid($n->getStringValue()),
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
     * Gets the ndefUrl property value. The ndefUrl property
     * @return string|null
    */
    public function getNdefUrl(): ?string {
        return $this->ndefUrl;
    }

    /**
     * Gets the ndefUrlSeenAt property value. The ndefUrlSeenAt property
     * @return DateTime|null
    */
    public function getNdefUrlSeenAt(): ?DateTime {
        return $this->ndefUrlSeenAt;
    }

    /**
     * Gets the physicalBalance property value. The physicalBalance property
     * @return float|null
    */
    public function getPhysicalBalance(): ?float {
        return $this->physicalBalance;
    }

    /**
     * Gets the physicalCheckedAt property value. The physicalCheckedAt property
     * @return DateTime|null
    */
    public function getPhysicalCheckedAt(): ?DateTime {
        return $this->physicalCheckedAt;
    }

    /**
     * Gets the score property value. The score property
     * @return float|null
    */
    public function getScore(): ?float {
        return $this->score;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the type property value. The type property
     * @return SearchGetResponse_nfcTag_hits_type|null
    */
    public function getType(): ?SearchGetResponse_nfcTag_hits_type {
        return $this->type;
    }

    /**
     * Gets the uid property value. The uid property
     * @return string|null
    */
    public function getUid(): ?string {
        return $this->uid;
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
        $writer->writeDateTimeValue('activatedFrom', $this->getActivatedFrom());
        $writer->writeDateTimeValue('activatedUntil', $this->getActivatedUntil());
        $writer->writeFloatValue('balance', $this->getBalance());
        $writer->writeDateTimeValue('blockedAt', $this->getBlockedAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('ndefUrl', $this->getNdefUrl());
        $writer->writeDateTimeValue('ndefUrlSeenAt', $this->getNdefUrlSeenAt());
        $writer->writeFloatValue('physicalBalance', $this->getPhysicalBalance());
        $writer->writeDateTimeValue('physicalCheckedAt', $this->getPhysicalCheckedAt());
        $writer->writeFloatValue('score', $this->getScore());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeStringValue('uid', $this->getUid());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('url', $this->getUrl());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activatedFrom property value. The activatedFrom property
     * @param DateTime|null $value Value to set for the activatedFrom property.
    */
    public function setActivatedFrom(?DateTime $value): void {
        $this->activatedFrom = $value;
    }

    /**
     * Sets the activatedUntil property value. The activatedUntil property
     * @param DateTime|null $value Value to set for the activatedUntil property.
    */
    public function setActivatedUntil(?DateTime $value): void {
        $this->activatedUntil = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the balance property value. The balance property
     * @param float|null $value Value to set for the balance property.
    */
    public function setBalance(?float $value): void {
        $this->balance = $value;
    }

    /**
     * Sets the blockedAt property value. The blockedAt property
     * @param DateTime|null $value Value to set for the blockedAt property.
    */
    public function setBlockedAt(?DateTime $value): void {
        $this->blockedAt = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the displayName property value. The displayName property
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->displayName = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the ndefUrl property value. The ndefUrl property
     * @param string|null $value Value to set for the ndefUrl property.
    */
    public function setNdefUrl(?string $value): void {
        $this->ndefUrl = $value;
    }

    /**
     * Sets the ndefUrlSeenAt property value. The ndefUrlSeenAt property
     * @param DateTime|null $value Value to set for the ndefUrlSeenAt property.
    */
    public function setNdefUrlSeenAt(?DateTime $value): void {
        $this->ndefUrlSeenAt = $value;
    }

    /**
     * Sets the physicalBalance property value. The physicalBalance property
     * @param float|null $value Value to set for the physicalBalance property.
    */
    public function setPhysicalBalance(?float $value): void {
        $this->physicalBalance = $value;
    }

    /**
     * Sets the physicalCheckedAt property value. The physicalCheckedAt property
     * @param DateTime|null $value Value to set for the physicalCheckedAt property.
    */
    public function setPhysicalCheckedAt(?DateTime $value): void {
        $this->physicalCheckedAt = $value;
    }

    /**
     * Sets the score property value. The score property
     * @param float|null $value Value to set for the score property.
    */
    public function setScore(?float $value): void {
        $this->score = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param SearchGetResponse_nfcTag_hits_type|null $value Value to set for the type property.
    */
    public function setType(?SearchGetResponse_nfcTag_hits_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the uid property value. The uid property
     * @param string|null $value Value to set for the uid property.
    */
    public function setUid(?string $value): void {
        $this->uid = $value;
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
