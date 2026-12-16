<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\CameraSnapshot;

/**
 * The camera frame at the entry's detection time. Without an offset it returns imageUrl, a short-lived Tillor URL to the stored frame (kept 12 months as a 960 px WebP; NFC/QR entries use their coupled LPR entry's frame); a frame not stored yet is fetched live through the on-site connector and stored first. With offsetSeconds it returns the live recording frame inline as imageDataUrl.
*/
class CameraSnapshotRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $exact 
    */
    public ?bool $exact = null;
    
    /**
     * @var int|null $offsetSeconds 
    */
    public ?int $offsetSeconds = null;
    
    /**
     * Instantiates a new CameraSnapshotRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $exact 
     * @param int|null $offsetSeconds 
    */
    public function __construct(?bool $exact = null, ?int $offsetSeconds = null) {
        $this->exact = $exact;
        $this->offsetSeconds = $offsetSeconds;
    }

}
