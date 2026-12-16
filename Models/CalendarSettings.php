<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Google Calendar connection status, appointment destination and calendars checked for scheduling conflicts.
*/
class CalendarSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<CalendarChoice>|null $calendars The calendars property
    */
    private ?array $calendars = null;
    
    /**
     * @var array<string>|null $check The check property
    */
    private ?array $check = null;
    
    /**
     * @var bool|null $configured The configured property
    */
    private ?bool $configured = null;
    
    /**
     * @var bool|null $connected The connected property
    */
    private ?bool $connected = null;
    
    /**
     * @var string|null $destination The destination property
    */
    private ?string $destination = null;
    
    /**
     * @var bool|null $needsAttention The needsAttention property
    */
    private ?bool $needsAttention = null;
    
    /**
     * Instantiates a new CalendarSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CalendarSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CalendarSettings {
        return new CalendarSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the calendars property value. The calendars property
     * @return array<CalendarChoice>|null
    */
    public function getCalendars(): ?array {
        return $this->calendars;
    }

    /**
     * Gets the check property value. The check property
     * @return array<string>|null
    */
    public function getCheck(): ?array {
        return $this->check;
    }

    /**
     * Gets the configured property value. The configured property
     * @return bool|null
    */
    public function getConfigured(): ?bool {
        return $this->configured;
    }

    /**
     * Gets the connected property value. The connected property
     * @return bool|null
    */
    public function getConnected(): ?bool {
        return $this->connected;
    }

    /**
     * Gets the destination property value. The destination property
     * @return string|null
    */
    public function getDestination(): ?string {
        return $this->destination;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'calendars' => fn(ParseNode $n) => $o->setCalendars($n->getCollectionOfObjectValues([CalendarChoice::class, 'createFromDiscriminatorValue'])),
            'check' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCheck($val);
            },
            'configured' => fn(ParseNode $n) => $o->setConfigured($n->getBooleanValue()),
            'connected' => fn(ParseNode $n) => $o->setConnected($n->getBooleanValue()),
            'destination' => fn(ParseNode $n) => $o->setDestination($n->getStringValue()),
            'needsAttention' => fn(ParseNode $n) => $o->setNeedsAttention($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the needsAttention property value. The needsAttention property
     * @return bool|null
    */
    public function getNeedsAttention(): ?bool {
        return $this->needsAttention;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('calendars', $this->getCalendars());
        $writer->writeCollectionOfPrimitiveValues('check', $this->getCheck());
        $writer->writeBooleanValue('configured', $this->getConfigured());
        $writer->writeBooleanValue('connected', $this->getConnected());
        $writer->writeStringValue('destination', $this->getDestination());
        $writer->writeBooleanValue('needsAttention', $this->getNeedsAttention());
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
     * Sets the calendars property value. The calendars property
     * @param array<CalendarChoice>|null $value Value to set for the calendars property.
    */
    public function setCalendars(?array $value): void {
        $this->calendars = $value;
    }

    /**
     * Sets the check property value. The check property
     * @param array<string>|null $value Value to set for the check property.
    */
    public function setCheck(?array $value): void {
        $this->check = $value;
    }

    /**
     * Sets the configured property value. The configured property
     * @param bool|null $value Value to set for the configured property.
    */
    public function setConfigured(?bool $value): void {
        $this->configured = $value;
    }

    /**
     * Sets the connected property value. The connected property
     * @param bool|null $value Value to set for the connected property.
    */
    public function setConnected(?bool $value): void {
        $this->connected = $value;
    }

    /**
     * Sets the destination property value. The destination property
     * @param string|null $value Value to set for the destination property.
    */
    public function setDestination(?string $value): void {
        $this->destination = $value;
    }

    /**
     * Sets the needsAttention property value. The needsAttention property
     * @param bool|null $value Value to set for the needsAttention property.
    */
    public function setNeedsAttention(?bool $value): void {
        $this->needsAttention = $value;
    }

}
