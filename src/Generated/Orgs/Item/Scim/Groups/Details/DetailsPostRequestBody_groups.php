<?php

namespace Tillor\Generated\Orgs\Item\Scim\Groups\Details;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class DetailsPostRequestBody_groups implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DetailsPostRequestBody_groups_description|null $description The description property
    */
    private ?DetailsPostRequestBody_groups_description $description = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var array<string>|null $groupTypes The groupTypes property
    */
    private ?array $groupTypes = null;
    
    /**
     * @var bool|null $hasTeam The hasTeam property
    */
    private ?bool $hasTeam = null;
    
    /**
     * @var DetailsPostRequestBody_groups_mail|null $mail The mail property
    */
    private ?DetailsPostRequestBody_groups_mail $mail = null;
    
    /**
     * @var DetailsPostRequestBody_groups_mailEnabled|null $mailEnabled The mailEnabled property
    */
    private ?DetailsPostRequestBody_groups_mailEnabled $mailEnabled = null;
    
    /**
     * @var DetailsPostRequestBody_groups_onPremisesSyncEnabled|null $onPremisesSyncEnabled The onPremisesSyncEnabled property
    */
    private ?DetailsPostRequestBody_groups_onPremisesSyncEnabled $onPremisesSyncEnabled = null;
    
    /**
     * @var DetailsPostRequestBody_groups_securityEnabled|null $securityEnabled The securityEnabled property
    */
    private ?DetailsPostRequestBody_groups_securityEnabled $securityEnabled = null;
    
    /**
     * Instantiates a new DetailsPostRequestBody_groups and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DetailsPostRequestBody_groups
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DetailsPostRequestBody_groups {
        return new DetailsPostRequestBody_groups();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the description property value. The description property
     * @return DetailsPostRequestBody_groups_description|null
    */
    public function getDescription(): ?DetailsPostRequestBody_groups_description {
        return $this->description;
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
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([DetailsPostRequestBody_groups_description::class, 'createFromDiscriminatorValue'])),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'groupTypes' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setGroupTypes($val);
            },
            'hasTeam' => fn(ParseNode $n) => $o->setHasTeam($n->getBooleanValue()),
            'mail' => fn(ParseNode $n) => $o->setMail($n->getObjectValue([DetailsPostRequestBody_groups_mail::class, 'createFromDiscriminatorValue'])),
            'mailEnabled' => fn(ParseNode $n) => $o->setMailEnabled($n->getObjectValue([DetailsPostRequestBody_groups_mailEnabled::class, 'createFromDiscriminatorValue'])),
            'onPremisesSyncEnabled' => fn(ParseNode $n) => $o->setOnPremisesSyncEnabled($n->getObjectValue([DetailsPostRequestBody_groups_onPremisesSyncEnabled::class, 'createFromDiscriminatorValue'])),
            'securityEnabled' => fn(ParseNode $n) => $o->setSecurityEnabled($n->getObjectValue([DetailsPostRequestBody_groups_securityEnabled::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the groupTypes property value. The groupTypes property
     * @return array<string>|null
    */
    public function getGroupTypes(): ?array {
        return $this->groupTypes;
    }

    /**
     * Gets the hasTeam property value. The hasTeam property
     * @return bool|null
    */
    public function getHasTeam(): ?bool {
        return $this->hasTeam;
    }

    /**
     * Gets the mail property value. The mail property
     * @return DetailsPostRequestBody_groups_mail|null
    */
    public function getMail(): ?DetailsPostRequestBody_groups_mail {
        return $this->mail;
    }

    /**
     * Gets the mailEnabled property value. The mailEnabled property
     * @return DetailsPostRequestBody_groups_mailEnabled|null
    */
    public function getMailEnabled(): ?DetailsPostRequestBody_groups_mailEnabled {
        return $this->mailEnabled;
    }

    /**
     * Gets the onPremisesSyncEnabled property value. The onPremisesSyncEnabled property
     * @return DetailsPostRequestBody_groups_onPremisesSyncEnabled|null
    */
    public function getOnPremisesSyncEnabled(): ?DetailsPostRequestBody_groups_onPremisesSyncEnabled {
        return $this->onPremisesSyncEnabled;
    }

    /**
     * Gets the securityEnabled property value. The securityEnabled property
     * @return DetailsPostRequestBody_groups_securityEnabled|null
    */
    public function getSecurityEnabled(): ?DetailsPostRequestBody_groups_securityEnabled {
        return $this->securityEnabled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeCollectionOfPrimitiveValues('groupTypes', $this->getGroupTypes());
        $writer->writeBooleanValue('hasTeam', $this->getHasTeam());
        $writer->writeObjectValue('mail', $this->getMail());
        $writer->writeObjectValue('mailEnabled', $this->getMailEnabled());
        $writer->writeObjectValue('onPremisesSyncEnabled', $this->getOnPremisesSyncEnabled());
        $writer->writeObjectValue('securityEnabled', $this->getSecurityEnabled());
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
     * Sets the description property value. The description property
     * @param DetailsPostRequestBody_groups_description|null $value Value to set for the description property.
    */
    public function setDescription(?DetailsPostRequestBody_groups_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the groupTypes property value. The groupTypes property
     * @param array<string>|null $value Value to set for the groupTypes property.
    */
    public function setGroupTypes(?array $value): void {
        $this->groupTypes = $value;
    }

    /**
     * Sets the hasTeam property value. The hasTeam property
     * @param bool|null $value Value to set for the hasTeam property.
    */
    public function setHasTeam(?bool $value): void {
        $this->hasTeam = $value;
    }

    /**
     * Sets the mail property value. The mail property
     * @param DetailsPostRequestBody_groups_mail|null $value Value to set for the mail property.
    */
    public function setMail(?DetailsPostRequestBody_groups_mail $value): void {
        $this->mail = $value;
    }

    /**
     * Sets the mailEnabled property value. The mailEnabled property
     * @param DetailsPostRequestBody_groups_mailEnabled|null $value Value to set for the mailEnabled property.
    */
    public function setMailEnabled(?DetailsPostRequestBody_groups_mailEnabled $value): void {
        $this->mailEnabled = $value;
    }

    /**
     * Sets the onPremisesSyncEnabled property value. The onPremisesSyncEnabled property
     * @param DetailsPostRequestBody_groups_onPremisesSyncEnabled|null $value Value to set for the onPremisesSyncEnabled property.
    */
    public function setOnPremisesSyncEnabled(?DetailsPostRequestBody_groups_onPremisesSyncEnabled $value): void {
        $this->onPremisesSyncEnabled = $value;
    }

    /**
     * Sets the securityEnabled property value. The securityEnabled property
     * @param DetailsPostRequestBody_groups_securityEnabled|null $value Value to set for the securityEnabled property.
    */
    public function setSecurityEnabled(?DetailsPostRequestBody_groups_securityEnabled $value): void {
        $this->securityEnabled = $value;
    }

}
