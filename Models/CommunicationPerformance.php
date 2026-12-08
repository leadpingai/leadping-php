<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Period totals and daily or weekly communication trends.
*/
class CommunicationPerformance implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CommunicationPerformancePoint|null $total Communication outcomes over a reporting interval. Missing samples produce a null rate or average.
    */
    private ?CommunicationPerformancePoint $total = null;
    
    /**
     * @var array<CommunicationPerformancePoint>|null $trend The trend property
    */
    private ?array $trend = null;
    
    /**
     * Instantiates a new CommunicationPerformance and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommunicationPerformance
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommunicationPerformance {
        return new CommunicationPerformance();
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
            'total' => fn(ParseNode $n) => $o->setTotal($n->getObjectValue([CommunicationPerformancePoint::class, 'createFromDiscriminatorValue'])),
            'trend' => fn(ParseNode $n) => $o->setTrend($n->getCollectionOfObjectValues([CommunicationPerformancePoint::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the total property value. Communication outcomes over a reporting interval. Missing samples produce a null rate or average.
     * @return CommunicationPerformancePoint|null
    */
    public function getTotal(): ?CommunicationPerformancePoint {
        return $this->total;
    }

    /**
     * Gets the trend property value. The trend property
     * @return array<CommunicationPerformancePoint>|null
    */
    public function getTrend(): ?array {
        return $this->trend;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('total', $this->getTotal());
        $writer->writeCollectionOfObjectValues('trend', $this->getTrend());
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
     * Sets the total property value. Communication outcomes over a reporting interval. Missing samples produce a null rate or average.
     * @param CommunicationPerformancePoint|null $value Value to set for the total property.
    */
    public function setTotal(?CommunicationPerformancePoint $value): void {
        $this->total = $value;
    }

    /**
     * Sets the trend property value. The trend property
     * @param array<CommunicationPerformancePoint>|null $value Value to set for the trend property.
    */
    public function setTrend(?array $value): void {
        $this->trend = $value;
    }

}
