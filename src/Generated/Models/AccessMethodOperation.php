<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class AccessMethodOperation implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $accessControllerId The accessControllerId property
    */
    private ?string $accessControllerId = null;
    
    /**
     * @var string|null $accessMethodId The accessMethodId property
    */
    private ?string $accessMethodId = null;
    
    /**
     * @var AccessMethodOperation_action|null $action The action property
    */
    private ?AccessMethodOperation_action $action = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $claimedAt The claimedAt property
    */
    private ?DateTime $claimedAt = null;
    
    /**
     * @var array<string>|null $commands The commands property
    */
    private ?array $commands = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var DateTime|null $executedAt The executedAt property
    */
    private ?DateTime $executedAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<string>|null $responses The responses property
    */
    private ?array $responses = null;
    
    /**
     * @var AccessMethodOperation_status|null $status The status property
    */
    private ?AccessMethodOperation_status $status = null;
    
    /**
     * @var AccessMethodOperation_targetAccessMethodType|null $targetAccessMethodType The targetAccessMethodType property
    */
    private ?AccessMethodOperation_targetAccessMethodType $targetAccessMethodType = null;
    
    /**
     * @var string|null $targetAccessMethodValue The targetAccessMethodValue property
    */
    private ?string $targetAccessMethodValue = null;
    
    /**
     * @var string|null $targetCustomerId The targetCustomerId property
    */
    private ?string $targetCustomerId = null;
    
    /**
     * @var DateTime|null $targetPeriodFrom The targetPeriodFrom property
    */
    private ?DateTime $targetPeriodFrom = null;
    
    /**
     * @var DateTime|null $targetPeriodTo The targetPeriodTo property
    */
    private ?DateTime $targetPeriodTo = null;
    
    /**
     * @var string|null $triggeredById The triggeredById property
    */
    private ?string $triggeredById = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new AccessMethodOperation and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodOperation
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodOperation {
        return new AccessMethodOperation();
    }

    /**
     * Gets the accessControllerId property value. The accessControllerId property
     * @return string|null
    */
    public function getAccessControllerId(): ?string {
        return $this->accessControllerId;
    }

    /**
     * Gets the accessMethodId property value. The accessMethodId property
     * @return string|null
    */
    public function getAccessMethodId(): ?string {
        return $this->accessMethodId;
    }

    /**
     * Gets the action property value. The action property
     * @return AccessMethodOperation_action|null
    */
    public function getAction(): ?AccessMethodOperation_action {
        return $this->action;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the claimedAt property value. The claimedAt property
     * @return DateTime|null
    */
    public function getClaimedAt(): ?DateTime {
        return $this->claimedAt;
    }

    /**
     * Gets the commands property value. The commands property
     * @return array<string>|null
    */
    public function getCommands(): ?array {
        return $this->commands;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the executedAt property value. The executedAt property
     * @return DateTime|null
    */
    public function getExecutedAt(): ?DateTime {
        return $this->executedAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessControllerId' => fn(ParseNode $n) => $o->setAccessControllerId($n->getStringValue()),
            'accessMethodId' => fn(ParseNode $n) => $o->setAccessMethodId($n->getStringValue()),
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(AccessMethodOperation_action::class)),
            'claimedAt' => fn(ParseNode $n) => $o->setClaimedAt($n->getDateTimeValue()),
            'commands' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCommands($val);
            },
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'executedAt' => fn(ParseNode $n) => $o->setExecutedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'responses' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setResponses($val);
            },
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AccessMethodOperation_status::class)),
            'targetAccessMethodType' => fn(ParseNode $n) => $o->setTargetAccessMethodType($n->getEnumValue(AccessMethodOperation_targetAccessMethodType::class)),
            'targetAccessMethodValue' => fn(ParseNode $n) => $o->setTargetAccessMethodValue($n->getStringValue()),
            'targetCustomerId' => fn(ParseNode $n) => $o->setTargetCustomerId($n->getStringValue()),
            'targetPeriodFrom' => fn(ParseNode $n) => $o->setTargetPeriodFrom($n->getDateTimeValue()),
            'targetPeriodTo' => fn(ParseNode $n) => $o->setTargetPeriodTo($n->getDateTimeValue()),
            'triggeredById' => fn(ParseNode $n) => $o->setTriggeredById($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the responses property value. The responses property
     * @return array<string>|null
    */
    public function getResponses(): ?array {
        return $this->responses;
    }

    /**
     * Gets the status property value. The status property
     * @return AccessMethodOperation_status|null
    */
    public function getStatus(): ?AccessMethodOperation_status {
        return $this->status;
    }

    /**
     * Gets the targetAccessMethodType property value. The targetAccessMethodType property
     * @return AccessMethodOperation_targetAccessMethodType|null
    */
    public function getTargetAccessMethodType(): ?AccessMethodOperation_targetAccessMethodType {
        return $this->targetAccessMethodType;
    }

    /**
     * Gets the targetAccessMethodValue property value. The targetAccessMethodValue property
     * @return string|null
    */
    public function getTargetAccessMethodValue(): ?string {
        return $this->targetAccessMethodValue;
    }

    /**
     * Gets the targetCustomerId property value. The targetCustomerId property
     * @return string|null
    */
    public function getTargetCustomerId(): ?string {
        return $this->targetCustomerId;
    }

    /**
     * Gets the targetPeriodFrom property value. The targetPeriodFrom property
     * @return DateTime|null
    */
    public function getTargetPeriodFrom(): ?DateTime {
        return $this->targetPeriodFrom;
    }

    /**
     * Gets the targetPeriodTo property value. The targetPeriodTo property
     * @return DateTime|null
    */
    public function getTargetPeriodTo(): ?DateTime {
        return $this->targetPeriodTo;
    }

    /**
     * Gets the triggeredById property value. The triggeredById property
     * @return string|null
    */
    public function getTriggeredById(): ?string {
        return $this->triggeredById;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('accessControllerId', $this->getAccessControllerId());
        $writer->writeStringValue('accessMethodId', $this->getAccessMethodId());
        $writer->writeEnumValue('action', $this->getAction());
        $writer->writeDateTimeValue('claimedAt', $this->getClaimedAt());
        $writer->writeCollectionOfPrimitiveValues('commands', $this->getCommands());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('executedAt', $this->getExecutedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfPrimitiveValues('responses', $this->getResponses());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('targetAccessMethodType', $this->getTargetAccessMethodType());
        $writer->writeStringValue('targetAccessMethodValue', $this->getTargetAccessMethodValue());
        $writer->writeStringValue('targetCustomerId', $this->getTargetCustomerId());
        $writer->writeDateTimeValue('targetPeriodFrom', $this->getTargetPeriodFrom());
        $writer->writeDateTimeValue('targetPeriodTo', $this->getTargetPeriodTo());
        $writer->writeStringValue('triggeredById', $this->getTriggeredById());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessControllerId property value. The accessControllerId property
     * @param string|null $value Value to set for the accessControllerId property.
    */
    public function setAccessControllerId(?string $value): void {
        $this->accessControllerId = $value;
    }

    /**
     * Sets the accessMethodId property value. The accessMethodId property
     * @param string|null $value Value to set for the accessMethodId property.
    */
    public function setAccessMethodId(?string $value): void {
        $this->accessMethodId = $value;
    }

    /**
     * Sets the action property value. The action property
     * @param AccessMethodOperation_action|null $value Value to set for the action property.
    */
    public function setAction(?AccessMethodOperation_action $value): void {
        $this->action = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the claimedAt property value. The claimedAt property
     * @param DateTime|null $value Value to set for the claimedAt property.
    */
    public function setClaimedAt(?DateTime $value): void {
        $this->claimedAt = $value;
    }

    /**
     * Sets the commands property value. The commands property
     * @param array<string>|null $value Value to set for the commands property.
    */
    public function setCommands(?array $value): void {
        $this->commands = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the executedAt property value. The executedAt property
     * @param DateTime|null $value Value to set for the executedAt property.
    */
    public function setExecutedAt(?DateTime $value): void {
        $this->executedAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the responses property value. The responses property
     * @param array<string>|null $value Value to set for the responses property.
    */
    public function setResponses(?array $value): void {
        $this->responses = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param AccessMethodOperation_status|null $value Value to set for the status property.
    */
    public function setStatus(?AccessMethodOperation_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the targetAccessMethodType property value. The targetAccessMethodType property
     * @param AccessMethodOperation_targetAccessMethodType|null $value Value to set for the targetAccessMethodType property.
    */
    public function setTargetAccessMethodType(?AccessMethodOperation_targetAccessMethodType $value): void {
        $this->targetAccessMethodType = $value;
    }

    /**
     * Sets the targetAccessMethodValue property value. The targetAccessMethodValue property
     * @param string|null $value Value to set for the targetAccessMethodValue property.
    */
    public function setTargetAccessMethodValue(?string $value): void {
        $this->targetAccessMethodValue = $value;
    }

    /**
     * Sets the targetCustomerId property value. The targetCustomerId property
     * @param string|null $value Value to set for the targetCustomerId property.
    */
    public function setTargetCustomerId(?string $value): void {
        $this->targetCustomerId = $value;
    }

    /**
     * Sets the targetPeriodFrom property value. The targetPeriodFrom property
     * @param DateTime|null $value Value to set for the targetPeriodFrom property.
    */
    public function setTargetPeriodFrom(?DateTime $value): void {
        $this->targetPeriodFrom = $value;
    }

    /**
     * Sets the targetPeriodTo property value. The targetPeriodTo property
     * @param DateTime|null $value Value to set for the targetPeriodTo property.
    */
    public function setTargetPeriodTo(?DateTime $value): void {
        $this->targetPeriodTo = $value;
    }

    /**
     * Sets the triggeredById property value. The triggeredById property
     * @param string|null $value Value to set for the triggeredById property.
    */
    public function setTriggeredById(?string $value): void {
        $this->triggeredById = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
