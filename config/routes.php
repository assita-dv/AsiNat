
<?php

// [METHOD, PATH, "Controller@action"]
return [
    ['GET', '/',                 'HomeController@index'],
    ['GET', '/pathologies',      'PathologieController@list'],
    // plus tard: ['GET','/pathologie/{slug}','PathologieController@show']
];
