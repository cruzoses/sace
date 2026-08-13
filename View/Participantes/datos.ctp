<?php $nId = $participante['Participante']['id'];?>
<div class="box no-shadow no-border no-bg">
    <table>
        <tr>
            <td class="pad"><strong>Opciones</strong></td>
            <td>
            <?php echo $this->Html->link('Postgrados', /*"javascript: showPostgrados('$nId');",*/
                array('controller' => 'participantes','action' => 'postgrados',$participante['Participante']['id']),
                array('class' => 'btn bg-maroon btn-sm menuh','role' => 'button')); 
                ?>
            </td>
            <td>
                <?php echo $this->Html->link('Inscripciones',
                    array('controller' => 'participantes','action' => 'inscribir',$participante['Participante']['id']),
                    array('class' => 'btn bg-orange btn-sm menuh','role' => 'button')); 
                ?>
            </td>
            <td>
                <?php echo $this->Html->link('Situación Académica',/*"javascript: showSituacion('$nId');"*/
                    array('controller' => 'participantes','action' => 'situacion',$participante['Participante']['id']),
                    array('class' => 'btn bg-olive btn-sm menuh','role' => 'button')); 
                ?>
            </td>
        </tr>
    </table>
</div>
<?php echo $this->Element('Participantes/ficha'); ?>
<div id="Opciones" class="ajaxContent"></div>

<script type="text/javascript">

	$('#modulo').text('Participantes');

	$(document).ready(function () {});

    function showPostgrados(nId){
        $('#opciones').empty();
        $.ajax({
            type: "POST",
            cache: false,
            url: basePath + "participantes/postgrados",
            data: {'nId': nId},
            dataType: "html",
            success: function(response) {
                $("#Opciones").html(response);
            }
        });
    }

    function showSituacion(nId){
        $('#opciones').empty();
        $.ajax({
            type: "POST",
            cache: false,
            url: basePath + "participantes/situacion",
            data: {'nId': nId},
            dataType: "html",
            success: function(response) {
                $("#Opciones").html(response);
            }
        });
    }    

</script>
