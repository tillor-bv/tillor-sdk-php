<?php

namespace Tillor\Generated\Orgs\Item\Scim;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ScimGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $configured The configured property
    */
    private ?bool $configured = null;
    
    /**
     * @var array<ScimGetResponse_groups>|null $groups The groups property
    */
    private ?array $groups = null;
    
    /**
     * @var DateTime|null $lastSyncAt The lastSyncAt property
    */
    private ?DateTime $lastSyncAt = null;
    
    /**
     * @var string|null $tenantUrl The tenantUrl property
    */
    private ?string $tenantUrl = null;
    
    /**
     * Instantiates a new ScimGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ScimGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ScimGetResponse {
        return new ScimGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the configured property value. The configured property
     * @return bool|null
    */
    public function getConfigured(): ?bool {
        return $this->configured;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'configured' => fn(ParseNode $n) => $o->setConfigured($n->getBooleanValue()),
            'groups' => fn(ParseNode $n) => $o->setGroups($n->getCollectionOfObjectValues([ScimGetResponse_groups::class, 'createFromDiscriminatorValue'])),
            'lastSyncAt' => fn(ParseNode $n) => $o->setLastSyncAt($n->getDateTimeValue()),
            'tenantUrl' => fn(ParseNode $n) => $o->setTenantUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the groups property value. The groups property
     * @return array<ScimGetResponse_groups>|null
    */
    public function getGroups(): ?array {
        return $this->groups;
    }

    /**
     * Gets the lastSyncAt property value. The lastSyncAt property
     * @return DateTime|null
    */
    public function getLastSyncAt(): ?DateTime {
        return $this->lastSyncAt;
    }

    /**
     * Gets the tenantUrl property value. The tenantUrl property
     * @return string|null
    */
    public function getTenantUrl(): ?string {
        return $this->tenantUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('configured', $this->getConfigured());
        $writer->writeCollectionOfObjectValues('groups', $this->getGroups());
        $writer->writeDateTimeValue('lastSyncAt', $this->getLastSyncAt());
        $writer->writeStringValue('tenantUrl', $this->getTenantUrl());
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
     * Sets the configured property value. The configured property
     * @param bool|null $value Value to set for the configured property.
    */
    public function setConfigured(?bool $value): void {
        $this->configured = $value;
    }

    /**
     * Sets the groups property value. The groups property
     * @param array<ScimGetResponse_groups>|null $value Value to set for the groups property.
    */
    public function setGroups(?array $value): void {
        $this->groups = $value;
    }

    /**
     * Sets the lastSyncAt property value. The lastSyncAt property
     * @param DateTime|null $value Value to set for the lastSyncAt property.
    */
    public function setLastSyncAt(?DateTime $value): void {
        $this->lastSyncAt = $value;
    }

    /**
     * Sets the tenantUrl property value. The tenantUrl property
     * @param string|null $value Value to set for the tenantUrl property.
    */
    public function setTenantUrl(?string $value): void {
        $this->tenantUrl = $value;
    }

}
