<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Summarizes call event data in paginated and searchable results.
*/
class CallEventTableRow implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $actorDisplayName The recorded display name of the actor who performed this action.
    */
    private ?string $actorDisplayName = null;
    
    /**
     * @var string|null $actorUserId The user who performed this action.
    */
    private ?string $actorUserId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $answeredAt UTC timestamp when the call was answered.
    */
    private ?DateTime $answeredAt = null;
    
    /**
     * @var float|null $billableAmount Monetary amount billed for this Leadping communication or transaction.
    */
    private ?float $billableAmount = null;
    
    /**
     * @var int|null $billableSeconds Billable call duration in seconds.
    */
    private ?int $billableSeconds = null;
    
    /**
     * @var string|null $billingStatus Billing state for this communication, charge, or transaction.
    */
    private ?string $billingStatus = null;
    
    /**
     * @var string|null $callAnalysis The callAnalysis property
    */
    private ?string $callAnalysis = null;
    
    /**
     * @var string|null $callerId Caller ID phone number presented during the outbound call.
    */
    private ?string $callerId = null;
    
    /**
     * @var string|null $callRecordingFileId The callRecordingFileId property
    */
    private ?string $callRecordingFileId = null;
    
    /**
     * @var bool|null $callTranscriptionEnabled The callTranscriptionEnabled property
    */
    private ?bool $callTranscriptionEnabled = null;
    
    /**
     * @var array<CommunicationConsoleEntry>|null $consoleEntries Ordered diagnostic entries recorded while Leadping processed this call.
    */
    private ?array $consoleEntries = null;
    
    /**
     * @var string|null $conversationId Conversation ID that links this call event table row to the Leadping inbox thread.
    */
    private ?string $conversationId = null;
    
    /**
     * @var DateTime|null $createdAt UTC timestamp when this call event table row was created.
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description Stored description of the call event.
    */
    private ?string $description = null;
    
    /**
     * @var string|null $direction Communication direction for this call event table row, such as inbound or outbound.
    */
    private ?string $direction = null;
    
    /**
     * @var int|null $duration Call duration or processing duration represented by this call event table row.
    */
    private ?int $duration = null;
    
    /**
     * @var DateTime|null $endedAt UTC timestamp when the call ended.
    */
    private ?DateTime $endedAt = null;
    
    /**
     * @var string|null $fromPhoneNumber Sender phone number used for this communication.
    */
    private ?string $fromPhoneNumber = null;
    
    /**
     * @var string|null $fromPhoneNumberId Sender phone number ID used for this outbound SMS or call.
    */
    private ?string $fromPhoneNumberId = null;
    
    /**
     * @var string|null $id Unique Leadping identifier for this call event table row.
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isDemo Whether this record belongs to demo data.
    */
    private ?bool $isDemo = null;
    
    /**
     * @var string|null $leadAvatarUrl Lead avatar URL.
    */
    private ?string $leadAvatarUrl = null;
    
    /**
     * @var string|null $leadId Lead ID associated with this call event.
    */
    private ?string $leadId = null;
    
    /**
     * @var string|null $leadName Display name for the lead associated with this call event.
    */
    private ?string $leadName = null;
    
    /**
     * @var string|null $organization Organization summary connected to this call event table row.
    */
    private ?string $organization = null;
    
    /**
     * @var string|null $organizationId Organization ID associated with this call event.
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $organizationName Display name for the organization associated with this call event.
    */
    private ?string $organizationName = null;
    
    /**
     * @var CallEventTableRow_outboundSource|null $outboundSource Defines the source that requested outbound delivery.
    */
    private ?CallEventTableRow_outboundSource $outboundSource = null;
    
    /**
     * @var CallEventTableRow_status|null $status Describes the durable business outcome of a Leadping phone call after provider status normalization.
    */
    private ?CallEventTableRow_status $status = null;
    
    /**
     * @var string|null $statusReason Human-readable reason explaining the current status of this call event table row.
    */
    private ?string $statusReason = null;
    
    /**
     * @var string|null $toPhoneNumber Recipient phone number used for this communication.
    */
    private ?string $toPhoneNumber = null;
    
    /**
     * @var string|null $transcript The transcript property
    */
    private ?string $transcript = null;
    
    /**
     * @var array<CallTranscriptTurn>|null $transcriptTurns The transcriptTurns property
    */
    private ?array $transcriptTurns = null;
    
    /**
     * @var bool|null $transcriptUnavailable The transcriptUnavailable property
    */
    private ?bool $transcriptUnavailable = null;
    
    /**
     * @var string|null $user User summary connected to this call event table row.
    */
    private ?string $user = null;
    
    /**
     * @var string|null $userEmail Email address for the person or agent who initiated this call event.
    */
    private ?string $userEmail = null;
    
    /**
     * @var string|null $userId User ID associated with the person or agent who initiated this call event.
    */
    private ?string $userId = null;
    
    /**
     * @var string|null $userName Display name for the person or agent who initiated this call event.
    */
    private ?string $userName = null;
    
    /**
     * @var string|null $voicemailUrl URL for voicemail audio, when the call resulted in a voicemail.
    */
    private ?string $voicemailUrl = null;
    
    /**
     * Instantiates a new CallEventTableRow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CallEventTableRow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CallEventTableRow {
        return new CallEventTableRow();
    }

    /**
     * Gets the actorDisplayName property value. The recorded display name of the actor who performed this action.
     * @return string|null
    */
    public function getActorDisplayName(): ?string {
        return $this->actorDisplayName;
    }

    /**
     * Gets the actorUserId property value. The user who performed this action.
     * @return string|null
    */
    public function getActorUserId(): ?string {
        return $this->actorUserId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the answeredAt property value. UTC timestamp when the call was answered.
     * @return DateTime|null
    */
    public function getAnsweredAt(): ?DateTime {
        return $this->answeredAt;
    }

    /**
     * Gets the billableAmount property value. Monetary amount billed for this Leadping communication or transaction.
     * @return float|null
    */
    public function getBillableAmount(): ?float {
        return $this->billableAmount;
    }

    /**
     * Gets the billableSeconds property value. Billable call duration in seconds.
     * @return int|null
    */
    public function getBillableSeconds(): ?int {
        return $this->billableSeconds;
    }

    /**
     * Gets the billingStatus property value. Billing state for this communication, charge, or transaction.
     * @return string|null
    */
    public function getBillingStatus(): ?string {
        return $this->billingStatus;
    }

    /**
     * Gets the callAnalysis property value. The callAnalysis property
     * @return string|null
    */
    public function getCallAnalysis(): ?string {
        return $this->callAnalysis;
    }

    /**
     * Gets the callerId property value. Caller ID phone number presented during the outbound call.
     * @return string|null
    */
    public function getCallerId(): ?string {
        return $this->callerId;
    }

    /**
     * Gets the callRecordingFileId property value. The callRecordingFileId property
     * @return string|null
    */
    public function getCallRecordingFileId(): ?string {
        return $this->callRecordingFileId;
    }

    /**
     * Gets the callTranscriptionEnabled property value. The callTranscriptionEnabled property
     * @return bool|null
    */
    public function getCallTranscriptionEnabled(): ?bool {
        return $this->callTranscriptionEnabled;
    }

    /**
     * Gets the consoleEntries property value. Ordered diagnostic entries recorded while Leadping processed this call.
     * @return array<CommunicationConsoleEntry>|null
    */
    public function getConsoleEntries(): ?array {
        return $this->consoleEntries;
    }

    /**
     * Gets the conversationId property value. Conversation ID that links this call event table row to the Leadping inbox thread.
     * @return string|null
    */
    public function getConversationId(): ?string {
        return $this->conversationId;
    }

    /**
     * Gets the createdAt property value. UTC timestamp when this call event table row was created.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the description property value. Stored description of the call event.
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the direction property value. Communication direction for this call event table row, such as inbound or outbound.
     * @return string|null
    */
    public function getDirection(): ?string {
        return $this->direction;
    }

    /**
     * Gets the duration property value. Call duration or processing duration represented by this call event table row.
     * @return int|null
    */
    public function getDuration(): ?int {
        return $this->duration;
    }

    /**
     * Gets the endedAt property value. UTC timestamp when the call ended.
     * @return DateTime|null
    */
    public function getEndedAt(): ?DateTime {
        return $this->endedAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actorDisplayName' => fn(ParseNode $n) => $o->setActorDisplayName($n->getStringValue()),
            'actorUserId' => fn(ParseNode $n) => $o->setActorUserId($n->getStringValue()),
            'answeredAt' => fn(ParseNode $n) => $o->setAnsweredAt($n->getDateTimeValue()),
            'billableAmount' => fn(ParseNode $n) => $o->setBillableAmount($n->getFloatValue()),
            'billableSeconds' => fn(ParseNode $n) => $o->setBillableSeconds($n->getIntegerValue()),
            'billingStatus' => fn(ParseNode $n) => $o->setBillingStatus($n->getStringValue()),
            'callAnalysis' => fn(ParseNode $n) => $o->setCallAnalysis($n->getStringValue()),
            'callerId' => fn(ParseNode $n) => $o->setCallerId($n->getStringValue()),
            'callRecordingFileId' => fn(ParseNode $n) => $o->setCallRecordingFileId($n->getStringValue()),
            'callTranscriptionEnabled' => fn(ParseNode $n) => $o->setCallTranscriptionEnabled($n->getBooleanValue()),
            'consoleEntries' => fn(ParseNode $n) => $o->setConsoleEntries($n->getCollectionOfObjectValues([CommunicationConsoleEntry::class, 'createFromDiscriminatorValue'])),
            'conversationId' => fn(ParseNode $n) => $o->setConversationId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getStringValue()),
            'duration' => fn(ParseNode $n) => $o->setDuration($n->getIntegerValue()),
            'endedAt' => fn(ParseNode $n) => $o->setEndedAt($n->getDateTimeValue()),
            'fromPhoneNumber' => fn(ParseNode $n) => $o->setFromPhoneNumber($n->getStringValue()),
            'fromPhoneNumberId' => fn(ParseNode $n) => $o->setFromPhoneNumberId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isDemo' => fn(ParseNode $n) => $o->setIsDemo($n->getBooleanValue()),
            'leadAvatarUrl' => fn(ParseNode $n) => $o->setLeadAvatarUrl($n->getStringValue()),
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'leadName' => fn(ParseNode $n) => $o->setLeadName($n->getStringValue()),
            'organization' => fn(ParseNode $n) => $o->setOrganization($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'organizationName' => fn(ParseNode $n) => $o->setOrganizationName($n->getStringValue()),
            'outboundSource' => fn(ParseNode $n) => $o->setOutboundSource($n->getEnumValue(CallEventTableRow_outboundSource::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CallEventTableRow_status::class)),
            'statusReason' => fn(ParseNode $n) => $o->setStatusReason($n->getStringValue()),
            'toPhoneNumber' => fn(ParseNode $n) => $o->setToPhoneNumber($n->getStringValue()),
            'transcript' => fn(ParseNode $n) => $o->setTranscript($n->getStringValue()),
            'transcriptTurns' => fn(ParseNode $n) => $o->setTranscriptTurns($n->getCollectionOfObjectValues([CallTranscriptTurn::class, 'createFromDiscriminatorValue'])),
            'transcriptUnavailable' => fn(ParseNode $n) => $o->setTranscriptUnavailable($n->getBooleanValue()),
            'user' => fn(ParseNode $n) => $o->setUser($n->getStringValue()),
            'userEmail' => fn(ParseNode $n) => $o->setUserEmail($n->getStringValue()),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
            'userName' => fn(ParseNode $n) => $o->setUserName($n->getStringValue()),
            'voicemailUrl' => fn(ParseNode $n) => $o->setVoicemailUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the fromPhoneNumber property value. Sender phone number used for this communication.
     * @return string|null
    */
    public function getFromPhoneNumber(): ?string {
        return $this->fromPhoneNumber;
    }

    /**
     * Gets the fromPhoneNumberId property value. Sender phone number ID used for this outbound SMS or call.
     * @return string|null
    */
    public function getFromPhoneNumberId(): ?string {
        return $this->fromPhoneNumberId;
    }

    /**
     * Gets the id property value. Unique Leadping identifier for this call event table row.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isDemo property value. Whether this record belongs to demo data.
     * @return bool|null
    */
    public function getIsDemo(): ?bool {
        return $this->isDemo;
    }

    /**
     * Gets the leadAvatarUrl property value. Lead avatar URL.
     * @return string|null
    */
    public function getLeadAvatarUrl(): ?string {
        return $this->leadAvatarUrl;
    }

    /**
     * Gets the leadId property value. Lead ID associated with this call event.
     * @return string|null
    */
    public function getLeadId(): ?string {
        return $this->leadId;
    }

    /**
     * Gets the leadName property value. Display name for the lead associated with this call event.
     * @return string|null
    */
    public function getLeadName(): ?string {
        return $this->leadName;
    }

    /**
     * Gets the organization property value. Organization summary connected to this call event table row.
     * @return string|null
    */
    public function getOrganization(): ?string {
        return $this->organization;
    }

    /**
     * Gets the organizationId property value. Organization ID associated with this call event.
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the organizationName property value. Display name for the organization associated with this call event.
     * @return string|null
    */
    public function getOrganizationName(): ?string {
        return $this->organizationName;
    }

    /**
     * Gets the outboundSource property value. Defines the source that requested outbound delivery.
     * @return CallEventTableRow_outboundSource|null
    */
    public function getOutboundSource(): ?CallEventTableRow_outboundSource {
        return $this->outboundSource;
    }

    /**
     * Gets the status property value. Describes the durable business outcome of a Leadping phone call after provider status normalization.
     * @return CallEventTableRow_status|null
    */
    public function getStatus(): ?CallEventTableRow_status {
        return $this->status;
    }

    /**
     * Gets the statusReason property value. Human-readable reason explaining the current status of this call event table row.
     * @return string|null
    */
    public function getStatusReason(): ?string {
        return $this->statusReason;
    }

    /**
     * Gets the toPhoneNumber property value. Recipient phone number used for this communication.
     * @return string|null
    */
    public function getToPhoneNumber(): ?string {
        return $this->toPhoneNumber;
    }

    /**
     * Gets the transcript property value. The transcript property
     * @return string|null
    */
    public function getTranscript(): ?string {
        return $this->transcript;
    }

    /**
     * Gets the transcriptTurns property value. The transcriptTurns property
     * @return array<CallTranscriptTurn>|null
    */
    public function getTranscriptTurns(): ?array {
        return $this->transcriptTurns;
    }

    /**
     * Gets the transcriptUnavailable property value. The transcriptUnavailable property
     * @return bool|null
    */
    public function getTranscriptUnavailable(): ?bool {
        return $this->transcriptUnavailable;
    }

    /**
     * Gets the user property value. User summary connected to this call event table row.
     * @return string|null
    */
    public function getUser(): ?string {
        return $this->user;
    }

    /**
     * Gets the userEmail property value. Email address for the person or agent who initiated this call event.
     * @return string|null
    */
    public function getUserEmail(): ?string {
        return $this->userEmail;
    }

    /**
     * Gets the userId property value. User ID associated with the person or agent who initiated this call event.
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Gets the userName property value. Display name for the person or agent who initiated this call event.
     * @return string|null
    */
    public function getUserName(): ?string {
        return $this->userName;
    }

    /**
     * Gets the voicemailUrl property value. URL for voicemail audio, when the call resulted in a voicemail.
     * @return string|null
    */
    public function getVoicemailUrl(): ?string {
        return $this->voicemailUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('actorDisplayName', $this->getActorDisplayName());
        $writer->writeStringValue('actorUserId', $this->getActorUserId());
        $writer->writeDateTimeValue('answeredAt', $this->getAnsweredAt());
        $writer->writeFloatValue('billableAmount', $this->getBillableAmount());
        $writer->writeIntegerValue('billableSeconds', $this->getBillableSeconds());
        $writer->writeStringValue('billingStatus', $this->getBillingStatus());
        $writer->writeStringValue('callAnalysis', $this->getCallAnalysis());
        $writer->writeStringValue('callerId', $this->getCallerId());
        $writer->writeStringValue('callRecordingFileId', $this->getCallRecordingFileId());
        $writer->writeBooleanValue('callTranscriptionEnabled', $this->getCallTranscriptionEnabled());
        $writer->writeCollectionOfObjectValues('consoleEntries', $this->getConsoleEntries());
        $writer->writeStringValue('conversationId', $this->getConversationId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('direction', $this->getDirection());
        $writer->writeIntegerValue('duration', $this->getDuration());
        $writer->writeDateTimeValue('endedAt', $this->getEndedAt());
        $writer->writeStringValue('fromPhoneNumber', $this->getFromPhoneNumber());
        $writer->writeStringValue('fromPhoneNumberId', $this->getFromPhoneNumberId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isDemo', $this->getIsDemo());
        $writer->writeStringValue('leadAvatarUrl', $this->getLeadAvatarUrl());
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeStringValue('leadName', $this->getLeadName());
        $writer->writeStringValue('organization', $this->getOrganization());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('organizationName', $this->getOrganizationName());
        $writer->writeEnumValue('outboundSource', $this->getOutboundSource());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('statusReason', $this->getStatusReason());
        $writer->writeStringValue('toPhoneNumber', $this->getToPhoneNumber());
        $writer->writeStringValue('transcript', $this->getTranscript());
        $writer->writeCollectionOfObjectValues('transcriptTurns', $this->getTranscriptTurns());
        $writer->writeBooleanValue('transcriptUnavailable', $this->getTranscriptUnavailable());
        $writer->writeStringValue('user', $this->getUser());
        $writer->writeStringValue('userEmail', $this->getUserEmail());
        $writer->writeStringValue('userId', $this->getUserId());
        $writer->writeStringValue('userName', $this->getUserName());
        $writer->writeStringValue('voicemailUrl', $this->getVoicemailUrl());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actorDisplayName property value. The recorded display name of the actor who performed this action.
     * @param string|null $value Value to set for the actorDisplayName property.
    */
    public function setActorDisplayName(?string $value): void {
        $this->actorDisplayName = $value;
    }

    /**
     * Sets the actorUserId property value. The user who performed this action.
     * @param string|null $value Value to set for the actorUserId property.
    */
    public function setActorUserId(?string $value): void {
        $this->actorUserId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the answeredAt property value. UTC timestamp when the call was answered.
     * @param DateTime|null $value Value to set for the answeredAt property.
    */
    public function setAnsweredAt(?DateTime $value): void {
        $this->answeredAt = $value;
    }

    /**
     * Sets the billableAmount property value. Monetary amount billed for this Leadping communication or transaction.
     * @param float|null $value Value to set for the billableAmount property.
    */
    public function setBillableAmount(?float $value): void {
        $this->billableAmount = $value;
    }

    /**
     * Sets the billableSeconds property value. Billable call duration in seconds.
     * @param int|null $value Value to set for the billableSeconds property.
    */
    public function setBillableSeconds(?int $value): void {
        $this->billableSeconds = $value;
    }

    /**
     * Sets the billingStatus property value. Billing state for this communication, charge, or transaction.
     * @param string|null $value Value to set for the billingStatus property.
    */
    public function setBillingStatus(?string $value): void {
        $this->billingStatus = $value;
    }

    /**
     * Sets the callAnalysis property value. The callAnalysis property
     * @param string|null $value Value to set for the callAnalysis property.
    */
    public function setCallAnalysis(?string $value): void {
        $this->callAnalysis = $value;
    }

    /**
     * Sets the callerId property value. Caller ID phone number presented during the outbound call.
     * @param string|null $value Value to set for the callerId property.
    */
    public function setCallerId(?string $value): void {
        $this->callerId = $value;
    }

    /**
     * Sets the callRecordingFileId property value. The callRecordingFileId property
     * @param string|null $value Value to set for the callRecordingFileId property.
    */
    public function setCallRecordingFileId(?string $value): void {
        $this->callRecordingFileId = $value;
    }

    /**
     * Sets the callTranscriptionEnabled property value. The callTranscriptionEnabled property
     * @param bool|null $value Value to set for the callTranscriptionEnabled property.
    */
    public function setCallTranscriptionEnabled(?bool $value): void {
        $this->callTranscriptionEnabled = $value;
    }

    /**
     * Sets the consoleEntries property value. Ordered diagnostic entries recorded while Leadping processed this call.
     * @param array<CommunicationConsoleEntry>|null $value Value to set for the consoleEntries property.
    */
    public function setConsoleEntries(?array $value): void {
        $this->consoleEntries = $value;
    }

    /**
     * Sets the conversationId property value. Conversation ID that links this call event table row to the Leadping inbox thread.
     * @param string|null $value Value to set for the conversationId property.
    */
    public function setConversationId(?string $value): void {
        $this->conversationId = $value;
    }

    /**
     * Sets the createdAt property value. UTC timestamp when this call event table row was created.
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. Stored description of the call event.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the direction property value. Communication direction for this call event table row, such as inbound or outbound.
     * @param string|null $value Value to set for the direction property.
    */
    public function setDirection(?string $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the duration property value. Call duration or processing duration represented by this call event table row.
     * @param int|null $value Value to set for the duration property.
    */
    public function setDuration(?int $value): void {
        $this->duration = $value;
    }

    /**
     * Sets the endedAt property value. UTC timestamp when the call ended.
     * @param DateTime|null $value Value to set for the endedAt property.
    */
    public function setEndedAt(?DateTime $value): void {
        $this->endedAt = $value;
    }

    /**
     * Sets the fromPhoneNumber property value. Sender phone number used for this communication.
     * @param string|null $value Value to set for the fromPhoneNumber property.
    */
    public function setFromPhoneNumber(?string $value): void {
        $this->fromPhoneNumber = $value;
    }

    /**
     * Sets the fromPhoneNumberId property value. Sender phone number ID used for this outbound SMS or call.
     * @param string|null $value Value to set for the fromPhoneNumberId property.
    */
    public function setFromPhoneNumberId(?string $value): void {
        $this->fromPhoneNumberId = $value;
    }

    /**
     * Sets the id property value. Unique Leadping identifier for this call event table row.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isDemo property value. Whether this record belongs to demo data.
     * @param bool|null $value Value to set for the isDemo property.
    */
    public function setIsDemo(?bool $value): void {
        $this->isDemo = $value;
    }

    /**
     * Sets the leadAvatarUrl property value. Lead avatar URL.
     * @param string|null $value Value to set for the leadAvatarUrl property.
    */
    public function setLeadAvatarUrl(?string $value): void {
        $this->leadAvatarUrl = $value;
    }

    /**
     * Sets the leadId property value. Lead ID associated with this call event.
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the leadName property value. Display name for the lead associated with this call event.
     * @param string|null $value Value to set for the leadName property.
    */
    public function setLeadName(?string $value): void {
        $this->leadName = $value;
    }

    /**
     * Sets the organization property value. Organization summary connected to this call event table row.
     * @param string|null $value Value to set for the organization property.
    */
    public function setOrganization(?string $value): void {
        $this->organization = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID associated with this call event.
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the organizationName property value. Display name for the organization associated with this call event.
     * @param string|null $value Value to set for the organizationName property.
    */
    public function setOrganizationName(?string $value): void {
        $this->organizationName = $value;
    }

    /**
     * Sets the outboundSource property value. Defines the source that requested outbound delivery.
     * @param CallEventTableRow_outboundSource|null $value Value to set for the outboundSource property.
    */
    public function setOutboundSource(?CallEventTableRow_outboundSource $value): void {
        $this->outboundSource = $value;
    }

    /**
     * Sets the status property value. Describes the durable business outcome of a Leadping phone call after provider status normalization.
     * @param CallEventTableRow_status|null $value Value to set for the status property.
    */
    public function setStatus(?CallEventTableRow_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the statusReason property value. Human-readable reason explaining the current status of this call event table row.
     * @param string|null $value Value to set for the statusReason property.
    */
    public function setStatusReason(?string $value): void {
        $this->statusReason = $value;
    }

    /**
     * Sets the toPhoneNumber property value. Recipient phone number used for this communication.
     * @param string|null $value Value to set for the toPhoneNumber property.
    */
    public function setToPhoneNumber(?string $value): void {
        $this->toPhoneNumber = $value;
    }

    /**
     * Sets the transcript property value. The transcript property
     * @param string|null $value Value to set for the transcript property.
    */
    public function setTranscript(?string $value): void {
        $this->transcript = $value;
    }

    /**
     * Sets the transcriptTurns property value. The transcriptTurns property
     * @param array<CallTranscriptTurn>|null $value Value to set for the transcriptTurns property.
    */
    public function setTranscriptTurns(?array $value): void {
        $this->transcriptTurns = $value;
    }

    /**
     * Sets the transcriptUnavailable property value. The transcriptUnavailable property
     * @param bool|null $value Value to set for the transcriptUnavailable property.
    */
    public function setTranscriptUnavailable(?bool $value): void {
        $this->transcriptUnavailable = $value;
    }

    /**
     * Sets the user property value. User summary connected to this call event table row.
     * @param string|null $value Value to set for the user property.
    */
    public function setUser(?string $value): void {
        $this->user = $value;
    }

    /**
     * Sets the userEmail property value. Email address for the person or agent who initiated this call event.
     * @param string|null $value Value to set for the userEmail property.
    */
    public function setUserEmail(?string $value): void {
        $this->userEmail = $value;
    }

    /**
     * Sets the userId property value. User ID associated with the person or agent who initiated this call event.
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

    /**
     * Sets the userName property value. Display name for the person or agent who initiated this call event.
     * @param string|null $value Value to set for the userName property.
    */
    public function setUserName(?string $value): void {
        $this->userName = $value;
    }

    /**
     * Sets the voicemailUrl property value. URL for voicemail audio, when the call resulted in a voicemail.
     * @param string|null $value Value to set for the voicemailUrl property.
    */
    public function setVoicemailUrl(?string $value): void {
        $this->voicemailUrl = $value;
    }

}
