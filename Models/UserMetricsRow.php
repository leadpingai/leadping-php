<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Outcomes for leads currently assigned to an organization user.
*/
class UserMetricsRow implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $name Name for the lead metrics row.
    */
    private ?string $name = null;
    
    /**
     * @var CustomerLeadOutcomes|null $outcomes Current outcomes for non-deleted, non-demo leads created in the selected period.
    */
    private ?CustomerLeadOutcomes $outcomes = null;
    
    /**
     * @var CommunicationPerformance|null $performance Period totals and daily or weekly communication trends.
    */
    private ?CommunicationPerformance $performance = null;
    
    /**
     * @var CustomerLeadOutcomes|null $previousOutcomes Current outcomes for non-deleted, non-demo leads created in the selected period.
    */
    private ?CustomerLeadOutcomes $previousOutcomes = null;
    
    /**
     * @var string|null $userId Identifier of the user.
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new UserMetricsRow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserMetricsRow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserMetricsRow {
        return new UserMetricsRow();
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
            'outcomes' => fn(ParseNode $n) => $o->setOutcomes($n->getObjectValue([CustomerLeadOutcomes::class, 'createFromDiscriminatorValue'])),
            'performance' => fn(ParseNode $n) => $o->setPerformance($n->getObjectValue([CommunicationPerformance::class, 'createFromDiscriminatorValue'])),
            'previousOutcomes' => fn(ParseNode $n) => $o->setPreviousOutcomes($n->getObjectValue([CustomerLeadOutcomes::class, 'createFromDiscriminatorValue'])),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
        ];
    }

    /**
     * Gets the name property value. Name for the lead metrics row.
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the outcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @return CustomerLeadOutcomes|null
    */
    public function getOutcomes(): ?CustomerLeadOutcomes {
        return $this->outcomes;
    }

    /**
     * Gets the performance property value. Period totals and daily or weekly communication trends.
     * @return CommunicationPerformance|null
    */
    public function getPerformance(): ?CommunicationPerformance {
        return $this->performance;
    }

    /**
     * Gets the previousOutcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @return CustomerLeadOutcomes|null
    */
    public function getPreviousOutcomes(): ?CustomerLeadOutcomes {
        return $this->previousOutcomes;
    }

    /**
     * Gets the userId property value. Identifier of the user.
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
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('outcomes', $this->getOutcomes());
        $writer->writeObjectValue('performance', $this->getPerformance());
        $writer->writeObjectValue('previousOutcomes', $this->getPreviousOutcomes());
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
     * Sets the name property value. Name for the lead metrics row.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the outcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @param CustomerLeadOutcomes|null $value Value to set for the outcomes property.
    */
    public function setOutcomes(?CustomerLeadOutcomes $value): void {
        $this->outcomes = $value;
    }

    /**
     * Sets the performance property value. Period totals and daily or weekly communication trends.
     * @param CommunicationPerformance|null $value Value to set for the performance property.
    */
    public function setPerformance(?CommunicationPerformance $value): void {
        $this->performance = $value;
    }

    /**
     * Sets the previousOutcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @param CustomerLeadOutcomes|null $value Value to set for the previousOutcomes property.
    */
    public function setPreviousOutcomes(?CustomerLeadOutcomes $value): void {
        $this->previousOutcomes = $value;
    }

    /**
     * Sets the userId property value. Identifier of the user.
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

}
