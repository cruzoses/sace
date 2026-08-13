<?php
	$cakeDescription = __d('cake_dev', '.:: S.A.C.E :');
	$cakeVersion = __d('cake_dev', 'S.A.C.E. %s', Configure::version())
?>
<!DOCTYPE html>
<html>
	<head>
		<?php echo $this->Html->charset(); ?>
		<?php echo $this->Html->meta(array('name' => 'viewport', 'content' => 'width=device-width, minimum-scale=1, maximum-scale=1')); ?>
		<?php echo $this->Html->meta(array('name' => 'description', 'content' => $cakeDescription)); ?>
		<?php echo $this->Html->meta(array('name' => 'aplication-name', 'content' => "SACE UPTBAL")); ?>
		<title>
			<?php echo $cakeDescription ?>:
			<?php echo $this->fetch('title'); ?>
		</title>
		<?php
			echo $this->Html->meta('favicon','img/Site/favicon.ico',array('type'=>'icon'));

			echo $this->Html->css(array(
				'components/bootstrap/css/bootstrap.min',
				'components/bootstrap-datepicker/css/bootstrap-datepicker.min',
				'components/timepicker/bootstrap-timepicker.min',
				'components/font-awesome/css/font-awesome.min',
				'components/Ionicons/css/ionicons.min',
				'components/select2/css/select2.min',
				'components/adminlte/css/AdminLTE.min',
				'components/adminlte/css/skins/_all-skins.min',
				'google/css/fonts',
				'estilos'
			));

			echo $this->Html->script('components/jquery/jquery.min');

			echo $this->fetch('meta');
			echo $this->fetch('css');
			echo $this->fetch('script');
		?>
  		<!-- Google Font -->
  		<!--link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic"-->
	</head>
	<body class="hold-transition skin-blue layout-top-nav">

		<div class="wrapper">

			<header class="main-header">
				<?php echo $this->element('Site/header',array('layout' => 'sace')) ;?>
			</header>

			<div class="content-wrapper">

				<div class="container-fluid">
					<section class="content-header">
						<h1><small><div class="current-time" id="time"></div></small></h1>
        				<ol class="breadcrumb">
          					<li>
          						<a href="#"><i class="fa fa-dashboard"></i>&nbsp;S.A.C.E</a>
          					</li>
          					<li><a href="#"><?php echo $this->name ?></a></li>
          					<li class="active"><?php echo ucfirst($this->action) ?></li>
        				</ol>
						<div class="hidden-xs"><br></div>
						<div class="centrado hidden-xs">
							<h3><strong><?php echo Configure::read('Universidad.Nombre')?></strong></h3>
						</div>
					</section>
					<section class="content">
	    				<?php echo $this->Flash->render(); ?>
						<?php echo $this->fetch('content'); ?>
					</section>
				</div>
			</div>

			<footer class="main-footer">
				<?php echo $this->element('Site/footer',array('layout' => 'default')) ;?>
			</footer>

		</div>

		<?php
			echo $this->Html->script(array(
				'components/bootstrap/js/bootstrap.min',
				'components/bootstrap-datepicker/js/bootstrap-datepicker.min',
				'components/bootstrap-datepicker/locales/bootstrap-datepicker.es.min',
				'components/timepicker/bootstrap-timepicker.min',
				'components/select2/js/select2.full.min',
				'components/jquery-slimscroll/jquery.slimscroll.min',
				'components/fastclick/lib/fastclick',
				'components/pace/pace.min',
				'adminlte/js/adminlte.min',
				'site/datetime',
				'site/sace'
			));
			//echo $this->element('sql_dump'); 
		?>

		<script type="text/javascript">
			var basePath = "<?php echo Router::url('/');?>"
			startTime();
		</script>

	</body>

	</html>
