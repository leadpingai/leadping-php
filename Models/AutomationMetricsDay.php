<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Execution counts and measured duration for one local calendar day.
*/
class AutomationMetricsDay implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var Date|null $date The date property
    */
    private ?Date $date = null;
    
    /**
     * @var int|null $measuredRuns The measuredRuns property
    */
    private ?int $measuredRuns = null;
    
    /**
     * @var int|null $runs The runs property
    */
    private ?int $runs = null;
    
    /**
     * @var float|null $totalSeconds The totalSeconds property
    */
    private ?float $totalSeconds = null;
    
    /**
     * Instantiates a new AutomationMetricsDay and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationMetricsDay
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationMetricsDay {
        return new AutomationMetricsDay();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the date property value. The date property
     * @return Date|null
    */
    public function getDate(): ?Date {
        return $this->date;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'date' => fn(ParseNode $n) => $o->setDate($n->getDateValue()),
            'measuredRuns' => fn(ParseNode $n) => $o->setMeasuredRuns($n->getIntegerValue()),
            'runs' => fn(ParseNode $n) => $o->setRuns($n->getIntegerValue()),
            'totalSeconds' => fn(ParseNode $n) => $o->setTotalSeconds($n->getFloatValue()),
        ];
    }

    /**
     * Gets the measuredRuns property value. The measuredRuns property
     * @return int|null
    */
    public function getMeasuredRuns(): ?int {
        return $this->measuredRuns;
    }

    /**
     * Gets the runs property value. The runs property
     * @return int|null
    */
    public function getRuns(): ?int {
        return $this->runs;
    }

    /**
     * Gets the totalSeconds property value. The totalSeconds property
     * @return float|null
    */
    public function getTotalSeconds(): ?float {
        return $this->totalSeconds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateValue('date', $this->getDate());
        $writer->writeIntegerValue('measuredRuns', $this->getMeasuredRuns());
        $writer->writeIntegerValue('runs', $this->getRuns());
        $writer->writeFloatValue('totalSeconds', $this->getTotalSeconds());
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
     * Sets the date property value. The date property
     * @param Date|null $value Value to set for the date property.
    */
    public function setDate(?Date $value): void {
        $this->date = $value;
    }

    /**
     * Sets the measuredRuns property value. The measuredRuns property
     * @param int|null $value Value to set for the measuredRuns property.
    */
    public function setMeasuredRuns(?int $value): void {
        $this->measuredRuns = $value;
    }

    /**
     * Sets the runs property value. The runs property
     * @param int|null $value Value to set for the runs property.
    */
    public function setRuns(?int $value): void {
        $this->runs = $value;
    }

    /**
     * Sets the totalSeconds property value. The totalSeconds property
     * @param float|null $value Value to set for the totalSeconds property.
    */
    public function setTotalSeconds(?float $value): void {
        $this->totalSeconds = $value;
    }

}
