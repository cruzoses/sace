<?php if( (int) $userActivo['rol_id'] == 6 ) : ?>
	<?php $nId = $this->Session->read('UsuarioActivo.Docente.0.id');?>
	<li class="treeview">
		<a href="#"><i class="fa fa-archive"></i><span>Cursos</span>
			<span class="pull-right-container">
				<i class="fa fa-angle-left pull-right"></i>
			</span>
		</a>
		<ul class="treeview-menu">
			<li>
				<a href="/docentes/cursosasignados/<?php echo $nId;?>"><i class="fa fa-circle-o"></i>&nbsp;Cursos Asignados</a>
			</li>
		</ul>
	</li>
<?php endif; ?>
<li class="treeview">
	<a href="#"><i class="fa fa-diamond"></i> <span>P.N.F. Avanzado</span>
		<span class="pull-right-container">
			<i class="fa fa-angle-left pull-right"></i>
		</span>
	</a>
	<ul class="treeview-menu">
		<li>
			<a href="<?php echo $this->Html->url('/postgrado_asignaturas')?>">
				<i class="fa fa-circle-o"></i>&nbsp;Asignaturas
			</a>
		</li>
		<li>
			<a href="<?php echo $this->Html->url('/postgrado_cursos')?>">
				<i class="fa fa-circle-o"></i>&nbsp;Cursos
			</a>
		</li>
		<li>
			<a href="<?php echo $this->Html->url('/horarios')?>">
				<i class="fa fa-circle-o"></i>&nbsp;Horarios
			</a>
		</li>
		<li>
			<a href="<?php echo $this->Html->url('/postgrado_ofertas')?>">
				<i class="fa fa-circle-o"></i>&nbsp;Ofertas
			</a>
		</li>
		<li>
			<a href="<?php echo $this->Html->url('/participantes')?>">
				<i class="fa fa-circle-o"></i>&nbsp;Participantes
			</a>
		</li>
		<li>
			<a href="<?php echo $this->Html->url('/postgrado_periodos')?>">
				<i class="fa fa-circle-o"></i>&nbsp;Perìodos
			</a>
		</li>			
		<li>
			<a href="<?php echo $this->Html->url('/postgrados')?>">
				<i class="fa fa-circle-o"></i>&nbsp;Postgrados
			</a>
		</li>
		<li>
			<a href="<?php echo $this->Html->url('/postgrado_trayectos')?>">
				<i class="fa fa-circle-o"></i>&nbsp;Trayectos
			</a>
		</li>
		<li>
			<?php echo $this->Html->link('<i class="fa fa-circle-o"></i>&nbsp;Crear Histórico',
				array('controller' => 'procesos','action' => 'index'),
				array('escape' => false));
			?>
		</li>		
	</ul>
</li>
