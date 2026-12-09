<?php
$out = fopen('php://stdout', 'w');
fputcsv($out, ['ID','Title','URL','Slug','Status','Parent','Template','Builder','SF Form','Lead Source','CC Form','Shortcodes','Words','Images','Published','Modified','Author']);
$ids = get_posts(['post_type'=>'page','post_status'=>'any','numberposts'=>-1,'fields'=>'ids','orderby'=>'menu_order title','order'=>'ASC']);
foreach ($ids as $id) {
  $p = get_post($id);
  $c = $p->post_content;
  $builder = strpos($c, '[et_pb_') !== false ? 'Divi' : (has_blocks($c) ? 'Gutenberg' : (trim($c) === '' ? 'Empty' : 'Classic'));
  preg_match('/name="lead_source"[^>]*value="([^"]*)"/i', $c, $m);
  preg_match_all('/\[([a-z][a-z0-9_\-]*)/i', $c, $sc);
  $sc = array_unique(array_filter($sc[1], fn($s) => strpos($s, 'et_pb_') !== 0));
  $text = wp_strip_all_tags(preg_replace('/\[[^\]]*\]/', ' ', $c));
  fputcsv($out, [
    $id, $p->post_title, get_permalink($id), $p->post_name, $p->post_status,
    $p->post_parent ? get_the_title($p->post_parent) : '',
    get_page_template_slug($id) ?: 'default',
    $builder,
    stripos($c, 'webto.salesforce.com') !== false ? 'Yes' : '',
    $m[1] ?? '',
    stripos($c, '[ctct') !== false ? 'Yes' : '',
    implode(' ', $sc),
    str_word_count($text),
    preg_match_all('/src="[^"]+\.(jpe?g|png|gif|webp|svg)/i', $c),
    $p->post_date, $p->post_modified,
    get_the_author_meta('display_name', $p->post_author),
  ]);
}