<?php
if(!defined('ABSPATH'))exit;
$baiduseo_script_file = __DIR__ . '/assets/index.js';
$baiduseo_script_build = is_file($baiduseo_script_file) ? (string) filemtime($baiduseo_script_file) : BAIDUSEO_VERSION;
$baiduseo_assets =  [
[
        'name'=>'tagmanage_css_3',
        'type'=>'js',
        'url'=>'./assets/index.js?build=' . rawurlencode($baiduseo_script_build),
    
], 
];
