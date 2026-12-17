<?php

namespace Tillor\Generated\Orgs\Item\StaffGroups\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class StaffGroupsPatchRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var StaffGroupsPatchRequestBody_permissionOverrides|null $permissionOverrides The permissionOverrides property
    */
    private ?StaffGroupsPatchRequestBody_permissionOverrides $permissionOverrides = null;
    
    /**
     * @var array<string>|null $userIds The userIds property
    */
    private ?array $userIds = null;
    
    /**
     * Instantiates a new StaffGroupsPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return StaffGroupsPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): StaffGroupsPatchRequestBody {
        return new StaffGroupsPatchRequestBody();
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
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'permissionOverrides' => fn(ParseNode $n) => $o->setPermissionOverrides($n->getObjectValue([StaffGroupsPatchRequestBody_permissionOverrides::class, 'createFromDiscriminatorValue'])),
            'userIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setUserIds($val);
            },
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the permissionOverrides property value. The permissionOverrides property
     * @return StaffGroupsPatchRequestBody_permissionOverrides|null
    */
    public function getPermissionOverrides(): ?StaffGroupsPatchRequestBody_permissionOverrides {
        return $this->permissionOverrides;
    }

    /**
     * Gets the userIds property value. The userIds property
     * @return array<string>|null
    */
    public function getUserIds(): ?array {
        return $this->userIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('permissionOverrides', $this->getPermissionOverrides());
        $writer->writeCollectionOfPrimitiveValues('userIds', $this->getUserIds());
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
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the permissionOverrides property value. The permissionOverrides property
     * @param StaffGroupsPatchRequestBody_permissionOverrides|null $value Value to set for the permissionOverrides property.
    */
    public function setPermissionOverrides(?StaffGroupsPatchRequestBody_permissionOverrides $value): void {
        $this->permissionOverrides = $value;
    }

    /**
     * Sets the userIds property value. The userIds property
     * @param array<string>|null $value Value to set for the userIds property.
    */
    public function setUserIds(?array $value): void {
        $this->userIds = $value;
    }

}
