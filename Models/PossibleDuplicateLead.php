<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * An intake match. Earlier lead details are supplied only when visible to the viewer.
*/
class PossibleDuplicateLead implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $leadId Identifier of the lead.
    */
    private ?string $leadId = null;
    
    /**
     * @var DateTime|null $receivedAt When the possible duplicate lead was received.
    */
    private ?DateTime $receivedAt = null;
    
    /**
     * @var string|null $sourceName Source name.
    */
    private ?string $sourceName = null;
    
    /**
     * Instantiates a new PossibleDuplicateLead and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PossibleDuplicateLead
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PossibleDuplicateLead {
        return new PossibleDuplicateLead();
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
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'receivedAt' => fn(ParseNode $n) => $o->setReceivedAt($n->getDateTimeValue()),
            'sourceName' => fn(ParseNode $n) => $o->setSourceName($n->getStringValue()),
        ];
    }

    /**
     * Gets the leadId property value. Identifier of the lead.
     * @return string|null
    */
    public function getLeadId(): ?string {
        return $this->leadId;
    }

    /**
     * Gets the receivedAt property value. When the possible duplicate lead was received.
     * @return DateTime|null
    */
    public function getReceivedAt(): ?DateTime {
        return $this->receivedAt;
    }

    /**
     * Gets the sourceName property value. Source name.
     * @return string|null
    */
    public function getSourceName(): ?string {
        return $this->sourceName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeDateTimeValue('receivedAt', $this->getReceivedAt());
        $writer->writeStringValue('sourceName', $this->getSourceName());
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
     * Sets the leadId property value. Identifier of the lead.
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the receivedAt property value. When the possible duplicate lead was received.
     * @param DateTime|null $value Value to set for the receivedAt property.
    */
    public function setReceivedAt(?DateTime $value): void {
        $this->receivedAt = $value;
    }

    /**
     * Sets the sourceName property value. Source name.
     * @param string|null $value Value to set for the sourceName property.
    */
    public function setSourceName(?string $value): void {
        $this->sourceName = $value;
    }

}
