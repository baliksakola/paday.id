<?php
/* Tema "Hitam Oranye" dan penerapan pilihan Tampilan dari admin. */
function look_themes(): array {
  $p=['#3a2414','#2a2a2f','#4a2b12','#232326','#33210f','#2f2f34'];
  $gowes=['Hitam Oranye',
    array_merge(['#f6f4f1','#ffffff','#e4dfd8','#c2500a','#ffe8d8','#ff6a13'],['#ffd9bd','#eeeae4','#ffc79c','#e9e4dd','#ffe3cf','#ded8d0']),
    array_merge(['#0b0b0c','#17171a','#1f1f23','#2a2a2f','#ff6a13','#2b1b10','#ffb066'],$p)];
  return ['gowes'=>$gowes]+themes();
}

/* Sebelum admin pertama kali menyimpan menu Tampilan, situs memakai Hitam Oranye mode gelap. */
function look_settings(array $s): array {
  if(empty($s['theme_chosen'])){$s['theme']='gowes';$s['site_mode']='dark';}
  return $s;
}

function look_accent(array $s): string {
  $c=trim((string)($s['theme_accent']??''));
  if(preg_match('/^#[0-9a-fA-F]{6}$/',$c))return $c;
  return $s['theme']==='gowes'?'#c2500a':theme_get($s['theme'])[1][3];
}

function look_css(array $s): string {
  if($s['theme']!=='gowes')return theme_css($s['theme'],$s);
  $t=look_themes()['gowes'];
  $custom=preg_match('/^#[0-9a-fA-F]{6}$/',trim((string)($s['theme_accent']??'')))?trim($s['theme_accent']):'';
  $vars=function(array $v): string {
    $o='';foreach($v as $k=>$x)$o.='--'.$k.':'.$x.';--cms-'.$k.':'.$x.';';return $o;
  };
  $l=$t[1];$d=$t[2];
  $light=$vars(['background'=>$l[0],'surface'=>$l[1],'elev'=>$l[1],'border'=>$l[2],'accent'=>$custom?:$l[3],'soft'=>$l[4],'lamp'=>$l[5]]).'--on:#ffffff;';
  $dark=$vars(['background'=>$d[0],'surface'=>$d[1],'elev'=>$d[2],'border'=>$d[3],'accent'=>$custom?:$d[4],'soft'=>$d[5],'lamp'=>$d[6]]).'--on:#0b0b0c;';
  for($i=0;$i<6;$i++){$light.='--p'.($i+1).':'.$l[6+$i].';';$dark.='--p'.($i+1).':'.$d[7+$i].';';}
  // Font, ukuran, bentuk, dan lebar tetap dari theme_css; hanya palet yang diganti.
  return theme_css('mono',$s).':root:root{'.$light.'}:root:root[data-theme=dark]{'.$dark.'}';
}
