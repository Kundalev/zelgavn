<?php

// OFF by default. This stage adds only a read-only diagnostic tab and a GET endpoint.
// No environment variable can enable editing/publishing in this pilot.
return [
    'enabled' => (bool) env('WINDOWS_V2_PREVIEW_ENABLED', false),
];
