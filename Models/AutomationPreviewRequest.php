<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Defines the fields clients can send when working with automation preview.
*/
class AutomationPreviewRequest implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AutomationRequestSnapshot|null $automation Public Leadping API schema for automation request snapshot data.
    */
    private ?AutomationRequestSnapshot $automation = null;
    
    /**
     * @var string|null $decisionActionId The decisionActionId property
    */
    private ?string $decisionActionId = null;
    
    /**
     * @var string|null $exampleReply The exampleReply property
    */
    private ?string $exampleReply = null;
    
    /**
     * @var string|null $previousMessage The previousMessage property
    */
    private ?string $previousMessage = null;
    
    /**
     * @var string|null $triggerType Automation trigger type that starts the workflow.
    */
    private ?string $triggerType = null;
    
    /**
     * Instantiates a new AutomationPreviewRequest and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationPreviewRequest
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationPreviewRequest {
        return new AutomationPreviewRequest();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the automation property value. Public Leadping API schema for automation request snapshot data.
     * @return AutomationRequestSnapshot|null
    */
    public function getAutomation(): ?AutomationRequestSnapshot {
        return $this->automation;
    }

    /**
     * Gets the decisionActionId property value. The decisionActionId property
     * @return string|null
    */
    public function getDecisionActionId(): ?string {
        return $this->decisionActionId;
    }

    /**
     * Gets the exampleReply property value. The exampleReply property
     * @return string|null
    */
    public function getExampleReply(): ?string {
        return $this->exampleReply;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'automation' => fn(ParseNode $n) => $o->setAutomation($n->getObjectValue([AutomationRequestSnapshot::class, 'createFromDiscriminatorValue'])),
            'decisionActionId' => fn(ParseNode $n) => $o->setDecisionActionId($n->getStringValue()),
            'exampleReply' => fn(ParseNode $n) => $o->setExampleReply($n->getStringValue()),
            'previousMessage' => fn(ParseNode $n) => $o->setPreviousMessage($n->getStringValue()),
            'triggerType' => fn(ParseNode $n) => $o->setTriggerType($n->getStringValue()),
        ];
    }

    /**
     * Gets the previousMessage property value. The previousMessage property
     * @return string|null
    */
    public function getPreviousMessage(): ?string {
        return $this->previousMessage;
    }

    /**
     * Gets the triggerType property value. Automation trigger type that starts the workflow.
     * @return string|null
    */
    public function getTriggerType(): ?string {
        return $this->triggerType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('automation', $this->getAutomation());
        $writer->writeStringValue('decisionActionId', $this->getDecisionActionId());
        $writer->writeStringValue('exampleReply', $this->getExampleReply());
        $writer->writeStringValue('previousMessage', $this->getPreviousMessage());
        $writer->writeStringValue('triggerType', $this->getTriggerType());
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
     * Sets the automation property value. Public Leadping API schema for automation request snapshot data.
     * @param AutomationRequestSnapshot|null $value Value to set for the automation property.
    */
    public function setAutomation(?AutomationRequestSnapshot $value): void {
        $this->automation = $value;
    }

    /**
     * Sets the decisionActionId property value. The decisionActionId property
     * @param string|null $value Value to set for the decisionActionId property.
    */
    public function setDecisionActionId(?string $value): void {
        $this->decisionActionId = $value;
    }

    /**
     * Sets the exampleReply property value. The exampleReply property
     * @param string|null $value Value to set for the exampleReply property.
    */
    public function setExampleReply(?string $value): void {
        $this->exampleReply = $value;
    }

    /**
     * Sets the previousMessage property value. The previousMessage property
     * @param string|null $value Value to set for the previousMessage property.
    */
    public function setPreviousMessage(?string $value): void {
        $this->previousMessage = $value;
    }

    /**
     * Sets the triggerType property value. Automation trigger type that starts the workflow.
     * @param string|null $value Value to set for the triggerType property.
    */
    public function setTriggerType(?string $value): void {
        $this->triggerType = $value;
    }

}
