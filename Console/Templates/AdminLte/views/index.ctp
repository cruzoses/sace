<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @package       Cake.Console.Templates.default.views
 * @since         CakePHP(tm) v 1.2.0.5234
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
?>
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-cog"></i><?php echo $pluralHumanName; ?></h3>

		<div class="box-tools pull-right">
			<?php
				echo "<?php echo \$this->Html->link('<i class=\"fa fa-file\"></i>',
				array('action' => 'add'),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));?>"."\n"
			?>
            <button type="button" class="btn btn-box-tool" data-widget="collapse" title="Buscar"><i class="fa fa-search"></i></button>
			<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
			<?php
				//echo $this->Html->link("<i class=\"fa fa-remove\"></i>",Router::url('/'),array("class" => "btn btn-box-tool",'escape' => false));
			?>
            <button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar"><i class="fa fa-sign-out"></i></button>
        </div>

	</div>

	<div class="box-body table-responsive no-padding">

		<div class="oculto" id="buscar">
			<?php echo "<?php echo \$this->element('".$pluralHumanName."/buscador');?>\n" ?>
		</div>

		<table class="table table-bordered table-hover table-condensed">

			<thead>
				<tr>
		<?php foreach ($fields as $field): ?>
			<th><?php echo "<?php echo \$this->Paginator->sort('{$field}'); ?>"; ?></th>
		<?php endforeach; ?>
			<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>

			<tbody>
			<?php
				echo "\t<?php foreach (\${$pluralVar} as \${$singularVar}): ?>\n";
				echo "\t\t\t\t\t<tr>\n";
				foreach ($fields as $field) {
					$isKey = false;
					if (!empty($associations['belongsTo'])) {
						foreach ($associations['belongsTo'] as $alias => $details) {
							if ($field === $details['foreignKey']) {
								$isKey = true;
								echo "\t\t\t\t\t\t<td>\n\t\t\t<?php echo \$this->Html->link(\${$singularVar}['{$alias}']['{$details['displayField']}'], array('controller' => '{$details['controller']}', 'action' => 'view', \${$singularVar}['{$alias}']['{$details['primaryKey']}'])); ?>\n\t\t</td>\n";
								break;
							}
						}
					}
					if ($isKey !== true) {
						echo "\t\t\t\t\t\t<td><?php echo h(\${$singularVar}['{$modelClass}']['{$field}']); ?>&nbsp;</td>\n";
					}
				}
				echo "\t\t\t\t\t\t<td class=\"actions text-center\">\n";
				echo "\t\t\t\t\t\t\t<?php echo \$this->Html->link('<i class=\"fa fa-eye\"></i>', array('action' => 'view', \${$singularVar}['{$modelClass}']['{$primaryKey}']),array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); ?>\n";
				echo "\t\t\t\t\t\t\t<?php echo \$this->Html->link('<i class=\"fa fa-pencil\"></i>', array('action' => 'edit', \${$singularVar}['{$modelClass}']['{$primaryKey}']),array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); ?>\n";
				echo "\t\t\t\t\t\t\t<?php echo \$this->Form->postLink('<i class=\"fa fa-trash\"></i>', array('action' => 'delete', \${$singularVar}['{$modelClass}']['{$primaryKey}']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', \${$singularVar}['{$modelClass}']['{$primaryKey}']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>\n";
				echo "\t\t\t\t\t\t</td>\n";
				echo "\t\t\t\t\t</tr>\n";

				echo "\t\t\t\t<?php endforeach; ?>\n";
			?>
			</tbody>

			<tfoot class="no-padding">

				<?php echo "<?php if( count(\${$pluralVar}) > 0 ) : ?>";?>
					<tr>
						<td colspan=6 class="text-center">
							<?php echo "<?php echo \$this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>" ?>
						</td>
					</tr>
					<tr>
						<td colspan=6 class="text-center">
							<?php echo "<?php echo \$this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>" ?>
						</td>
					</tr>
				<?php echo "<?php endif; ?>" ?>
				
			</tfoot>

		</table>

	</div>

	<div class="box-footer">
		<div class="form-group">
			<?php echo "<?php echo \$this->Html->link('<i class=\"fa fa-plus\"></i>&nbsp;Nuevo', 
				array('action' => 'add'),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); ?>\n";
			?>
			<?php 
				echo "<?php echo \$this->Html->link('<i class=\"fa fa-power-off\"></i>&nbsp;Volver',
				Router::url('/'),
				array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); ?>\n";
			?>
		</div>
	</div>

</div>

<?php 
	echo '<script type="text/javascript">' ."\n\t";
	echo "$('#modulo').text("
?>
<?php echo "'{$pluralHumanName}'" .");"?>
<?php echo "\n</script>" ?>
