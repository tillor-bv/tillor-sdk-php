<?php

namespace Tillor\Generated\Orgs\Item\Scim;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ScimGetResponse_groups implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $deletedAt The deletedAt property
    */
    private ?DateTime $deletedAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $displayName The displayName property
    */
    private ?string $displayName = null;
    
    /**
     * @var bool|null $dynamic The dynamic property
    */
    private ?bool $dynamic = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var bool|null $hasTeam The hasTeam property
    */
    private ?bool $hasTeam = null;
    
    /**
     * @var bool|null $hybrid The hybrid property
    */
    private ?bool $hybrid = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var ScimGetResponse_groups_kind|null $kind The kind property
    */
    private ?ScimGetResponse_groups_kind $kind = null;
    
    /**
     * @var string|null $mail The mail property
    */
    private ?string $mail = null;
    
    /**
     * @var string|null $staffGroupId The staffGroupId property
    */
    private ?string $staffGroupId = null;
    
    /**
     * Instantiates a new ScimGetResponse_groups and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ScimGetResponse_groups
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ScimGetResponse_groups {
        return new ScimGetResponse_groups();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the deletedAt property value. The deletedAt property
     * @return DateTime|null
    */
    public function getDeletedAt(): ?DateTime {
        return $this->deletedAt;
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
     * Gets the dynamic property value. The dynamic property
     * @return bool|null
    */
    public function getDynamic(): ?bool {
        return $this->dynamic;
    }

    /**
     * Gets the externalId property value. The externalId property
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'dynamic' => fn(ParseNode $n) => $o->setDynamic($n->getBooleanValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'hasTeam' => fn(ParseNode $n) => $o->setHasTeam($n->getBooleanValue()),
            'hybrid' => fn(ParseNode $n) => $o->setHybrid($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(ScimGetResponse_groups_kind::class)),
            'mail' => fn(ParseNode $n) => $o->setMail($n->getStringValue()),
            'staffGroupId' => fn(ParseNode $n) => $o->setStaffGroupId($n->getStringValue()),
        ];
    }

    /**
     * Gets the hasTeam property value. The hasTeam property
     * @return bool|null
    */
    public function getHasTeam(): ?bool {
        return $this->hasTeam;
    }

    /**
     * Gets the hybrid property value. The hybrid property
     * @return bool|null
    */
    public function getHybrid(): ?bool {
        return $this->hybrid;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. The kind property
     * @return ScimGetResponse_groups_kind|null
    */
    public function getKind(): ?ScimGetResponse_groups_kind {
        return $this->kind;
    }

    /**
     * Gets the mail property value. The mail property
     * @return string|null
    */
    public function getMail(): ?string {
        return $this->mail;
    }

    /**
     * Gets the staffGroupId property value. The staffGroupId property
     * @return string|null
    */
    public function getStaffGroupId(): ?string {
        return $this->staffGroupId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeBooleanValue('dynamic', $this->getDynamic());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeBooleanValue('hasTeam', $this->getHasTeam());
        $writer->writeBooleanValue('hybrid', $this->getHybrid());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('mail', $this->getMail());
        $writer->writeStringValue('staffGroupId', $this->getStaffGroupId());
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
     * Sets the deletedAt property value. The deletedAt property
     * @param DateTime|null $value Value to set for the deletedAt property.
    */
    public function setDeletedAt(?DateTime $value): void {
        $this->deletedAt = $value;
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
     * Sets the dynamic property value. The dynamic property
     * @param bool|null $value Value to set for the dynamic property.
    */
    public function setDynamic(?bool $value): void {
        $this->dynamic = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the hasTeam property value. The hasTeam property
     * @param bool|null $value Value to set for the hasTeam property.
    */
    public function setHasTeam(?bool $value): void {
        $this->hasTeam = $value;
    }

    /**
     * Sets the hybrid property value. The hybrid property
     * @param bool|null $value Value to set for the hybrid property.
    */
    public function setHybrid(?bool $value): void {
        $this->hybrid = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param ScimGetResponse_groups_kind|null $value Value to set for the kind property.
    */
    public function setKind(?ScimGetResponse_groups_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the mail property value. The mail property
     * @param string|null $value Value to set for the mail property.
    */
    public function setMail(?string $value): void {
        $this->mail = $value;
    }

    /**
     * Sets the staffGroupId property value. The staffGroupId property
     * @param string|null $value Value to set for the staffGroupId property.
    */
    public function setStaffGroupId(?string $value): void {
        $this->staffGroupId = $value;
    }

}
