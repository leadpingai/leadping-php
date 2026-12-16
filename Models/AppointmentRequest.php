<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Creates or reschedules an agent's callback appointment.
*/
class AppointmentRequest implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $assignedToUserId Identifier of the assigned to user.
    */
    private ?string $assignedToUserId = null;
    
    /**
     * @var string|null $creationId Reuse this identifier when retrying the same booking. It applies only to creation.
    */
    private ?string $creationId = null;
    
    /**
     * @var DateTime|null $endAt Timestamp for end on the appointment.
    */
    private ?DateTime $endAt = null;
    
    /**
     * @var int|null $expectedRevision Revision the caller expects when applying this change.
    */
    private ?int $expectedRevision = null;
    
    /**
     * @var string|null $leadId Identifier of the lead.
    */
    private ?string $leadId = null;
    
    /**
     * @var string|null $notes Notes.
    */
    private ?string $notes = null;
    
    /**
     * @var bool|null $overrideGoogleBusy Confirms a manual booking despite an external calendar conflict.
    */
    private ?bool $overrideGoogleBusy = null;
    
    /**
     * @var DateTime|null $startAt Timestamp for start on the appointment.
    */
    private ?DateTime $startAt = null;
    
    /**
     * @var string|null $timeZoneId Time zone identifier used to interpret local times.
    */
    private ?string $timeZoneId = null;
    
    /**
     * @var string|null $title Title for the appointment.
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new AppointmentRequest and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AppointmentRequest
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AppointmentRequest {
        return new AppointmentRequest();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the assignedToUserId property value. Identifier of the assigned to user.
     * @return string|null
    */
    public function getAssignedToUserId(): ?string {
        return $this->assignedToUserId;
    }

    /**
     * Gets the creationId property value. Reuse this identifier when retrying the same booking. It applies only to creation.
     * @return string|null
    */
    public function getCreationId(): ?string {
        return $this->creationId;
    }

    /**
     * Gets the endAt property value. Timestamp for end on the appointment.
     * @return DateTime|null
    */
    public function getEndAt(): ?DateTime {
        return $this->endAt;
    }

    /**
     * Gets the expectedRevision property value. Revision the caller expects when applying this change.
     * @return int|null
    */
    public function getExpectedRevision(): ?int {
        return $this->expectedRevision;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'assignedToUserId' => fn(ParseNode $n) => $o->setAssignedToUserId($n->getStringValue()),
            'creationId' => fn(ParseNode $n) => $o->setCreationId($n->getStringValue()),
            'endAt' => fn(ParseNode $n) => $o->setEndAt($n->getDateTimeValue()),
            'expectedRevision' => fn(ParseNode $n) => $o->setExpectedRevision($n->getIntegerValue()),
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'notes' => fn(ParseNode $n) => $o->setNotes($n->getStringValue()),
            'overrideGoogleBusy' => fn(ParseNode $n) => $o->setOverrideGoogleBusy($n->getBooleanValue()),
            'startAt' => fn(ParseNode $n) => $o->setStartAt($n->getDateTimeValue()),
            'timeZoneId' => fn(ParseNode $n) => $o->setTimeZoneId($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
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
     * Gets the notes property value. Notes.
     * @return string|null
    */
    public function getNotes(): ?string {
        return $this->notes;
    }

    /**
     * Gets the overrideGoogleBusy property value. Confirms a manual booking despite an external calendar conflict.
     * @return bool|null
    */
    public function getOverrideGoogleBusy(): ?bool {
        return $this->overrideGoogleBusy;
    }

    /**
     * Gets the startAt property value. Timestamp for start on the appointment.
     * @return DateTime|null
    */
    public function getStartAt(): ?DateTime {
        return $this->startAt;
    }

    /**
     * Gets the timeZoneId property value. Time zone identifier used to interpret local times.
     * @return string|null
    */
    public function getTimeZoneId(): ?string {
        return $this->timeZoneId;
    }

    /**
     * Gets the title property value. Title for the appointment.
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('assignedToUserId', $this->getAssignedToUserId());
        $writer->writeStringValue('creationId', $this->getCreationId());
        $writer->writeDateTimeValue('endAt', $this->getEndAt());
        $writer->writeIntegerValue('expectedRevision', $this->getExpectedRevision());
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeStringValue('notes', $this->getNotes());
        $writer->writeBooleanValue('overrideGoogleBusy', $this->getOverrideGoogleBusy());
        $writer->writeDateTimeValue('startAt', $this->getStartAt());
        $writer->writeStringValue('timeZoneId', $this->getTimeZoneId());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the assignedToUserId property value. Identifier of the assigned to user.
     * @param string|null $value Value to set for the assignedToUserId property.
    */
    public function setAssignedToUserId(?string $value): void {
        $this->assignedToUserId = $value;
    }

    /**
     * Sets the creationId property value. Reuse this identifier when retrying the same booking. It applies only to creation.
     * @param string|null $value Value to set for the creationId property.
    */
    public function setCreationId(?string $value): void {
        $this->creationId = $value;
    }

    /**
     * Sets the endAt property value. Timestamp for end on the appointment.
     * @param DateTime|null $value Value to set for the endAt property.
    */
    public function setEndAt(?DateTime $value): void {
        $this->endAt = $value;
    }

    /**
     * Sets the expectedRevision property value. Revision the caller expects when applying this change.
     * @param int|null $value Value to set for the expectedRevision property.
    */
    public function setExpectedRevision(?int $value): void {
        $this->expectedRevision = $value;
    }

    /**
     * Sets the leadId property value. Identifier of the lead.
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the notes property value. Notes.
     * @param string|null $value Value to set for the notes property.
    */
    public function setNotes(?string $value): void {
        $this->notes = $value;
    }

    /**
     * Sets the overrideGoogleBusy property value. Confirms a manual booking despite an external calendar conflict.
     * @param bool|null $value Value to set for the overrideGoogleBusy property.
    */
    public function setOverrideGoogleBusy(?bool $value): void {
        $this->overrideGoogleBusy = $value;
    }

    /**
     * Sets the startAt property value. Timestamp for start on the appointment.
     * @param DateTime|null $value Value to set for the startAt property.
    */
    public function setStartAt(?DateTime $value): void {
        $this->startAt = $value;
    }

    /**
     * Sets the timeZoneId property value. Time zone identifier used to interpret local times.
     * @param string|null $value Value to set for the timeZoneId property.
    */
    public function setTimeZoneId(?string $value): void {
        $this->timeZoneId = $value;
    }

    /**
     * Sets the title property value. Title for the appointment.
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
