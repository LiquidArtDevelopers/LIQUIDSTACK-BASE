<?php
//Rutas que vienen por POST (internas), que deben redirigir a un archivo concreto de funcionalidad. 
return [
    '/_liquidstack/forms/submit' => 'formPublicSubmit.php',
    '/_liquidstack/forms/inline' => 'formPublicInline.php',
    '/form'                     => 'formContact.php',
    '/languages'                => 'languages.php',
    '/languages/update'         => 'updateLanguage.php',
];
