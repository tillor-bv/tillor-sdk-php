<?php

namespace Tillor\Generated\OauthClients;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OauthClientsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $clientName The clientName property
    */
    private ?string $clientName = null;
    
    /**
     * @var bool|null $escapedPublic The public property
    */
    private ?bool $escapedPublic = null;
    
    /**
     * @var array<string>|null $redirectUris The redirectUris property
    */
    private ?array $redirectUris = null;
    
    /**
     * @var OauthClientsPostRequestBody_restriction|null $restriction The restriction property
    */
    private ?OauthClientsPostRequestBody_restriction $restriction = null;
    
    /**
     * Instantiates a new OauthClientsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setEscapedPublic(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OauthClientsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OauthClientsPostRequestBody {
        return new OauthClientsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the clientName property value. The clientName property
     * @return string|null
    */
    public function getClientName(): ?string {
        return $this->clientName;
    }

    /**
     * Gets the public property value. The public property
     * @return bool|null
    */
    public function getEscapedPublic(): ?bool {
        return $this->escapedPublic;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'public' => fn(ParseNode $n) => $o->setEscapedPublic($n->getBooleanValue()),
            'clientName' => fn(ParseNode $n) => $o->setClientName($n->getStringValue()),
            'redirectUris' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setRedirectUris($val);
            },
            'restriction' => fn(ParseNode $n) => $o->setRestriction($n->getObjectValue([OauthClientsPostRequestBody_restriction::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the redirectUris property value. The redirectUris property
     * @return array<string>|null
    */
    public function getRedirectUris(): ?array {
        return $this->redirectUris;
    }

    /**
     * Gets the restriction property value. The restriction property
     * @return OauthClientsPostRequestBody_restriction|null
    */
    public function getRestriction(): ?OauthClientsPostRequestBody_restriction {
        return $this->restriction;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('clientName', $this->getClientName());
        $writer->writeBooleanValue('public', $this->getEscapedPublic());
        $writer->writeCollectionOfPrimitiveValues('redirectUris', $this->getRedirectUris());
        $writer->writeObjectValue('restriction', $this->getRestriction());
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
     * Sets the clientName property value. The clientName property
     * @param string|null $value Value to set for the clientName property.
    */
    public function setClientName(?string $value): void {
        $this->clientName = $value;
    }

    /**
     * Sets the public property value. The public property
     * @param bool|null $value Value to set for the public property.
    */
    public function setEscapedPublic(?bool $value): void {
        $this->escapedPublic = $value;
    }

    /**
     * Sets the redirectUris property value. The redirectUris property
     * @param array<string>|null $value Value to set for the redirectUris property.
    */
    public function setRedirectUris(?array $value): void {
        $this->redirectUris = $value;
    }

    /**
     * Sets the restriction property value. The restriction property
     * @param OauthClientsPostRequestBody_restriction|null $value Value to set for the restriction property.
    */
    public function setRestriction(?OauthClientsPostRequestBody_restriction $value): void {
        $this->restriction = $value;
    }

}
