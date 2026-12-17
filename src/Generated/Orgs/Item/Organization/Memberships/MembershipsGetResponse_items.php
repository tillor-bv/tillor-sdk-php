<?php

namespace Tillor\Generated\Orgs\Item\Organization\Memberships;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class MembershipsGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var MembershipsGetResponse_items_organization|null $organization Only in the response when the request has `include=organization`.
    */
    private ?MembershipsGetResponse_items_organization $organization = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var array<string>|null $permissions The permissions property
    */
    private ?array $permissions = null;
    
    /**
     * @var MembershipsGetResponse_items_user|null $user Only in the response when the request has `include=user`.
    */
    private ?MembershipsGetResponse_items_user $user = null;
    
    /**
     * @var string|null $userId The userId property
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new MembershipsGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MembershipsGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MembershipsGetResponse_items {
        return new MembershipsGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'organization' => fn(ParseNode $n) => $o->setOrganization($n->getObjectValue([MembershipsGetResponse_items_organization::class, 'createFromDiscriminatorValue'])),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'permissions' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setPermissions($val);
            },
            'user' => fn(ParseNode $n) => $o->setUser($n->getObjectValue([MembershipsGetResponse_items_user::class, 'createFromDiscriminatorValue'])),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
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
     * Gets the organization property value. Only in the response when the request has `include=organization`.
     * @return MembershipsGetResponse_items_organization|null
    */
    public function getOrganization(): ?MembershipsGetResponse_items_organization {
        return $this->organization;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the permissions property value. The permissions property
     * @return array<string>|null
    */
    public function getPermissions(): ?array {
        return $this->permissions;
    }

    /**
     * Gets the user property value. Only in the response when the request has `include=user`.
     * @return MembershipsGetResponse_items_user|null
    */
    public function getUser(): ?MembershipsGetResponse_items_user {
        return $this->user;
    }

    /**
     * Gets the userId property value. The userId property
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('organization', $this->getOrganization());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeCollectionOfPrimitiveValues('permissions', $this->getPermissions());
        $writer->writeObjectValue('user', $this->getUser());
        $writer->writeStringValue('userId', $this->getUserId());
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the organization property value. Only in the response when the request has `include=organization`.
     * @param MembershipsGetResponse_items_organization|null $value Value to set for the organization property.
    */
    public function setOrganization(?MembershipsGetResponse_items_organization $value): void {
        $this->organization = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the permissions property value. The permissions property
     * @param array<string>|null $value Value to set for the permissions property.
    */
    public function setPermissions(?array $value): void {
        $this->permissions = $value;
    }

    /**
     * Sets the user property value. Only in the response when the request has `include=user`.
     * @param MembershipsGetResponse_items_user|null $value Value to set for the user property.
    */
    public function setUser(?MembershipsGetResponse_items_user $value): void {
        $this->user = $value;
    }

    /**
     * Sets the userId property value. The userId property
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

}
