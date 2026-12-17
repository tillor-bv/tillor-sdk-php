<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Only in the response when the request has `include=bookingPromoCode`.
*/
class EventLogWithRelations_bookingPromoCode implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var bool|null $appliesToExtras The appliesToExtras property
    */
    private ?bool $appliesToExtras = null;
    
    /**
     * @var bool|null $appliesToTouristTax The appliesToTouristTax property
    */
    private ?bool $appliesToTouristTax = null;
    
    /**
     * @var array<float>|null $checkInWeekdays The checkInWeekdays property
    */
    private ?array $checkInWeekdays = null;
    
    /**
     * @var string|null $code The code property
    */
    private ?string $code = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var bool|null $firstBookingOnly The firstBookingOnly property
    */
    private ?bool $firstBookingOnly = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var float|null $maxNights The maxNights property
    */
    private ?float $maxNights = null;
    
    /**
     * @var float|null $maxUses The maxUses property
    */
    private ?float $maxUses = null;
    
    /**
     * @var float|null $maxUsesPerCustomer The maxUsesPerCustomer property
    */
    private ?float $maxUsesPerCustomer = null;
    
    /**
     * @var float|null $minNights The minNights property
    */
    private ?float $minNights = null;
    
    /**
     * @var float|null $percentage The percentage property
    */
    private ?float $percentage = null;
    
    /**
     * @var DateTime|null $stayFrom The stayFrom property
    */
    private ?DateTime $stayFrom = null;
    
    /**
     * @var DateTime|null $stayTo The stayTo property
    */
    private ?DateTime $stayTo = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var float|null $uses The uses property
    */
    private ?float $uses = null;
    
    /**
     * @var DateTime|null $validFrom The validFrom property
    */
    private ?DateTime $validFrom = null;
    
    /**
     * @var DateTime|null $validTo The validTo property
    */
    private ?DateTime $validTo = null;
    
    /**
     * Instantiates a new EventLogWithRelations_bookingPromoCode and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_bookingPromoCode
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_bookingPromoCode {
        return new EventLogWithRelations_bookingPromoCode();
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
     * Gets the appliesToExtras property value. The appliesToExtras property
     * @return bool|null
    */
    public function getAppliesToExtras(): ?bool {
        return $this->appliesToExtras;
    }

    /**
     * Gets the appliesToTouristTax property value. The appliesToTouristTax property
     * @return bool|null
    */
    public function getAppliesToTouristTax(): ?bool {
        return $this->appliesToTouristTax;
    }

    /**
     * Gets the checkInWeekdays property value. The checkInWeekdays property
     * @return array<float>|null
    */
    public function getCheckInWeekdays(): ?array {
        return $this->checkInWeekdays;
    }

    /**
     * Gets the code property value. The code property
     * @return string|null
    */
    public function getCode(): ?string {
        return $this->code;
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
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'appliesToExtras' => fn(ParseNode $n) => $o->setAppliesToExtras($n->getBooleanValue()),
            'appliesToTouristTax' => fn(ParseNode $n) => $o->setAppliesToTouristTax($n->getBooleanValue()),
            'checkInWeekdays' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setCheckInWeekdays($val);
            },
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'firstBookingOnly' => fn(ParseNode $n) => $o->setFirstBookingOnly($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'maxNights' => fn(ParseNode $n) => $o->setMaxNights($n->getFloatValue()),
            'maxUses' => fn(ParseNode $n) => $o->setMaxUses($n->getFloatValue()),
            'maxUsesPerCustomer' => fn(ParseNode $n) => $o->setMaxUsesPerCustomer($n->getFloatValue()),
            'minNights' => fn(ParseNode $n) => $o->setMinNights($n->getFloatValue()),
            'percentage' => fn(ParseNode $n) => $o->setPercentage($n->getFloatValue()),
            'stayFrom' => fn(ParseNode $n) => $o->setStayFrom($n->getDateTimeValue()),
            'stayTo' => fn(ParseNode $n) => $o->setStayTo($n->getDateTimeValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'uses' => fn(ParseNode $n) => $o->setUses($n->getFloatValue()),
            'validFrom' => fn(ParseNode $n) => $o->setValidFrom($n->getDateTimeValue()),
            'validTo' => fn(ParseNode $n) => $o->setValidTo($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the firstBookingOnly property value. The firstBookingOnly property
     * @return bool|null
    */
    public function getFirstBookingOnly(): ?bool {
        return $this->firstBookingOnly;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the maxNights property value. The maxNights property
     * @return float|null
    */
    public function getMaxNights(): ?float {
        return $this->maxNights;
    }

    /**
     * Gets the maxUses property value. The maxUses property
     * @return float|null
    */
    public function getMaxUses(): ?float {
        return $this->maxUses;
    }

    /**
     * Gets the maxUsesPerCustomer property value. The maxUsesPerCustomer property
     * @return float|null
    */
    public function getMaxUsesPerCustomer(): ?float {
        return $this->maxUsesPerCustomer;
    }

    /**
     * Gets the minNights property value. The minNights property
     * @return float|null
    */
    public function getMinNights(): ?float {
        return $this->minNights;
    }

    /**
     * Gets the percentage property value. The percentage property
     * @return float|null
    */
    public function getPercentage(): ?float {
        return $this->percentage;
    }

    /**
     * Gets the stayFrom property value. The stayFrom property
     * @return DateTime|null
    */
    public function getStayFrom(): ?DateTime {
        return $this->stayFrom;
    }

    /**
     * Gets the stayTo property value. The stayTo property
     * @return DateTime|null
    */
    public function getStayTo(): ?DateTime {
        return $this->stayTo;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the uses property value. The uses property
     * @return float|null
    */
    public function getUses(): ?float {
        return $this->uses;
    }

    /**
     * Gets the validFrom property value. The validFrom property
     * @return DateTime|null
    */
    public function getValidFrom(): ?DateTime {
        return $this->validFrom;
    }

    /**
     * Gets the validTo property value. The validTo property
     * @return DateTime|null
    */
    public function getValidTo(): ?DateTime {
        return $this->validTo;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeBooleanValue('appliesToExtras', $this->getAppliesToExtras());
        $writer->writeBooleanValue('appliesToTouristTax', $this->getAppliesToTouristTax());
        $writer->writeCollectionOfPrimitiveValues('checkInWeekdays', $this->getCheckInWeekdays());
        $writer->writeStringValue('code', $this->getCode());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeBooleanValue('firstBookingOnly', $this->getFirstBookingOnly());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeFloatValue('maxNights', $this->getMaxNights());
        $writer->writeFloatValue('maxUses', $this->getMaxUses());
        $writer->writeFloatValue('maxUsesPerCustomer', $this->getMaxUsesPerCustomer());
        $writer->writeFloatValue('minNights', $this->getMinNights());
        $writer->writeFloatValue('percentage', $this->getPercentage());
        $writer->writeDateTimeValue('stayFrom', $this->getStayFrom());
        $writer->writeDateTimeValue('stayTo', $this->getStayTo());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeFloatValue('uses', $this->getUses());
        $writer->writeDateTimeValue('validFrom', $this->getValidFrom());
        $writer->writeDateTimeValue('validTo', $this->getValidTo());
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
     * Sets the appliesToExtras property value. The appliesToExtras property
     * @param bool|null $value Value to set for the appliesToExtras property.
    */
    public function setAppliesToExtras(?bool $value): void {
        $this->appliesToExtras = $value;
    }

    /**
     * Sets the appliesToTouristTax property value. The appliesToTouristTax property
     * @param bool|null $value Value to set for the appliesToTouristTax property.
    */
    public function setAppliesToTouristTax(?bool $value): void {
        $this->appliesToTouristTax = $value;
    }

    /**
     * Sets the checkInWeekdays property value. The checkInWeekdays property
     * @param array<float>|null $value Value to set for the checkInWeekdays property.
    */
    public function setCheckInWeekdays(?array $value): void {
        $this->checkInWeekdays = $value;
    }

    /**
     * Sets the code property value. The code property
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->code = $value;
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
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the firstBookingOnly property value. The firstBookingOnly property
     * @param bool|null $value Value to set for the firstBookingOnly property.
    */
    public function setFirstBookingOnly(?bool $value): void {
        $this->firstBookingOnly = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the maxNights property value. The maxNights property
     * @param float|null $value Value to set for the maxNights property.
    */
    public function setMaxNights(?float $value): void {
        $this->maxNights = $value;
    }

    /**
     * Sets the maxUses property value. The maxUses property
     * @param float|null $value Value to set for the maxUses property.
    */
    public function setMaxUses(?float $value): void {
        $this->maxUses = $value;
    }

    /**
     * Sets the maxUsesPerCustomer property value. The maxUsesPerCustomer property
     * @param float|null $value Value to set for the maxUsesPerCustomer property.
    */
    public function setMaxUsesPerCustomer(?float $value): void {
        $this->maxUsesPerCustomer = $value;
    }

    /**
     * Sets the minNights property value. The minNights property
     * @param float|null $value Value to set for the minNights property.
    */
    public function setMinNights(?float $value): void {
        $this->minNights = $value;
    }

    /**
     * Sets the percentage property value. The percentage property
     * @param float|null $value Value to set for the percentage property.
    */
    public function setPercentage(?float $value): void {
        $this->percentage = $value;
    }

    /**
     * Sets the stayFrom property value. The stayFrom property
     * @param DateTime|null $value Value to set for the stayFrom property.
    */
    public function setStayFrom(?DateTime $value): void {
        $this->stayFrom = $value;
    }

    /**
     * Sets the stayTo property value. The stayTo property
     * @param DateTime|null $value Value to set for the stayTo property.
    */
    public function setStayTo(?DateTime $value): void {
        $this->stayTo = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the uses property value. The uses property
     * @param float|null $value Value to set for the uses property.
    */
    public function setUses(?float $value): void {
        $this->uses = $value;
    }

    /**
     * Sets the validFrom property value. The validFrom property
     * @param DateTime|null $value Value to set for the validFrom property.
    */
    public function setValidFrom(?DateTime $value): void {
        $this->validFrom = $value;
    }

    /**
     * Sets the validTo property value. The validTo property
     * @param DateTime|null $value Value to set for the validTo property.
    */
    public function setValidTo(?DateTime $value): void {
        $this->validTo = $value;
    }

}
