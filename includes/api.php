<?php
if(!defined('ABSPATH'))exit;
function jr_get_classes(){
  if($c=get_transient('jr_cache'))return $c;
  $r=wp_remote_get(JR_API,['timeout'=>15]); if(is_wp_error($r))return [];
  $d=json_decode(wp_remote_retrieve_body($r),true)['rows']??[];
  foreach($d as &$x)if(is_array($x['meeting_days']??null))
    foreach($x['meeting_days'] as $k=>$v)$x['meeting_days'][strtolower($k)]=(bool)$v;
  set_transient('jr_cache',$d,600); return $d;
}