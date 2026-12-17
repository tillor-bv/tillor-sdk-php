<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ControllerWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var ControllerWithRelations_controllerGroup|null $controllerGroup Only in the response when the request has `include=controllerGroup`.
    */
    private ?ControllerWithRelations_controllerGroup $controllerGroup = null;
    
    /**
     * @var string|null $controllerGroupId The controllerGroupId property
    */
    private ?string $controllerGroupId = null;
    
    /**
     * @var string|null $controllerSettingsId The controllerSettingsId property
    */
    private ?string $controllerSettingsId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $efuseId The efuseId property
    */
    private ?string $efuseId = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastSeenAt The lastSeenAt property
    */
    private ?DateTime $lastSeenAt = null;
    
    /**
     * @var DateTime|null $lastSyncAt The lastSyncAt property
    */
    private ?DateTime $lastSyncAt = null;
    
    /**
     * @var string|null $model The model property
    */
    private ?string $model = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var array<NfcTagTransaction>|null $nfcTagTransactions Only in the response when the request has `include=nfcTagTransactions`.
    */
    private ?array $nfcTagTransactions = null;
    
    /**
     * @var ControllerWithRelations_paymentPoint|null $paymentPoint Only in the response when the request has `include=paymentPoint`.
    */
    private ?ControllerWithRelations_paymentPoint $paymentPoint = null;
    
    /**
     * @var string|null $paymentPointId The paymentPointId property
    */
    private ?string $paymentPointId = null;
    
    /**
     * @var string|null $publicKeyPem The publicKeyPem property
    */
    private ?string $publicKeyPem = null;
    
    /**
     * @var ControllerWithRelations_settings|null $settings Only in the response when the request has `include=settings`.
    */
    private ?ControllerWithRelations_settings $settings = null;
    
    /**
     * @var string|null $shortCode The shortCode property
    */
    private ?string $shortCode = null;
    
    /**
     * @var ControllerWithRelations_tariffPlan|null $tariffPlan Only in the response when the request has `include=tariffPlan`.
    */
    private ?ControllerWithRelations_tariffPlan $tariffPlan = null;
    
    /**
     * @var string|null $tariffPlanId The tariffPlanId property
    */
    private ?string $tariffPlanId = null;
    
    /**
     * @var ControllerWithRelations_type|null $type The type property
    */
    private ?ControllerWithRelations_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $version The version property
    */
    private ?string $version = null;
    
    /**
     * Instantiates a new ControllerWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllerWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllerWithRelations {
        return new ControllerWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the controllerGroup property value. Only in the response when the request has `include=controllerGroup`.
     * @return ControllerWithRelations_controllerGroup|null
    */
    public function getControllerGroup(): ?ControllerWithRelations_controllerGroup {
        return $this->controllerGroup;
    }

    /**
     * Gets the controllerGroupId property value. The controllerGroupId property
     * @return string|null
    */
    public function getControllerGroupId(): ?string {
        return $this->controllerGroupId;
    }

    /**
     * Gets the controllerSettingsId property value. The controllerSettingsId property
     * @return string|null
    */
    public function getControllerSettingsId(): ?string {
        return $this->controllerSettingsId;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the efuseId property value. The efuseId property
     * @return string|null
    */
    public function getEfuseId(): ?string {
        return $this->efuseId;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'controllerGroup' => fn(ParseNode $n) => $o->setControllerGroup($n->getObjectValue([ControllerWithRelations_controllerGroup::class, 'createFromDiscriminatorValue'])),
            'controllerGroupId' => fn(ParseNode $n) => $o->setControllerGroupId($n->getStringValue()),
            'controllerSettingsId' => fn(ParseNode $n) => $o->setControllerSettingsId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'efuseId' => fn(ParseNode $n) => $o->setEfuseId($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastSeenAt' => fn(ParseNode $n) => $o->setLastSeenAt($n->getDateTimeValue()),
            'lastSyncAt' => fn(ParseNode $n) => $o->setLastSyncAt($n->getDateTimeValue()),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'nfcTagTransactions' => fn(ParseNode $n) => $o->setNfcTagTransactions($n->getCollectionOfObjectValues([NfcTagTransaction::class, 'createFromDiscriminatorValue'])),
            'paymentPoint' => fn(ParseNode $n) => $o->setPaymentPoint($n->getObjectValue([ControllerWithRelations_paymentPoint::class, 'createFromDiscriminatorValue'])),
            'paymentPointId' => fn(ParseNode $n) => $o->setPaymentPointId($n->getStringValue()),
            'publicKeyPem' => fn(ParseNode $n) => $o->setPublicKeyPem($n->getStringValue()),
            'settings' => fn(ParseNode $n) => $o->setSettings($n->getObjectValue([ControllerWithRelations_settings::class, 'createFromDiscriminatorValue'])),
            'shortCode' => fn(ParseNode $n) => $o->setShortCode($n->getStringValue()),
            'tariffPlan' => fn(ParseNode $n) => $o->setTariffPlan($n->getObjectValue([ControllerWithRelations_tariffPlan::class, 'createFromDiscriminatorValue'])),
            'tariffPlanId' => fn(ParseNode $n) => $o->setTariffPlanId($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(ControllerWithRelations_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getStringValue()),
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
     * Gets the lastSeenAt property value. The lastSeenAt property
     * @return DateTime|null
    */
    public function getLastSeenAt(): ?DateTime {
        return $this->lastSeenAt;
    }

    /**
     * Gets the lastSyncAt property value. The lastSyncAt property
     * @return DateTime|null
    */
    public function getLastSyncAt(): ?DateTime {
        return $this->lastSyncAt;
    }

    /**
     * Gets the model property value. The model property
     * @return string|null
    */
    public function getModel(): ?string {
        return $this->model;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the nfcTagTransactions property value. Only in the response when the request has `include=nfcTagTransactions`.
     * @return array<NfcTagTransaction>|null
    */
    public function getNfcTagTransactions(): ?array {
        return $this->nfcTagTransactions;
    }

    /**
     * Gets the paymentPoint property value. Only in the response when the request has `include=paymentPoint`.
     * @return ControllerWithRelations_paymentPoint|null
    */
    public function getPaymentPoint(): ?ControllerWithRelations_paymentPoint {
        return $this->paymentPoint;
    }

    /**
     * Gets the paymentPointId property value. The paymentPointId property
     * @return string|null
    */
    public function getPaymentPointId(): ?string {
        return $this->paymentPointId;
    }

    /**
     * Gets the publicKeyPem property value. The publicKeyPem property
     * @return string|null
    */
    public function getPublicKeyPem(): ?string {
        return $this->publicKeyPem;
    }

    /**
     * Gets the settings property value. Only in the response when the request has `include=settings`.
     * @return ControllerWithRelations_settings|null
    */
    public function getSettings(): ?ControllerWithRelations_settings {
        return $this->settings;
    }

    /**
     * Gets the shortCode property value. The shortCode property
     * @return string|null
    */
    public function getShortCode(): ?string {
        return $this->shortCode;
    }

    /**
     * Gets the tariffPlan property value. Only in the response when the request has `include=tariffPlan`.
     * @return ControllerWithRelations_tariffPlan|null
    */
    public function getTariffPlan(): ?ControllerWithRelations_tariffPlan {
        return $this->tariffPlan;
    }

    /**
     * Gets the tariffPlanId property value. The tariffPlanId property
     * @return string|null
    */
    public function getTariffPlanId(): ?string {
        return $this->tariffPlanId;
    }

    /**
     * Gets the type property value. The type property
     * @return ControllerWithRelations_type|null
    */
    public function getType(): ?ControllerWithRelations_type {
        return $this->type;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the version property value. The version property
     * @return string|null
    */
    public function getVersion(): ?string {
        return $this->version;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeObjectValue('controllerGroup', $this->getControllerGroup());
        $writer->writeStringValue('controllerGroupId', $this->getControllerGroupId());
        $writer->writeStringValue('controllerSettingsId', $this->getControllerSettingsId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('efuseId', $this->getEfuseId());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastSeenAt', $this->getLastSeenAt());
        $writer->writeDateTimeValue('lastSyncAt', $this->getLastSyncAt());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('nfcTagTransactions', $this->getNfcTagTransactions());
        $writer->writeObjectValue('paymentPoint', $this->getPaymentPoint());
        $writer->writeStringValue('paymentPointId', $this->getPaymentPointId());
        $writer->writeStringValue('publicKeyPem', $this->getPublicKeyPem());
        $writer->writeObjectValue('settings', $this->getSettings());
        $writer->writeStringValue('shortCode', $this->getShortCode());
        $writer->writeObjectValue('tariffPlan', $this->getTariffPlan());
        $writer->writeStringValue('tariffPlanId', $this->getTariffPlanId());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('version', $this->getVersion());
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
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the controllerGroup property value. Only in the response when the request has `include=controllerGroup`.
     * @param ControllerWithRelations_controllerGroup|null $value Value to set for the controllerGroup property.
    */
    public function setControllerGroup(?ControllerWithRelations_controllerGroup $value): void {
        $this->controllerGroup = $value;
    }

    /**
     * Sets the controllerGroupId property value. The controllerGroupId property
     * @param string|null $value Value to set for the controllerGroupId property.
    */
    public function setControllerGroupId(?string $value): void {
        $this->controllerGroupId = $value;
    }

    /**
     * Sets the controllerSettingsId property value. The controllerSettingsId property
     * @param string|null $value Value to set for the controllerSettingsId property.
    */
    public function setControllerSettingsId(?string $value): void {
        $this->controllerSettingsId = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the efuseId property value. The efuseId property
     * @param string|null $value Value to set for the efuseId property.
    */
    public function setEfuseId(?string $value): void {
        $this->efuseId = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastSeenAt property value. The lastSeenAt property
     * @param DateTime|null $value Value to set for the lastSeenAt property.
    */
    public function setLastSeenAt(?DateTime $value): void {
        $this->lastSeenAt = $value;
    }

    /**
     * Sets the lastSyncAt property value. The lastSyncAt property
     * @param DateTime|null $value Value to set for the lastSyncAt property.
    */
    public function setLastSyncAt(?DateTime $value): void {
        $this->lastSyncAt = $value;
    }

    /**
     * Sets the model property value. The model property
     * @param string|null $value Value to set for the model property.
    */
    public function setModel(?string $value): void {
        $this->model = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the nfcTagTransactions property value. Only in the response when the request has `include=nfcTagTransactions`.
     * @param array<NfcTagTransaction>|null $value Value to set for the nfcTagTransactions property.
    */
    public function setNfcTagTransactions(?array $value): void {
        $this->nfcTagTransactions = $value;
    }

    /**
     * Sets the paymentPoint property value. Only in the response when the request has `include=paymentPoint`.
     * @param ControllerWithRelations_paymentPoint|null $value Value to set for the paymentPoint property.
    */
    public function setPaymentPoint(?ControllerWithRelations_paymentPoint $value): void {
        $this->paymentPoint = $value;
    }

    /**
     * Sets the paymentPointId property value. The paymentPointId property
     * @param string|null $value Value to set for the paymentPointId property.
    */
    public function setPaymentPointId(?string $value): void {
        $this->paymentPointId = $value;
    }

    /**
     * Sets the publicKeyPem property value. The publicKeyPem property
     * @param string|null $value Value to set for the publicKeyPem property.
    */
    public function setPublicKeyPem(?string $value): void {
        $this->publicKeyPem = $value;
    }

    /**
     * Sets the settings property value. Only in the response when the request has `include=settings`.
     * @param ControllerWithRelations_settings|null $value Value to set for the settings property.
    */
    public function setSettings(?ControllerWithRelations_settings $value): void {
        $this->settings = $value;
    }

    /**
     * Sets the shortCode property value. The shortCode property
     * @param string|null $value Value to set for the shortCode property.
    */
    public function setShortCode(?string $value): void {
        $this->shortCode = $value;
    }

    /**
     * Sets the tariffPlan property value. Only in the response when the request has `include=tariffPlan`.
     * @param ControllerWithRelations_tariffPlan|null $value Value to set for the tariffPlan property.
    */
    public function setTariffPlan(?ControllerWithRelations_tariffPlan $value): void {
        $this->tariffPlan = $value;
    }

    /**
     * Sets the tariffPlanId property value. The tariffPlanId property
     * @param string|null $value Value to set for the tariffPlanId property.
    */
    public function setTariffPlanId(?string $value): void {
        $this->tariffPlanId = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param ControllerWithRelations_type|null $value Value to set for the type property.
    */
    public function setType(?ControllerWithRelations_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the version property value. The version property
     * @param string|null $value Value to set for the version property.
    */
    public function setVersion(?string $value): void {
        $this->version = $value;
    }

    /**
     * Gets the commandManifest property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCommandManifest(): mixed {
        return $this->additionalData['commandManifest'] ?? null;
    }

    /**
     * Sets the commandManifest property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the commandManifest property.
    */
    public function setCommandManifest(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['commandManifest'] = $value;
    }

    /**
     * Gets the metadata property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getMetadata(): mixed {
        return $this->additionalData['metadata'] ?? null;
    }

    /**
     * Sets the metadata property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the metadata property.
    */
    public function setMetadata(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['metadata'] = $value;
    }

}
