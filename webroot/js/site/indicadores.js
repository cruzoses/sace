$(document).ready(function () {
    var sNombre = '';
    var sValue = '';
    var sTipo = '';
    $("#modulo").text("Docente > Indicadores");
    $("#ContenidoNombre").change(function (e) {        
        e.preventDefault();
        sValue= $("#ContenidoNombre").val();
        sNombre = sValue.trim();
        if ( sNombre != "" ) {
            if (sNombre == "P.E.R" || sNombre == "C.I.U" || sNombre == "P.I.U" || sNombre == "TRIMESTRE" ) {
                sTipo = "C";
            } else if( sNombre == "ACREDITABLE") {
                sTipo = "A";
            } else if( sNombre == "SEMESTRE" ) {
                sTipo = "S";
            } else if( sNombre == "SEMESTRE 1T" ) {
                sTipo = "S";
            } else if( sNombre == "SEMESTRE 2T" ) {
                sTipo = "S";
            }else{
                sTipo = "T";
            }
        }
        $("#ContenidoTipo").val(sTipo);        
        if(sTipo != ""){
            if ( sTipo == "C" || sTipo == "A") {
                $("#ContenidoPonderacion").val(100).trigger("change");
            } else if(sTipo == "S"){
                $("#ContenidoPonderacion").val(50).trigger("change");
            }else{
                $('#ContenidoPonderacion').val(null).trigger("change");;
                $("#cantidadMaxima").show();
            }
        }
    });
	$('#ContenidoPonderacion').change(function (e) { 
		e.preventDefault();
		var nValue = $(this).val();
		if( nValue != '' ){
			if( ( sTipo == "C" || sTipo == "A" ) && nValue < 100 ){
                $("#ContenidoPonderacion").val(100).trigger("change");
			}else if( sTipo == "S" && nValue != 50 ){
				showMessage('El Proceso debe ser de 50%')
				$('#ContenidoPonderacion').val(null).trigger("change");;
				$('#ContenidoPonderacion').focus('');
			}else if( sTipo == "T" && nValue > 40 ){
				showMessage('Seleccione entre 30% y 40%')
				$('#ContenidoPonderacion').val(null).trigger("change");;
				$('#ContenidoPonderacion').focus('');
			}
		}
	});
});
