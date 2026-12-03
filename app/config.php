<?php
// Copia local de configuración. No publicar credenciales ni archivos de servicio.
return [
 'db_host'=>'127.0.0.1','db_port'=>3306,'db_name'=>'papeleria','db_user'=>'root','db_password'=>'',
 'timezone'=>'America/Mexico_City',
 'auth_mode'=>'demo', // demo exclusivamente en localhost; firebase para la entrega.
 'demo_users'=>[
 'admin@papeleria.test'=>['password'=>'AdminDemo2026!','role'=>'administrador'],
 'caja@papeleria.test'=>['password'=>'CajaDemo2026!','role'=>'cajero']],
 'firebase'=>['apiKey'=>'','authDomain'=>'','projectId'=>'','appId'=>''],
 'service_account'=>'', // Ruta ABSOLUTA fuera de la raíz pública al JSON de cuenta de servicio.
];
