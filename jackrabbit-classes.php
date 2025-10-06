<?php
/**
 * Plugin Name: JackRabbit Classes
 * Description: Display JackRabbit classes with filters and shortcode.
 * Version: 1.0
 */

if (!defined('ABSPATH')) exit;
define('JR_API', 'https://app.jackrabbitclass.com/jr3.0/Openings/OpeningsJson?orgid=513374');
require_once __DIR__.'/includes/api.php';
require_once __DIR__.'/includes/helpers.php';

add_action('wp_enqueue_scripts', fn()=>wp_enqueue_script('tw','https://cdn.tailwindcss.com'));
add_action('admin_menu', fn()=>add_options_page('JackRabbit','JackRabbit','manage_options','jr','jr_admin_page'));
add_action('admin_init', fn()=>register_setting('jr_opt','jr_opt'));

function jr_admin_page(){ ?>
<div class="wrap" style="max-width:600px;margin-top:20px;">
  <h1 style="margin-bottom:15px;">JackRabbit Settings</h1>
  <form method="post" action="options.php" style="background:#fff;padding:20px 25px;border:1px solid #ddd;border-radius:10px;">
    <?php settings_fields('jr_opt'); $o=get_option('jr_opt'); ?>
    <label style="display:block;margin-bottom:8px;font-weight:600;">Category 1</label>
    <input name="jr_opt[category1]" value="<?=esc_attr($o['category1']??'')?>" placeholder="Recreational" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;margin-bottom:15px;">
    <label style="display:block;margin-bottom:8px;font-weight:600;">Category 2</label>
    <input name="jr_opt[category2]" value="<?=esc_attr($o['category2']??'')?>" placeholder="Baby Bears" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;margin-bottom:15px;">
    <label style="display:block;margin-bottom:8px;font-weight:600;">Day</label>
    <input name="jr_opt[day]" value="<?=esc_attr($o['day']??'')?>" placeholder="monday, tuesday..." style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;margin-bottom:20px;">
    <?php submit_button('Save Settings'); ?>
  </form>
</div>
<?php }

add_shortcode('jackrabbit_classes', function($atts){
  $o=get_option('jr_opt'); $a=shortcode_atts(['category1'=>'','category2'=>'','day'=>''],$atts);
  $cat1=$a['category1']?:($o['category1']??''); $cat2=$a['category2']?:($o['category2']??''); $day=strtolower($a['day']?:($o['day']??''));
  $rows=jr_get_classes(); $f=array_filter($rows,function($r)use($cat1,$cat2,$day){
    if($cat1 && strcasecmp($r['category1']??'',$cat1))return false;
    if($cat2 && strcasecmp($r['category2']??'',$cat2))return false;
    if($day && empty($r['meeting_days'][$day]))return false;
    return true;
  });
  if(!$f) return '<div class="p-3 text-gray-500">No classes found.</div>';
  ob_start(); echo '<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 px-[10px]">';
  foreach($f as $c){ $n=esc_html($c['name']); $st=jr_time($c['start_time']); $et=jr_time($c['end_time']);
    $ds=jr_days($c['meeting_days']); $s=$c['openings']['calculated_openings']??0; $p=jr_money($c['tuition']['fee']??null); $l=esc_url($c['online_reg_link']); ?>
    <div class="border p-4 rounded-2xl shadow-sm"><h3 class="font-semibold"><?=$n?></h3>
    <p class="text-sm text-gray-600"><?=$ds?> • <?=$st?>–<?=$et?></p>
    <div class="flex justify-between mt-2 text-sm"><span><?=$s?> spots</span><span><?=$p?></span></div>
    <a href="<?=$l?>" class="mt-2 inline-block border rounded-lg px-3 py-1 text-sm hover:bg-gray-50">Register</a></div>
  <?php } echo '</div>'; return ob_get_clean();
});