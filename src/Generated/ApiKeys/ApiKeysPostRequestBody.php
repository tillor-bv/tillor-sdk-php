<?php

namespace Tillor\Generated\ApiKeys;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ApiKeysPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var ApiKeysPostRequestBody_organizationIds|null $organizationIds The organizationIds property
    */
    private ?ApiKeysPostRequestBody_organizationIds $organizationIds = null;
    
    /**
     * @var ApiKeysPostRequestBody_scopes|null $scopes The scopes property
    */
    private ?ApiKeysPostRequestBody_scopes $scopes = null;
    
    /**
     * Instantiates a new ApiKeysPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiKeysPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiKeysPostRequestBody {
        return new ApiKeysPostRequestBody();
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
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'organizationIds' => fn(ParseNode $n) => $o->setOrganizationIds($n->getObjectValue([ApiKeysPostRequestBody_organizationIds::class, 'createFromDiscriminatorValue'])),
            'scopes' => fn(ParseNode $n) => $o->setScopes($n->getObjectValue([ApiKeysPostRequestBody_scopes::class, 'createFromDiscriminatorValue'])),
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
     * Gets the organizationIds property value. The organizationIds property
     * @return ApiKeysPostRequestBody_organizationIds|null
    */
    public function getOrganizationIds(): ?ApiKeysPostRequestBody_organizationIds {
        return $this->organizationIds;
    }

    /**
     * Gets the scopes property value. The scopes property
     * @return ApiKeysPostRequestBody_scopes|null
    */
    public function getScopes(): ?ApiKeysPostRequestBody_scopes {
        return $this->scopes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('organizationIds', $this->getOrganizationIds());
        $writer->writeObjectValue('scopes', $this->getScopes());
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
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the organizationIds property value. The organizationIds property
     * @param ApiKeysPostRequestBody_organizationIds|null $value Value to set for the organizationIds property.
    */
    public function setOrganizationIds(?ApiKeysPostRequestBody_organizationIds $value): void {
        $this->organizationIds = $value;
    }

    /**
     * Sets the scopes property value. The scopes property
     * @param ApiKeysPostRequestBody_scopes|null $value Value to set for the scopes property.
    */
    public function setScopes(?ApiKeysPostRequestBody_scopes $value): void {
        $this->scopes = $value;
    }

}
