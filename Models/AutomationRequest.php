<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Defines the fields clients can send when working with automation configuration.
*/
class AutomationRequest implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<AutomationAction>|null $actions Automation actions configured or returned for this workflow.
    */
    private ?array $actions = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AutomationConditionGroup>|null $conditionGroups Grouped automation conditions used to decide whether this workflow should run.
    */
    private ?array $conditionGroups = null;
    
    /**
     * @var array<AutomationConnection>|null $connections Directed connections between nodes in this automation graph.
    */
    private ?array $connections = null;
    
    /**
     * @var string|null $description Human-readable description that explains this automation configuration request to API users.
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $enabled Set to true to enable a valid workflow or false to save it disabled. When omitted on update, an active workflow stays enabled only if the edited definition is runnable.
    */
    private ?bool $enabled = null;
    
    /**
     * @var string|null $id Stable unique identifier of an existing resource to update; omit it when the API assigns an identifier during creation.
    */
    private ?string $id = null;
    
    /**
     * @var string|null $name Human-readable display name for the resource, subject to the API's maximum name length.
    */
    private ?string $name = null;
    
    /**
     * @var string|null $scope Scope that limits where this automation configuration request applies in Leadping.
    */
    private ?string $scope = null;
    
    /**
     * @var bool|null $stopOnReply Ends an enrolled lead’s run when an inbound SMS or MMS arrives.
    */
    private ?bool $stopOnReply = null;
    
    /**
     * @var string|null $timeZoneId Time zone used by workflow time and day conditions in preview and runtime. New workflows default to the organization's time zone.
    */
    private ?string $timeZoneId = null;
    
    /**
     * @var array<AutomationTrigger>|null $triggers Automation triggers that can start this workflow.
    */
    private ?array $triggers = null;
    
    /**
     * @var int|null $version Version number for this automation configuration request schema or saved configuration.
    */
    private ?int $version = null;
    
    /**
     * @var string|null $visibility Visibility level that controls who can see this automation configuration request.
    */
    private ?string $visibility = null;
    
    /**
     * Instantiates a new AutomationRequest and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationRequest
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationRequest {
        return new AutomationRequest();
    }

    /**
     * Gets the actions property value. Automation actions configured or returned for this workflow.
     * @return array<AutomationAction>|null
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
     * Gets the conditionGroups property value. Grouped automation conditions used to decide whether this workflow should run.
     * @return array<AutomationConditionGroup>|null
    */
    public function getConditionGroups(): ?array {
        return $this->conditionGroups;
    }

    /**
     * Gets the connections property value. Directed connections between nodes in this automation graph.
     * @return array<AutomationConnection>|null
    */
    public function getConnections(): ?array {
        return $this->connections;
    }

    /**
     * Gets the description property value. Human-readable description that explains this automation configuration request to API users.
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the enabled property value. Set to true to enable a valid workflow or false to save it disabled. When omitted on update, an active workflow stays enabled only if the edited definition is runnable.
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actions' => fn(ParseNode $n) => $o->setActions($n->getCollectionOfObjectValues([AutomationAction::class, 'createFromDiscriminatorValue'])),
            'conditionGroups' => fn(ParseNode $n) => $o->setConditionGroups($n->getCollectionOfObjectValues([AutomationConditionGroup::class, 'createFromDiscriminatorValue'])),
            'connections' => fn(ParseNode $n) => $o->setConnections($n->getCollectionOfObjectValues([AutomationConnection::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'scope' => fn(ParseNode $n) => $o->setScope($n->getStringValue()),
            'stopOnReply' => fn(ParseNode $n) => $o->setStopOnReply($n->getBooleanValue()),
            'timeZoneId' => fn(ParseNode $n) => $o->setTimeZoneId($n->getStringValue()),
            'triggers' => fn(ParseNode $n) => $o->setTriggers($n->getCollectionOfObjectValues([AutomationTrigger::class, 'createFromDiscriminatorValue'])),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getIntegerValue()),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Stable unique identifier of an existing resource to update; omit it when the API assigns an identifier during creation.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the name property value. Human-readable display name for the resource, subject to the API's maximum name length.
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the scope property value. Scope that limits where this automation configuration request applies in Leadping.
     * @return string|null
    */
    public function getScope(): ?string {
        return $this->scope;
    }

    /**
     * Gets the stopOnReply property value. Ends an enrolled lead’s run when an inbound SMS or MMS arrives.
     * @return bool|null
    */
    public function getStopOnReply(): ?bool {
        return $this->stopOnReply;
    }

    /**
     * Gets the timeZoneId property value. Time zone used by workflow time and day conditions in preview and runtime. New workflows default to the organization's time zone.
     * @return string|null
    */
    public function getTimeZoneId(): ?string {
        return $this->timeZoneId;
    }

    /**
     * Gets the triggers property value. Automation triggers that can start this workflow.
     * @return array<AutomationTrigger>|null
    */
    public function getTriggers(): ?array {
        return $this->triggers;
    }

    /**
     * Gets the version property value. Version number for this automation configuration request schema or saved configuration.
     * @return int|null
    */
    public function getVersion(): ?int {
        return $this->version;
    }

    /**
     * Gets the visibility property value. Visibility level that controls who can see this automation configuration request.
     * @return string|null
    */
    public function getVisibility(): ?string {
        return $this->visibility;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('actions', $this->getActions());
        $writer->writeCollectionOfObjectValues('conditionGroups', $this->getConditionGroups());
        $writer->writeCollectionOfObjectValues('connections', $this->getConnections());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('scope', $this->getScope());
        $writer->writeBooleanValue('stopOnReply', $this->getStopOnReply());
        $writer->writeStringValue('timeZoneId', $this->getTimeZoneId());
        $writer->writeCollectionOfObjectValues('triggers', $this->getTriggers());
        $writer->writeIntegerValue('version', $this->getVersion());
        $writer->writeStringValue('visibility', $this->getVisibility());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actions property value. Automation actions configured or returned for this workflow.
     * @param array<AutomationAction>|null $value Value to set for the actions property.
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
     * Sets the conditionGroups property value. Grouped automation conditions used to decide whether this workflow should run.
     * @param array<AutomationConditionGroup>|null $value Value to set for the conditionGroups property.
    */
    public function setConditionGroups(?array $value): void {
        $this->conditionGroups = $value;
    }

    /**
     * Sets the connections property value. Directed connections between nodes in this automation graph.
     * @param array<AutomationConnection>|null $value Value to set for the connections property.
    */
    public function setConnections(?array $value): void {
        $this->connections = $value;
    }

    /**
     * Sets the description property value. Human-readable description that explains this automation configuration request to API users.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the enabled property value. Set to true to enable a valid workflow or false to save it disabled. When omitted on update, an active workflow stays enabled only if the edited definition is runnable.
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the id property value. Stable unique identifier of an existing resource to update; omit it when the API assigns an identifier during creation.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the name property value. Human-readable display name for the resource, subject to the API's maximum name length.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the scope property value. Scope that limits where this automation configuration request applies in Leadping.
     * @param string|null $value Value to set for the scope property.
    */
    public function setScope(?string $value): void {
        $this->scope = $value;
    }

    /**
     * Sets the stopOnReply property value. Ends an enrolled lead’s run when an inbound SMS or MMS arrives.
     * @param bool|null $value Value to set for the stopOnReply property.
    */
    public function setStopOnReply(?bool $value): void {
        $this->stopOnReply = $value;
    }

    /**
     * Sets the timeZoneId property value. Time zone used by workflow time and day conditions in preview and runtime. New workflows default to the organization's time zone.
     * @param string|null $value Value to set for the timeZoneId property.
    */
    public function setTimeZoneId(?string $value): void {
        $this->timeZoneId = $value;
    }

    /**
     * Sets the triggers property value. Automation triggers that can start this workflow.
     * @param array<AutomationTrigger>|null $value Value to set for the triggers property.
    */
    public function setTriggers(?array $value): void {
        $this->triggers = $value;
    }

    /**
     * Sets the version property value. Version number for this automation configuration request schema or saved configuration.
     * @param int|null $value Value to set for the version property.
    */
    public function setVersion(?int $value): void {
        $this->version = $value;
    }

    /**
     * Sets the visibility property value. Visibility level that controls who can see this automation configuration request.
     * @param string|null $value Value to set for the visibility property.
    */
    public function setVisibility(?string $value): void {
        $this->visibility = $value;
    }

}
