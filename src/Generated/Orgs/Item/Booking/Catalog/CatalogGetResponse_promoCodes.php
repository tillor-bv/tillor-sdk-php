<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CatalogGetResponse_promoCodes implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var array<int>|null $checkInWeekdays The checkInWeekdays property
    */
    private ?array $checkInWeekdays = null;
    
    /**
     * @var string|null $code The code property
    */
    private ?string $code = null;
    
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
     * @var int|null $maxNights The maxNights property
    */
    private ?int $maxNights = null;
    
    /**
     * @var int|null $maxUses The maxUses property
    */
    private ?int $maxUses = null;
    
    /**
     * @var int|null $maxUsesPerCustomer The maxUsesPerCustomer property
    */
    private ?int $maxUsesPerCustomer = null;
    
    /**
     * @var int|null $minNights The minNights property
    */
    private ?int $minNights = null;
    
    /**
     * @var float|null $percentage The percentage property
    */
    private ?float $percentage = null;
    
    /**
     * @var string|null $stayFrom The stayFrom property
    */
    private ?string $stayFrom = null;
    
    /**
     * @var string|null $stayTo The stayTo property
    */
    private ?string $stayTo = null;
    
    /**
     * @var array<string>|null $terrainTypeIds The terrainTypeIds property
    */
    private ?array $terrainTypeIds = null;
    
    /**
     * @var int|null $uses The uses property
    */
    private ?int $uses = null;
    
    /**
     * @var string|null $validFrom The validFrom property
    */
    private ?string $validFrom = null;
    
    /**
     * @var string|null $validTo The validTo property
    */
    private ?string $validTo = null;
    
    /**
     * Instantiates a new CatalogGetResponse_promoCodes and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_promoCodes
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_promoCodes {
        return new CatalogGetResponse_promoCodes();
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
     * @return array<int>|null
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
                $val = $n->getCollectionOfPrimitiveValues('int');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'int');
                }
                /** @var array<int>|null $val */
                $this->setCheckInWeekdays($val);
            },
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'firstBookingOnly' => fn(ParseNode $n) => $o->setFirstBookingOnly($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'maxNights' => fn(ParseNode $n) => $o->setMaxNights($n->getIntegerValue()),
            'maxUses' => fn(ParseNode $n) => $o->setMaxUses($n->getIntegerValue()),
            'maxUsesPerCustomer' => fn(ParseNode $n) => $o->setMaxUsesPerCustomer($n->getIntegerValue()),
            'minNights' => fn(ParseNode $n) => $o->setMinNights($n->getIntegerValue()),
            'percentage' => fn(ParseNode $n) => $o->setPercentage($n->getFloatValue()),
            'stayFrom' => fn(ParseNode $n) => $o->setStayFrom($n->getStringValue()),
            'stayTo' => fn(ParseNode $n) => $o->setStayTo($n->getStringValue()),
            'terrainTypeIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTerrainTypeIds($val);
            },
            'uses' => fn(ParseNode $n) => $o->setUses($n->getIntegerValue()),
            'validFrom' => fn(ParseNode $n) => $o->setValidFrom($n->getStringValue()),
            'validTo' => fn(ParseNode $n) => $o->setValidTo($n->getStringValue()),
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
     * @return int|null
    */
    public function getMaxNights(): ?int {
        return $this->maxNights;
    }

    /**
     * Gets the maxUses property value. The maxUses property
     * @return int|null
    */
    public function getMaxUses(): ?int {
        return $this->maxUses;
    }

    /**
     * Gets the maxUsesPerCustomer property value. The maxUsesPerCustomer property
     * @return int|null
    */
    public function getMaxUsesPerCustomer(): ?int {
        return $this->maxUsesPerCustomer;
    }

    /**
     * Gets the minNights property value. The minNights property
     * @return int|null
    */
    public function getMinNights(): ?int {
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
     * @return string|null
    */
    public function getStayFrom(): ?string {
        return $this->stayFrom;
    }

    /**
     * Gets the stayTo property value. The stayTo property
     * @return string|null
    */
    public function getStayTo(): ?string {
        return $this->stayTo;
    }

    /**
     * Gets the terrainTypeIds property value. The terrainTypeIds property
     * @return array<string>|null
    */
    public function getTerrainTypeIds(): ?array {
        return $this->terrainTypeIds;
    }

    /**
     * Gets the uses property value. The uses property
     * @return int|null
    */
    public function getUses(): ?int {
        return $this->uses;
    }

    /**
     * Gets the validFrom property value. The validFrom property
     * @return string|null
    */
    public function getValidFrom(): ?string {
        return $this->validFrom;
    }

    /**
     * Gets the validTo property value. The validTo property
     * @return string|null
    */
    public function getValidTo(): ?string {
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
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeBooleanValue('firstBookingOnly', $this->getFirstBookingOnly());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeIntegerValue('maxNights', $this->getMaxNights());
        $writer->writeIntegerValue('maxUses', $this->getMaxUses());
        $writer->writeIntegerValue('maxUsesPerCustomer', $this->getMaxUsesPerCustomer());
        $writer->writeIntegerValue('minNights', $this->getMinNights());
        $writer->writeFloatValue('percentage', $this->getPercentage());
        $writer->writeStringValue('stayFrom', $this->getStayFrom());
        $writer->writeStringValue('stayTo', $this->getStayTo());
        $writer->writeCollectionOfPrimitiveValues('terrainTypeIds', $this->getTerrainTypeIds());
        $writer->writeIntegerValue('uses', $this->getUses());
        $writer->writeStringValue('validFrom', $this->getValidFrom());
        $writer->writeStringValue('validTo', $this->getValidTo());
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
     * @param array<int>|null $value Value to set for the checkInWeekdays property.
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
     * @param int|null $value Value to set for the maxNights property.
    */
    public function setMaxNights(?int $value): void {
        $this->maxNights = $value;
    }

    /**
     * Sets the maxUses property value. The maxUses property
     * @param int|null $value Value to set for the maxUses property.
    */
    public function setMaxUses(?int $value): void {
        $this->maxUses = $value;
    }

    /**
     * Sets the maxUsesPerCustomer property value. The maxUsesPerCustomer property
     * @param int|null $value Value to set for the maxUsesPerCustomer property.
    */
    public function setMaxUsesPerCustomer(?int $value): void {
        $this->maxUsesPerCustomer = $value;
    }

    /**
     * Sets the minNights property value. The minNights property
     * @param int|null $value Value to set for the minNights property.
    */
    public function setMinNights(?int $value): void {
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
     * @param string|null $value Value to set for the stayFrom property.
    */
    public function setStayFrom(?string $value): void {
        $this->stayFrom = $value;
    }

    /**
     * Sets the stayTo property value. The stayTo property
     * @param string|null $value Value to set for the stayTo property.
    */
    public function setStayTo(?string $value): void {
        $this->stayTo = $value;
    }

    /**
     * Sets the terrainTypeIds property value. The terrainTypeIds property
     * @param array<string>|null $value Value to set for the terrainTypeIds property.
    */
    public function setTerrainTypeIds(?array $value): void {
        $this->terrainTypeIds = $value;
    }

    /**
     * Sets the uses property value. The uses property
     * @param int|null $value Value to set for the uses property.
    */
    public function setUses(?int $value): void {
        $this->uses = $value;
    }

    /**
     * Sets the validFrom property value. The validFrom property
     * @param string|null $value Value to set for the validFrom property.
    */
    public function setValidFrom(?string $value): void {
        $this->validFrom = $value;
    }

    /**
     * Sets the validTo property value. The validTo property
     * @param string|null $value Value to set for the validTo property.
    */
    public function setValidTo(?string $value): void {
        $this->validTo = $value;
    }

}
