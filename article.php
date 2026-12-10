<?php
require __DIR__ . '/app/bootstrap.php';
$slug = (string)($_GET['slug'] ?? '');
$stmt = db()->prepare("SELECT * FROM posts WHERE slug=? AND status='published' LIMIT 1");
$stmt->execute([$slug]); $post=$stmt->fetch();
if(!$post){http_response_code(404);exit('Tulisan tidak ditemukan.');}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($post['title'])?></title><link rel="stylesheet" href="<?=url('assets/style.css')?>"></head><body><header class="top"><div class="wrap nav"><a class="brand" href="<?=url()?>">PIXEL_PERSONA.EXE</a><a class="admin-link" href="<?=url()?>">← KEMBALI</a></div></header><main class="wrap article"><small><?=e($post['category'])?> · <?=e(date('d M Y',strtotime($post['published_at'] ?: $post['created_at'])))?></small><h1><?=e($post['title'])?></h1><?php if($post['image']):?><img class="article-image" src="<?=url($post['image'])?>" alt=""><?php endif?><div class="article-content"><?=nl2br(e($post['content']))?></div></main></body></html>