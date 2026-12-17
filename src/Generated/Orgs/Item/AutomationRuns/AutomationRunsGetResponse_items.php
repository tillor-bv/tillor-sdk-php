<?php

namespace Tillor\Generated\Orgs\Item\AutomationRuns;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class AutomationRunsGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $automationId The automationId property
    */
    private ?string $automationId = null;
    
    /**
     * @var string|null $error The error property
    */
    private ?string $error = null;
    
    /**
     * @var string|null $eventKey The eventKey property
    */
    private ?string $eventKey = null;
    
    /**
     * @var DateTime|null $finishedAt The finishedAt property
    */
    private ?DateTime $finishedAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $idempotencyKey The idempotencyKey property
    */
    private ?string $idempotencyKey = null;
    
    /**
     * @var array<AutomationRunsGetResponse_items_inheritedSteps>|null $inheritedSteps The inheritedSteps property
    */
    private ?array $inheritedSteps = null;
    
    /**
     * @var float|null $loopIndex The loopIndex property
    */
    private ?float $loopIndex = null;
    
    /**
     * @var string|null $nextNodeId The nextNodeId property
    */
    private ?string $nextNodeId = null;
    
    /**
     * @var array<AutomationRunsGetResponse_items_parallelBranches>|null $parallelBranches The parallelBranches property
    */
    private ?array $parallelBranches = null;
    
    /**
     * @var string|null $parentRunId The parentRunId property
    */
    private ?string $parentRunId = null;
    
    /**
     * @var DateTime|null $resumeAt The resumeAt property
    */
    private ?DateTime $resumeAt = null;
    
    /**
     * @var DateTime|null $startedAt The startedAt property
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var AutomationRunsGetResponse_items_status|null $status The status property
    */
    private ?AutomationRunsGetResponse_items_status $status = null;
    
    /**
     * @var string|null $subjectId The subjectId property
    */
    private ?string $subjectId = null;
    
    /**
     * @var string|null $traceId The traceId property
    */
    private ?string $traceId = null;
    
    /**
     * @var string|null $triggerRunsBaseUrl The triggerRunsBaseUrl property
    */
    private ?string $triggerRunsBaseUrl = null;
    
    /**
     * @var string|null $triggerRunUrl The triggerRunUrl property
    */
    private ?string $triggerRunUrl = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var array<string>|null $waitEventKeys The waitEventKeys property
    */
    private ?array $waitEventKeys = null;
    
    /**
     * @var string|null $waitSubjectId The waitSubjectId property
    */
    private ?string $waitSubjectId = null;
    
    /**
     * @var string|null $wakeUpRunId The wakeUpRunId property
    */
    private ?string $wakeUpRunId = null;
    
    /**
     * Instantiates a new AutomationRunsGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationRunsGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationRunsGetResponse_items {
        return new AutomationRunsGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the automationId property value. The automationId property
     * @return string|null
    */
    public function getAutomationId(): ?string {
        return $this->automationId;
    }

    /**
     * Gets the error property value. The error property
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * Gets the eventKey property value. The eventKey property
     * @return string|null
    */
    public function getEventKey(): ?string {
        return $this->eventKey;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'automationId' => fn(ParseNode $n) => $o->setAutomationId($n->getStringValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'eventKey' => fn(ParseNode $n) => $o->setEventKey($n->getStringValue()),
            'finishedAt' => fn(ParseNode $n) => $o->setFinishedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'idempotencyKey' => fn(ParseNode $n) => $o->setIdempotencyKey($n->getStringValue()),
            'inheritedSteps' => fn(ParseNode $n) => $o->setInheritedSteps($n->getCollectionOfObjectValues([AutomationRunsGetResponse_items_inheritedSteps::class, 'createFromDiscriminatorValue'])),
            'loopIndex' => fn(ParseNode $n) => $o->setLoopIndex($n->getFloatValue()),
            'nextNodeId' => fn(ParseNode $n) => $o->setNextNodeId($n->getStringValue()),
            'parallelBranches' => fn(ParseNode $n) => $o->setParallelBranches($n->getCollectionOfObjectValues([AutomationRunsGetResponse_items_parallelBranches::class, 'createFromDiscriminatorValue'])),
            'parentRunId' => fn(ParseNode $n) => $o->setParentRunId($n->getStringValue()),
            'resumeAt' => fn(ParseNode $n) => $o->setResumeAt($n->getDateTimeValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AutomationRunsGetResponse_items_status::class)),
            'subjectId' => fn(ParseNode $n) => $o->setSubjectId($n->getStringValue()),
            'traceId' => fn(ParseNode $n) => $o->setTraceId($n->getStringValue()),
            'triggerRunUrl' => fn(ParseNode $n) => $o->setTriggerRunUrl($n->getStringValue()),
            'triggerRunsBaseUrl' => fn(ParseNode $n) => $o->setTriggerRunsBaseUrl($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'waitEventKeys' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setWaitEventKeys($val);
            },
            'waitSubjectId' => fn(ParseNode $n) => $o->setWaitSubjectId($n->getStringValue()),
            'wakeUpRunId' => fn(ParseNode $n) => $o->setWakeUpRunId($n->getStringValue()),
        ];
    }

    /**
     * Gets the finishedAt property value. The finishedAt property
     * @return DateTime|null
    */
    public function getFinishedAt(): ?DateTime {
        return $this->finishedAt;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the idempotencyKey property value. The idempotencyKey property
     * @return string|null
    */
    public function getIdempotencyKey(): ?string {
        return $this->idempotencyKey;
    }

    /**
     * Gets the inheritedSteps property value. The inheritedSteps property
     * @return array<AutomationRunsGetResponse_items_inheritedSteps>|null
    */
    public function getInheritedSteps(): ?array {
        return $this->inheritedSteps;
    }

    /**
     * Gets the loopIndex property value. The loopIndex property
     * @return float|null
    */
    public function getLoopIndex(): ?float {
        return $this->loopIndex;
    }

    /**
     * Gets the nextNodeId property value. The nextNodeId property
     * @return string|null
    */
    public function getNextNodeId(): ?string {
        return $this->nextNodeId;
    }

    /**
     * Gets the parallelBranches property value. The parallelBranches property
     * @return array<AutomationRunsGetResponse_items_parallelBranches>|null
    */
    public function getParallelBranches(): ?array {
        return $this->parallelBranches;
    }

    /**
     * Gets the parentRunId property value. The parentRunId property
     * @return string|null
    */
    public function getParentRunId(): ?string {
        return $this->parentRunId;
    }

    /**
     * Gets the resumeAt property value. The resumeAt property
     * @return DateTime|null
    */
    public function getResumeAt(): ?DateTime {
        return $this->resumeAt;
    }

    /**
     * Gets the startedAt property value. The startedAt property
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
    }

    /**
     * Gets the status property value. The status property
     * @return AutomationRunsGetResponse_items_status|null
    */
    public function getStatus(): ?AutomationRunsGetResponse_items_status {
        return $this->status;
    }

    /**
     * Gets the subjectId property value. The subjectId property
     * @return string|null
    */
    public function getSubjectId(): ?string {
        return $this->subjectId;
    }

    /**
     * Gets the traceId property value. The traceId property
     * @return string|null
    */
    public function getTraceId(): ?string {
        return $this->traceId;
    }

    /**
     * Gets the triggerRunsBaseUrl property value. The triggerRunsBaseUrl property
     * @return string|null
    */
    public function getTriggerRunsBaseUrl(): ?string {
        return $this->triggerRunsBaseUrl;
    }

    /**
     * Gets the triggerRunUrl property value. The triggerRunUrl property
     * @return string|null
    */
    public function getTriggerRunUrl(): ?string {
        return $this->triggerRunUrl;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the waitEventKeys property value. The waitEventKeys property
     * @return array<string>|null
    */
    public function getWaitEventKeys(): ?array {
        return $this->waitEventKeys;
    }

    /**
     * Gets the waitSubjectId property value. The waitSubjectId property
     * @return string|null
    */
    public function getWaitSubjectId(): ?string {
        return $this->waitSubjectId;
    }

    /**
     * Gets the wakeUpRunId property value. The wakeUpRunId property
     * @return string|null
    */
    public function getWakeUpRunId(): ?string {
        return $this->wakeUpRunId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('automationId', $this->getAutomationId());
        $writer->writeStringValue('error', $this->getError());
        $writer->writeStringValue('eventKey', $this->getEventKey());
        $writer->writeDateTimeValue('finishedAt', $this->getFinishedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('idempotencyKey', $this->getIdempotencyKey());
        $writer->writeCollectionOfObjectValues('inheritedSteps', $this->getInheritedSteps());
        $writer->writeFloatValue('loopIndex', $this->getLoopIndex());
        $writer->writeStringValue('nextNodeId', $this->getNextNodeId());
        $writer->writeCollectionOfObjectValues('parallelBranches', $this->getParallelBranches());
        $writer->writeStringValue('parentRunId', $this->getParentRunId());
        $writer->writeDateTimeValue('resumeAt', $this->getResumeAt());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('subjectId', $this->getSubjectId());
        $writer->writeStringValue('traceId', $this->getTraceId());
        $writer->writeStringValue('triggerRunsBaseUrl', $this->getTriggerRunsBaseUrl());
        $writer->writeStringValue('triggerRunUrl', $this->getTriggerRunUrl());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeCollectionOfPrimitiveValues('waitEventKeys', $this->getWaitEventKeys());
        $writer->writeStringValue('waitSubjectId', $this->getWaitSubjectId());
        $writer->writeStringValue('wakeUpRunId', $this->getWakeUpRunId());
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
     * Sets the automationId property value. The automationId property
     * @param string|null $value Value to set for the automationId property.
    */
    public function setAutomationId(?string $value): void {
        $this->automationId = $value;
    }

    /**
     * Sets the error property value. The error property
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the eventKey property value. The eventKey property
     * @param string|null $value Value to set for the eventKey property.
    */
    public function setEventKey(?string $value): void {
        $this->eventKey = $value;
    }

    /**
     * Sets the finishedAt property value. The finishedAt property
     * @param DateTime|null $value Value to set for the finishedAt property.
    */
    public function setFinishedAt(?DateTime $value): void {
        $this->finishedAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the idempotencyKey property value. The idempotencyKey property
     * @param string|null $value Value to set for the idempotencyKey property.
    */
    public function setIdempotencyKey(?string $value): void {
        $this->idempotencyKey = $value;
    }

    /**
     * Sets the inheritedSteps property value. The inheritedSteps property
     * @param array<AutomationRunsGetResponse_items_inheritedSteps>|null $value Value to set for the inheritedSteps property.
    */
    public function setInheritedSteps(?array $value): void {
        $this->inheritedSteps = $value;
    }

    /**
     * Sets the loopIndex property value. The loopIndex property
     * @param float|null $value Value to set for the loopIndex property.
    */
    public function setLoopIndex(?float $value): void {
        $this->loopIndex = $value;
    }

    /**
     * Sets the nextNodeId property value. The nextNodeId property
     * @param string|null $value Value to set for the nextNodeId property.
    */
    public function setNextNodeId(?string $value): void {
        $this->nextNodeId = $value;
    }

    /**
     * Sets the parallelBranches property value. The parallelBranches property
     * @param array<AutomationRunsGetResponse_items_parallelBranches>|null $value Value to set for the parallelBranches property.
    */
    public function setParallelBranches(?array $value): void {
        $this->parallelBranches = $value;
    }

    /**
     * Sets the parentRunId property value. The parentRunId property
     * @param string|null $value Value to set for the parentRunId property.
    */
    public function setParentRunId(?string $value): void {
        $this->parentRunId = $value;
    }

    /**
     * Sets the resumeAt property value. The resumeAt property
     * @param DateTime|null $value Value to set for the resumeAt property.
    */
    public function setResumeAt(?DateTime $value): void {
        $this->resumeAt = $value;
    }

    /**
     * Sets the startedAt property value. The startedAt property
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param AutomationRunsGetResponse_items_status|null $value Value to set for the status property.
    */
    public function setStatus(?AutomationRunsGetResponse_items_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subjectId property value. The subjectId property
     * @param string|null $value Value to set for the subjectId property.
    */
    public function setSubjectId(?string $value): void {
        $this->subjectId = $value;
    }

    /**
     * Sets the traceId property value. The traceId property
     * @param string|null $value Value to set for the traceId property.
    */
    public function setTraceId(?string $value): void {
        $this->traceId = $value;
    }

    /**
     * Sets the triggerRunsBaseUrl property value. The triggerRunsBaseUrl property
     * @param string|null $value Value to set for the triggerRunsBaseUrl property.
    */
    public function setTriggerRunsBaseUrl(?string $value): void {
        $this->triggerRunsBaseUrl = $value;
    }

    /**
     * Sets the triggerRunUrl property value. The triggerRunUrl property
     * @param string|null $value Value to set for the triggerRunUrl property.
    */
    public function setTriggerRunUrl(?string $value): void {
        $this->triggerRunUrl = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the waitEventKeys property value. The waitEventKeys property
     * @param array<string>|null $value Value to set for the waitEventKeys property.
    */
    public function setWaitEventKeys(?array $value): void {
        $this->waitEventKeys = $value;
    }

    /**
     * Sets the waitSubjectId property value. The waitSubjectId property
     * @param string|null $value Value to set for the waitSubjectId property.
    */
    public function setWaitSubjectId(?string $value): void {
        $this->waitSubjectId = $value;
    }

    /**
     * Sets the wakeUpRunId property value. The wakeUpRunId property
     * @param string|null $value Value to set for the wakeUpRunId property.
    */
    public function setWakeUpRunId(?string $value): void {
        $this->wakeUpRunId = $value;
    }

}
