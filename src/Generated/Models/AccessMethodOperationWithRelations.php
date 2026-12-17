<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class AccessMethodOperationWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var AccessMethodOperationWithRelations_accessController|null $accessController Only in the response when the request has `include=accessController`.
    */
    private ?AccessMethodOperationWithRelations_accessController $accessController = null;
    
    /**
     * @var string|null $accessControllerId The accessControllerId property
    */
    private ?string $accessControllerId = null;
    
    /**
     * @var AccessMethodOperationWithRelations_accessMethod|null $accessMethod Only in the response when the request has `include=accessMethod`.
    */
    private ?AccessMethodOperationWithRelations_accessMethod $accessMethod = null;
    
    /**
     * @var string|null $accessMethodId The accessMethodId property
    */
    private ?string $accessMethodId = null;
    
    /**
     * @var AccessMethodOperationWithRelations_action|null $action The action property
    */
    private ?AccessMethodOperationWithRelations_action $action = null;
    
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
     * @var AccessMethodOperationWithRelations_status|null $status The status property
    */
    private ?AccessMethodOperationWithRelations_status $status = null;
    
    /**
     * @var AccessMethodOperationWithRelations_targetAccessMethodType|null $targetAccessMethodType The targetAccessMethodType property
    */
    private ?AccessMethodOperationWithRelations_targetAccessMethodType $targetAccessMethodType = null;
    
    /**
     * @var string|null $targetAccessMethodValue The targetAccessMethodValue property
    */
    private ?string $targetAccessMethodValue = null;
    
    /**
     * @var AccessMethodOperationWithRelations_targetCustomer|null $targetCustomer Only in the response when the request has `include=targetCustomer`.
    */
    private ?AccessMethodOperationWithRelations_targetCustomer $targetCustomer = null;
    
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
     * @var AccessMethodOperationWithRelations_triggeredBy|null $triggeredBy Only in the response when the request has `include=triggeredBy`.
    */
    private ?AccessMethodOperationWithRelations_triggeredBy $triggeredBy = null;
    
    /**
     * @var string|null $triggeredById The triggeredById property
    */
    private ?string $triggeredById = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new AccessMethodOperationWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodOperationWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodOperationWithRelations {
        return new AccessMethodOperationWithRelations();
    }

    /**
     * Gets the accessController property value. Only in the response when the request has `include=accessController`.
     * @return AccessMethodOperationWithRelations_accessController|null
    */
    public function getAccessController(): ?AccessMethodOperationWithRelations_accessController {
        return $this->accessController;
    }

    /**
     * Gets the accessControllerId property value. The accessControllerId property
     * @return string|null
    */
    public function getAccessControllerId(): ?string {
        return $this->accessControllerId;
    }

    /**
     * Gets the accessMethod property value. Only in the response when the request has `include=accessMethod`.
     * @return AccessMethodOperationWithRelations_accessMethod|null
    */
    public function getAccessMethod(): ?AccessMethodOperationWithRelations_accessMethod {
        return $this->accessMethod;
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
     * @return AccessMethodOperationWithRelations_action|null
    */
    public function getAction(): ?AccessMethodOperationWithRelations_action {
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
            'accessController' => fn(ParseNode $n) => $o->setAccessController($n->getObjectValue([AccessMethodOperationWithRelations_accessController::class, 'createFromDiscriminatorValue'])),
            'accessControllerId' => fn(ParseNode $n) => $o->setAccessControllerId($n->getStringValue()),
            'accessMethod' => fn(ParseNode $n) => $o->setAccessMethod($n->getObjectValue([AccessMethodOperationWithRelations_accessMethod::class, 'createFromDiscriminatorValue'])),
            'accessMethodId' => fn(ParseNode $n) => $o->setAccessMethodId($n->getStringValue()),
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(AccessMethodOperationWithRelations_action::class)),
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
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AccessMethodOperationWithRelations_status::class)),
            'targetAccessMethodType' => fn(ParseNode $n) => $o->setTargetAccessMethodType($n->getEnumValue(AccessMethodOperationWithRelations_targetAccessMethodType::class)),
            'targetAccessMethodValue' => fn(ParseNode $n) => $o->setTargetAccessMethodValue($n->getStringValue()),
            'targetCustomer' => fn(ParseNode $n) => $o->setTargetCustomer($n->getObjectValue([AccessMethodOperationWithRelations_targetCustomer::class, 'createFromDiscriminatorValue'])),
            'targetCustomerId' => fn(ParseNode $n) => $o->setTargetCustomerId($n->getStringValue()),
            'targetPeriodFrom' => fn(ParseNode $n) => $o->setTargetPeriodFrom($n->getDateTimeValue()),
            'targetPeriodTo' => fn(ParseNode $n) => $o->setTargetPeriodTo($n->getDateTimeValue()),
            'triggeredBy' => fn(ParseNode $n) => $o->setTriggeredBy($n->getObjectValue([AccessMethodOperationWithRelations_triggeredBy::class, 'createFromDiscriminatorValue'])),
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
     * @return AccessMethodOperationWithRelations_status|null
    */
    public function getStatus(): ?AccessMethodOperationWithRelations_status {
        return $this->status;
    }

    /**
     * Gets the targetAccessMethodType property value. The targetAccessMethodType property
     * @return AccessMethodOperationWithRelations_targetAccessMethodType|null
    */
    public function getTargetAccessMethodType(): ?AccessMethodOperationWithRelations_targetAccessMethodType {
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
     * Gets the targetCustomer property value. Only in the response when the request has `include=targetCustomer`.
     * @return AccessMethodOperationWithRelations_targetCustomer|null
    */
    public function getTargetCustomer(): ?AccessMethodOperationWithRelations_targetCustomer {
        return $this->targetCustomer;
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
     * Gets the triggeredBy property value. Only in the response when the request has `include=triggeredBy`.
     * @return AccessMethodOperationWithRelations_triggeredBy|null
    */
    public function getTriggeredBy(): ?AccessMethodOperationWithRelations_triggeredBy {
        return $this->triggeredBy;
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
        $writer->writeObjectValue('accessController', $this->getAccessController());
        $writer->writeStringValue('accessControllerId', $this->getAccessControllerId());
        $writer->writeObjectValue('accessMethod', $this->getAccessMethod());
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
        $writer->writeObjectValue('targetCustomer', $this->getTargetCustomer());
        $writer->writeStringValue('targetCustomerId', $this->getTargetCustomerId());
        $writer->writeDateTimeValue('targetPeriodFrom', $this->getTargetPeriodFrom());
        $writer->writeDateTimeValue('targetPeriodTo', $this->getTargetPeriodTo());
        $writer->writeObjectValue('triggeredBy', $this->getTriggeredBy());
        $writer->writeStringValue('triggeredById', $this->getTriggeredById());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessController property value. Only in the response when the request has `include=accessController`.
     * @param AccessMethodOperationWithRelations_accessController|null $value Value to set for the accessController property.
    */
    public function setAccessController(?AccessMethodOperationWithRelations_accessController $value): void {
        $this->accessController = $value;
    }

    /**
     * Sets the accessControllerId property value. The accessControllerId property
     * @param string|null $value Value to set for the accessControllerId property.
    */
    public function setAccessControllerId(?string $value): void {
        $this->accessControllerId = $value;
    }

    /**
     * Sets the accessMethod property value. Only in the response when the request has `include=accessMethod`.
     * @param AccessMethodOperationWithRelations_accessMethod|null $value Value to set for the accessMethod property.
    */
    public function setAccessMethod(?AccessMethodOperationWithRelations_accessMethod $value): void {
        $this->accessMethod = $value;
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
     * @param AccessMethodOperationWithRelations_action|null $value Value to set for the action property.
    */
    public function setAction(?AccessMethodOperationWithRelations_action $value): void {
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
     * @param AccessMethodOperationWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?AccessMethodOperationWithRelations_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the targetAccessMethodType property value. The targetAccessMethodType property
     * @param AccessMethodOperationWithRelations_targetAccessMethodType|null $value Value to set for the targetAccessMethodType property.
    */
    public function setTargetAccessMethodType(?AccessMethodOperationWithRelations_targetAccessMethodType $value): void {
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
     * Sets the targetCustomer property value. Only in the response when the request has `include=targetCustomer`.
     * @param AccessMethodOperationWithRelations_targetCustomer|null $value Value to set for the targetCustomer property.
    */
    public function setTargetCustomer(?AccessMethodOperationWithRelations_targetCustomer $value): void {
        $this->targetCustomer = $value;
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
     * Sets the triggeredBy property value. Only in the response when the request has `include=triggeredBy`.
     * @param AccessMethodOperationWithRelations_triggeredBy|null $value Value to set for the triggeredBy property.
    */
    public function setTriggeredBy(?AccessMethodOperationWithRelations_triggeredBy $value): void {
        $this->triggeredBy = $value;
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
