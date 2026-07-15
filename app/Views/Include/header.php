<!DOCTYPE html>
<html lang="en">
<head>
	<title>Notevole</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <!--Essential css files-->
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/all.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/slick.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/jquery-ui.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/nice-select.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/fancybox.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/animate.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/style.css">


    <!--favicon-->
    <link rel="shortcut icon" href="<?= base_url('assets/images/logo-2.png') ?>" type="image/x-icon" />
</head>
<body>

<!--preloader start-->
<div class="preloader">

  <div class="pre-gem-ring">
    <svg class="pre-gem-svg" width="60" height="60" viewBox="0 0 58 58" fill="none">
      <polygon points="29,4 50,18 50,40 29,54 8,40 8,18" fill="#0a0a0a" stroke="#162c5b" stroke-width="1.4"/>
      <polygon points="29,4 50,18 29,28" fill="#162c5b" opacity="1"/>
      <polygon points="29,4 8,18 29,28" fill="#162c5b" opacity=".7"/>
      <polygon points="50,18 50,40 29,28" fill="#fff" opacity=".08"/>
      <polygon points="8,18 8,40 29,28" fill="#fff" opacity=".04"/>
      <polygon points="50,40 29,54 29,28" fill="#162c5b" opacity=".5"/>
      <polygon points="8,40 29,54 29,28" fill="#162c5b" opacity=".35"/>
      <polygon points="29,4 50,18 8,18" fill="#fff" opacity=".12"/>
      <line x1="29" y1="4" x2="29" y2="28" stroke="#4a6fa5" stroke-width=".8" opacity=".6"/>
      <line x1="50" y1="18" x2="29" y2="28" stroke="#fff" stroke-width=".4" opacity=".2"/>
      <line x1="8"  y1="18" x2="29" y2="28" stroke="#fff" stroke-width=".4" opacity=".2"/>
      <line x1="50" y1="40" x2="29" y2="28" stroke="#4a6fa5" stroke-width=".4" opacity=".4"/>
      <line x1="8"  y1="40" x2="29" y2="28" stroke="#4a6fa5" stroke-width=".4" opacity=".4"/>
    </svg>
  </div>

  <div class="pre-brand">
    <h1>Note<span>v</span>ole</h1>
    <p>Ceylon Gems &amp; Jewellery</p>
  </div>

</div>
<!--preloader end-->

<script>
  window.addEventListener('load', function () {
    var pre = document.querySelector('.preloader');
    if (pre) setTimeout(function(){ pre.classList.add('hidden'); }, 400);
  });
</script>