<?php
return [
 'enabled'=>env('EDUVELIS_AI_GRADING_ENABLED',false),
 'api_key'=>env('EDUVELIS_AI_GRADING_KEY'),
 'model'=>env('EDUVELIS_AI_GRADING_MODEL'),
 'daily_limit'=>(int)env('EDUVELIS_AI_GRADING_DAILY_LIMIT',20),
];
