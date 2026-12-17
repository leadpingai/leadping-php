<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * History record schema for Leadping API automation run record data exposed in automation and audit views.
*/
class AutomationRunRecord implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<AutomationActionRunRecord>|null $actions Automation actions configured or returned for this workflow.
    */
    private ?array $actions = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $appointmentId Booking that triggered this run.
    */
    private ?string $appointmentId = null;
    
    /**
     * @var DateTime|null $appointmentStartAt Original start time used to detect a rescheduled booking.
    */
    private ?DateTime $appointmentStartAt = null;
    
    /**
     * @var string|null $automationId Automation ID connected to this workflow, run, or event.
    */
    private ?string $automationId = null;
    
    /**
     * @var AutomationRunRecord_automationLineage|null $automationLineage Persisted origin of an automation run and the events produced by its actions.
    */
    private ?AutomationRunRecord_automationLineage $automationLineage = null;
    
    /**
     * @var bool|null $awaitingSmsReply Indicates awaiting SMS reply for the automation run record.
    */
    private ?bool $awaitingSmsReply = null;
    
    /**
     * @var DateTime|null $completedAt UTC timestamp when processing completed for this automation run record.
    */
    private ?DateTime $completedAt = null;
    
    /**
     * @var AutomationRunRecord_conditionResults|null $conditionResults Results of condition nodes already visited by this run, preserved across waits and retries.
    */
    private ?AutomationRunRecord_conditionResults $conditionResults = null;
    
    /**
     * @var string|null $executionMode Execution mode used for automation preview or live workflow processing.
    */
    private ?string $executionMode = null;
    
    /**
     * @var string|null $failureCode Machine-readable failure code for troubleshooting this automation run record.
    */
    private ?string $failureCode = null;
    
    /**
     * @var string|null $id Unique Leadping identifier for this automation run record.
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastAttemptAt UTC timestamp when Leadping last attempted to process this automation run.
    */
    private ?DateTime $lastAttemptAt = null;
    
    /**
     * @var string|null $leadId Lead ID that triggered this automation run, when the run is lead-based.
    */
    private ?string $leadId = null;
    
    /**
     * @var string|null $organizationId Organization ID that owns this automation run.
    */
    private ?string $organizationId = null;
    
    /**
     * @var int|null $processingAttempts Number of processing attempts made for this workflow or delivery request.
    */
    private ?int $processingAttempts = null;
    
    /**
     * @var string|null $replyConversationId Identifier of the reply conversation.
    */
    private ?string $replyConversationId = null;
    
    /**
     * @var string|null $replyEventId Identifier of the reply event.
    */
    private ?string $replyEventId = null;
    
    /**
     * @var string|null $skippedReason Human-readable reason explaining why Leadping skipped this automation run.
    */
    private ?string $skippedReason = null;
    
    /**
     * @var DateTime|null $startedAt UTC timestamp when processing started for this automation run record.
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var string|null $status Current lifecycle status for this automation run record in the Leadping API.
    */
    private ?string $status = null;
    
    /**
     * @var bool|null $stopOnReply Indicates stop on reply for the automation run record.
    */
    private ?bool $stopOnReply = null;
    
    /**
     * @var string|null $triggerId Identifier of the trigger node selected when this run was queued.
    */
    private ?string $triggerId = null;
    
    /**
     * @var string|null $triggerType Automation trigger type that starts the workflow.
    */
    private ?string $triggerType = null;
    
    /**
     * Instantiates a new AutomationRunRecord and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationRunRecord
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationRunRecord {
        return new AutomationRunRecord();
    }

    /**
     * Gets the actions property value. Automation actions configured or returned for this workflow.
     * @return array<AutomationActionRunRecord>|null
    */
    public function getActions(): ?array {
        return $this->actions;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the appointmentId property value. Booking that triggered this run.
     * @return string|null
    */
    public function getAppointmentId(): ?string {
        return $this->appointmentId;
    }

    /**
     * Gets the appointmentStartAt property value. Original start time used to detect a rescheduled booking.
     * @return DateTime|null
    */
    public function getAppointmentStartAt(): ?DateTime {
        return $this->appointmentStartAt;
    }

    /**
     * Gets the automationId property value. Automation ID connected to this workflow, run, or event.
     * @return string|null
    */
    public function getAutomationId(): ?string {
        return $this->automationId;
    }

    /**
     * Gets the automationLineage property value. Persisted origin of an automation run and the events produced by its actions.
     * @return AutomationRunRecord_automationLineage|null
    */
    public function getAutomationLineage(): ?AutomationRunRecord_automationLineage {
        return $this->automationLineage;
    }

    /**
     * Gets the awaitingSmsReply property value. Indicates awaiting SMS reply for the automation run record.
     * @return bool|null
    */
    public function getAwaitingSmsReply(): ?bool {
        return $this->awaitingSmsReply;
    }

    /**
     * Gets the completedAt property value. UTC timestamp when processing completed for this automation run record.
     * @return DateTime|null
    */
    public function getCompletedAt(): ?DateTime {
        return $this->completedAt;
    }

    /**
     * Gets the conditionResults property value. Results of condition nodes already visited by this run, preserved across waits and retries.
     * @return AutomationRunRecord_conditionResults|null
    */
    public function getConditionResults(): ?AutomationRunRecord_conditionResults {
        return $this->conditionResults;
    }

    /**
     * Gets the executionMode property value. Execution mode used for automation preview or live workflow processing.
     * @return string|null
    */
    public function getExecutionMode(): ?string {
        return $this->executionMode;
    }

    /**
     * Gets the failureCode property value. Machine-readable failure code for troubleshooting this automation run record.
     * @return string|null
    */
    public function getFailureCode(): ?string {
        return $this->failureCode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actions' => fn(ParseNode $n) => $o->setActions($n->getCollectionOfObjectValues([AutomationActionRunRecord::class, 'createFromDiscriminatorValue'])),
            'appointmentId' => fn(ParseNode $n) => $o->setAppointmentId($n->getStringValue()),
            'appointmentStartAt' => fn(ParseNode $n) => $o->setAppointmentStartAt($n->getDateTimeValue()),
            'automationId' => fn(ParseNode $n) => $o->setAutomationId($n->getStringValue()),
            'automationLineage' => fn(ParseNode $n) => $o->setAutomationLineage($n->getObjectValue([AutomationRunRecord_automationLineage::class, 'createFromDiscriminatorValue'])),
            'awaitingSmsReply' => fn(ParseNode $n) => $o->setAwaitingSmsReply($n->getBooleanValue()),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getDateTimeValue()),
            'conditionResults' => fn(ParseNode $n) => $o->setConditionResults($n->getObjectValue([AutomationRunRecord_conditionResults::class, 'createFromDiscriminatorValue'])),
            'executionMode' => fn(ParseNode $n) => $o->setExecutionMode($n->getStringValue()),
            'failureCode' => fn(ParseNode $n) => $o->setFailureCode($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastAttemptAt' => fn(ParseNode $n) => $o->setLastAttemptAt($n->getDateTimeValue()),
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'processingAttempts' => fn(ParseNode $n) => $o->setProcessingAttempts($n->getIntegerValue()),
            'replyConversationId' => fn(ParseNode $n) => $o->setReplyConversationId($n->getStringValue()),
            'replyEventId' => fn(ParseNode $n) => $o->setReplyEventId($n->getStringValue()),
            'skippedReason' => fn(ParseNode $n) => $o->setSkippedReason($n->getStringValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getStringValue()),
            'stopOnReply' => fn(ParseNode $n) => $o->setStopOnReply($n->getBooleanValue()),
            'triggerId' => fn(ParseNode $n) => $o->setTriggerId($n->getStringValue()),
            'triggerType' => fn(ParseNode $n) => $o->setTriggerType($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Unique Leadping identifier for this automation run record.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastAttemptAt property value. UTC timestamp when Leadping last attempted to process this automation run.
     * @return DateTime|null
    */
    public function getLastAttemptAt(): ?DateTime {
        return $this->lastAttemptAt;
    }

    /**
     * Gets the leadId property value. Lead ID that triggered this automation run, when the run is lead-based.
     * @return string|null
    */
    public function getLeadId(): ?string {
        return $this->leadId;
    }

    /**
     * Gets the organizationId property value. Organization ID that owns this automation run.
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the processingAttempts property value. Number of processing attempts made for this workflow or delivery request.
     * @return int|null
    */
    public function getProcessingAttempts(): ?int {
        return $this->processingAttempts;
    }

    /**
     * Gets the replyConversationId property value. Identifier of the reply conversation.
     * @return string|null
    */
    public function getReplyConversationId(): ?string {
        return $this->replyConversationId;
    }

    /**
     * Gets the replyEventId property value. Identifier of the reply event.
     * @return string|null
    */
    public function getReplyEventId(): ?string {
        return $this->replyEventId;
    }

    /**
     * Gets the skippedReason property value. Human-readable reason explaining why Leadping skipped this automation run.
     * @return string|null
    */
    public function getSkippedReason(): ?string {
        return $this->skippedReason;
    }

    /**
     * Gets the startedAt property value. UTC timestamp when processing started for this automation run record.
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
    }

    /**
     * Gets the status property value. Current lifecycle status for this automation run record in the Leadping API.
     * @return string|null
    */
    public function getStatus(): ?string {
        return $this->status;
    }

    /**
     * Gets the stopOnReply property value. Indicates stop on reply for the automation run record.
     * @return bool|null
    */
    public function getStopOnReply(): ?bool {
        return $this->stopOnReply;
    }

    /**
     * Gets the triggerId property value. Identifier of the trigger node selected when this run was queued.
     * @return string|null
    */
    public function getTriggerId(): ?string {
        return $this->triggerId;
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
        $writer->writeCollectionOfObjectValues('actions', $this->getActions());
        $writer->writeStringValue('appointmentId', $this->getAppointmentId());
        $writer->writeDateTimeValue('appointmentStartAt', $this->getAppointmentStartAt());
        $writer->writeStringValue('automationId', $this->getAutomationId());
        $writer->writeObjectValue('automationLineage', $this->getAutomationLineage());
        $writer->writeBooleanValue('awaitingSmsReply', $this->getAwaitingSmsReply());
        $writer->writeDateTimeValue('completedAt', $this->getCompletedAt());
        $writer->writeObjectValue('conditionResults', $this->getConditionResults());
        $writer->writeStringValue('executionMode', $this->getExecutionMode());
        $writer->writeStringValue('failureCode', $this->getFailureCode());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastAttemptAt', $this->getLastAttemptAt());
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeIntegerValue('processingAttempts', $this->getProcessingAttempts());
        $writer->writeStringValue('replyConversationId', $this->getReplyConversationId());
        $writer->writeStringValue('replyEventId', $this->getReplyEventId());
        $writer->writeStringValue('skippedReason', $this->getSkippedReason());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
        $writer->writeStringValue('status', $this->getStatus());
        $writer->writeBooleanValue('stopOnReply', $this->getStopOnReply());
        $writer->writeStringValue('triggerId', $this->getTriggerId());
        $writer->writeStringValue('triggerType', $this->getTriggerType());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actions property value. Automation actions configured or returned for this workflow.
     * @param array<AutomationActionRunRecord>|null $value Value to set for the actions property.
    */
    public function setActions(?array $value): void {
        $this->actions = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the appointmentId property value. Booking that triggered this run.
     * @param string|null $value Value to set for the appointmentId property.
    */
    public function setAppointmentId(?string $value): void {
        $this->appointmentId = $value;
    }

    /**
     * Sets the appointmentStartAt property value. Original start time used to detect a rescheduled booking.
     * @param DateTime|null $value Value to set for the appointmentStartAt property.
    */
    public function setAppointmentStartAt(?DateTime $value): void {
        $this->appointmentStartAt = $value;
    }

    /**
     * Sets the automationId property value. Automation ID connected to this workflow, run, or event.
     * @param string|null $value Value to set for the automationId property.
    */
    public function setAutomationId(?string $value): void {
        $this->automationId = $value;
    }

    /**
     * Sets the automationLineage property value. Persisted origin of an automation run and the events produced by its actions.
     * @param AutomationRunRecord_automationLineage|null $value Value to set for the automationLineage property.
    */
    public function setAutomationLineage(?AutomationRunRecord_automationLineage $value): void {
        $this->automationLineage = $value;
    }

    /**
     * Sets the awaitingSmsReply property value. Indicates awaiting SMS reply for the automation run record.
     * @param bool|null $value Value to set for the awaitingSmsReply property.
    */
    public function setAwaitingSmsReply(?bool $value): void {
        $this->awaitingSmsReply = $value;
    }

    /**
     * Sets the completedAt property value. UTC timestamp when processing completed for this automation run record.
     * @param DateTime|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?DateTime $value): void {
        $this->completedAt = $value;
    }

    /**
     * Sets the conditionResults property value. Results of condition nodes already visited by this run, preserved across waits and retries.
     * @param AutomationRunRecord_conditionResults|null $value Value to set for the conditionResults property.
    */
    public function setConditionResults(?AutomationRunRecord_conditionResults $value): void {
        $this->conditionResults = $value;
    }

    /**
     * Sets the executionMode property value. Execution mode used for automation preview or live workflow processing.
     * @param string|null $value Value to set for the executionMode property.
    */
    public function setExecutionMode(?string $value): void {
        $this->executionMode = $value;
    }

    /**
     * Sets the failureCode property value. Machine-readable failure code for troubleshooting this automation run record.
     * @param string|null $value Value to set for the failureCode property.
    */
    public function setFailureCode(?string $value): void {
        $this->failureCode = $value;
    }

    /**
     * Sets the id property value. Unique Leadping identifier for this automation run record.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastAttemptAt property value. UTC timestamp when Leadping last attempted to process this automation run.
     * @param DateTime|null $value Value to set for the lastAttemptAt property.
    */
    public function setLastAttemptAt(?DateTime $value): void {
        $this->lastAttemptAt = $value;
    }

    /**
     * Sets the leadId property value. Lead ID that triggered this automation run, when the run is lead-based.
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID that owns this automation run.
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the processingAttempts property value. Number of processing attempts made for this workflow or delivery request.
     * @param int|null $value Value to set for the processingAttempts property.
    */
    public function setProcessingAttempts(?int $value): void {
        $this->processingAttempts = $value;
    }

    /**
     * Sets the replyConversationId property value. Identifier of the reply conversation.
     * @param string|null $value Value to set for the replyConversationId property.
    */
    public function setReplyConversationId(?string $value): void {
        $this->replyConversationId = $value;
    }

    /**
     * Sets the replyEventId property value. Identifier of the reply event.
     * @param string|null $value Value to set for the replyEventId property.
    */
    public function setReplyEventId(?string $value): void {
        $this->replyEventId = $value;
    }

    /**
     * Sets the skippedReason property value. Human-readable reason explaining why Leadping skipped this automation run.
     * @param string|null $value Value to set for the skippedReason property.
    */
    public function setSkippedReason(?string $value): void {
        $this->skippedReason = $value;
    }

    /**
     * Sets the startedAt property value. UTC timestamp when processing started for this automation run record.
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the status property value. Current lifecycle status for this automation run record in the Leadping API.
     * @param string|null $value Value to set for the status property.
    */
    public function setStatus(?string $value): void {
        $this->status = $value;
    }

    /**
     * Sets the stopOnReply property value. Indicates stop on reply for the automation run record.
     * @param bool|null $value Value to set for the stopOnReply property.
    */
    public function setStopOnReply(?bool $value): void {
        $this->stopOnReply = $value;
    }

    /**
     * Sets the triggerId property value. Identifier of the trigger node selected when this run was queued.
     * @param string|null $value Value to set for the triggerId property.
    */
    public function setTriggerId(?string $value): void {
        $this->triggerId = $value;
    }

    /**
     * Sets the triggerType property value. Automation trigger type that starts the workflow.
     * @param string|null $value Value to set for the triggerType property.
    */
    public function setTriggerType(?string $value): void {
        $this->triggerType = $value;
    }

}
