<?php

namespace Tillor\Generated\Orgs\Item\Connector\Credentials;

/**
 * Returns MQTT broker connection info for the adopted Tillor connector (X-Tillor-Connector-Session). The broker JWT lasts at most one hour; revalidate before it expires.
*/
class CredentialsRequestBuilderGetQueryParameters 
{
    /**
     * @var float|null $expiresInSeconds 
    */
    public ?float $expiresInSeconds = null;
    
    /**
     * Instantiates a new CredentialsRequestBuilderGetQueryParameters and sets the default values.
     * @param float|null $expiresInSeconds 
    */
    public function __construct(?float $expiresInSeconds = null) {
        $this->expiresInSeconds = $expiresInSeconds;
    }

}
