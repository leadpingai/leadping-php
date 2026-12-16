<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Controls display preferences for an individual platform admin.
*/
class AdminDemoPreferences implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $showDemoData Whether demo records are included in the administrator's views.
    */
    private ?bool $showDemoData = null;
    
    /**
     * @var bool|null $showDemoMarkers Whether demo records display a demo indicator.
    */
    private ?bool $showDemoMarkers = null;
    
    /**
     * @var bool|null $showOrganizationAdminControls Whether platform admin controls appear when viewing an organization.
    */
    private ?bool $showOrganizationAdminControls = null;
    
    /**
     * @var bool|null $showOverviewFinancials Whether financial metrics appear on the platform overview.
    */
    private ?bool $showOverviewFinancials = null;
    
    /**
     * Instantiates a new AdminDemoPreferences and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdminDemoPreferences
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdminDemoPreferences {
        return new AdminDemoPreferences();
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
            'showDemoData' => fn(ParseNode $n) => $o->setShowDemoData($n->getBooleanValue()),
            'showDemoMarkers' => fn(ParseNode $n) => $o->setShowDemoMarkers($n->getBooleanValue()),
            'showOrganizationAdminControls' => fn(ParseNode $n) => $o->setShowOrganizationAdminControls($n->getBooleanValue()),
            'showOverviewFinancials' => fn(ParseNode $n) => $o->setShowOverviewFinancials($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the showDemoData property value. Whether demo records are included in the administrator's views.
     * @return bool|null
    */
    public function getShowDemoData(): ?bool {
        return $this->showDemoData;
    }

    /**
     * Gets the showDemoMarkers property value. Whether demo records display a demo indicator.
     * @return bool|null
    */
    public function getShowDemoMarkers(): ?bool {
        return $this->showDemoMarkers;
    }

    /**
     * Gets the showOrganizationAdminControls property value. Whether platform admin controls appear when viewing an organization.
     * @return bool|null
    */
    public function getShowOrganizationAdminControls(): ?bool {
        return $this->showOrganizationAdminControls;
    }

    /**
     * Gets the showOverviewFinancials property value. Whether financial metrics appear on the platform overview.
     * @return bool|null
    */
    public function getShowOverviewFinancials(): ?bool {
        return $this->showOverviewFinancials;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('showDemoData', $this->getShowDemoData());
        $writer->writeBooleanValue('showDemoMarkers', $this->getShowDemoMarkers());
        $writer->writeBooleanValue('showOrganizationAdminControls', $this->getShowOrganizationAdminControls());
        $writer->writeBooleanValue('showOverviewFinancials', $this->getShowOverviewFinancials());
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
     * Sets the showDemoData property value. Whether demo records are included in the administrator's views.
     * @param bool|null $value Value to set for the showDemoData property.
    */
    public function setShowDemoData(?bool $value): void {
        $this->showDemoData = $value;
    }

    /**
     * Sets the showDemoMarkers property value. Whether demo records display a demo indicator.
     * @param bool|null $value Value to set for the showDemoMarkers property.
    */
    public function setShowDemoMarkers(?bool $value): void {
        $this->showDemoMarkers = $value;
    }

    /**
     * Sets the showOrganizationAdminControls property value. Whether platform admin controls appear when viewing an organization.
     * @param bool|null $value Value to set for the showOrganizationAdminControls property.
    */
    public function setShowOrganizationAdminControls(?bool $value): void {
        $this->showOrganizationAdminControls = $value;
    }

    /**
     * Sets the showOverviewFinancials property value. Whether financial metrics appear on the platform overview.
     * @param bool|null $value Value to set for the showOverviewFinancials property.
    */
    public function setShowOverviewFinancials(?bool $value): void {
        $this->showOverviewFinancials = $value;
    }

}
