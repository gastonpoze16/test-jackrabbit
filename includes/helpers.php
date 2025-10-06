<?php
if(!defined('ABSPATH'))exit;
function jr_time($t){$d=DateTime::createFromFormat('H:i',$t);return $d?$d->format('g:i A'):$t;}
function jr_money($n){return $n?'$'.number_format($n,2):'—';}
function jr_days($m){$n=['mon'=>'Monday','tue'=>'Tuesday','wed'=>'Wednesday','thu'=>'Thursday','fri'=>'Friday','sat'=>'Saturday','sun'=>'Sunday'];
  $o=[];foreach($n as$k=>$v)if(!empty($m[$k]))$o[]=$v;return implode(', ',$o);}