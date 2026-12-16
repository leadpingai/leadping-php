<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Provides the provider authorization URL and state needed to continue a secure OAuth connection flow from Leadping.
*/
class OAuthAuthorizationResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $authorizationUrl OAuth authorization URL that the user should open to connect the integration.
    */
    private ?string $authorizationUrl = null;
    
    /**
     * Instantiates a new OAuthAuthorizationResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OAuthAuthorizationResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OAuthAuthorizationResponse {
        return new OAuthAuthorizationResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the authorizationUrl property value. OAuth authorization URL that the user should open to connect the integration.
     * @return string|null
    */
    public function getAuthorizationUrl(): ?string {
        return $this->authorizationUrl;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'authorizationUrl' => fn(ParseNode $n) => $o->setAuthorizationUrl($n->getStringValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('authorizationUrl', $this->getAuthorizationUrl());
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
     * Sets the authorizationUrl property value. OAuth authorization URL that the user should open to connect the integration.
     * @param string|null $value Value to set for the authorizationUrl property.
    */
    public function setAuthorizationUrl(?string $value): void {
        $this->authorizationUrl = $value;
    }

}
