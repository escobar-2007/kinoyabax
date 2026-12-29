<?php
// Render-də: Environment bölməsində ADMIN_IDS dəyişəni (vergüllə bir neçə id).
return [
    'admin_ids' => array_filter(array_map('trim', explode(',', (string)getenv('ADMIN_IDS')))),
];
