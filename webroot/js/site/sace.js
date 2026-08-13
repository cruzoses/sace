var left_side_width = 220;
/*window.onload = function() {
  document.addEventListener("contextmenu", function(e){
    e.preventDefault();
  },false);
} */
$(document).ready( function () {

    $('.isUpper').keyup(function (e) { 
        $(this).val($(this).val().toUpperCase());
    });

    $('.text-uppercase').keyup(function () { 
        $(this).val($(this).val().toUpperCase());
    });

    $('.isLower').keyup(function (e) { 
        $(this).val($(this).val().toLowerCase());
    });

    $('.isCualitativa').on('input', function (evt) {
        $(this).val($(this).val().toUpperCase());
        $(this).val($(this).val().replace(/[^AR]/g, ''));
    });

    $('#goBack').click(function (e) { 
        e.preventDefault();
        let url = "<?php echo Router::url('/');?>";
        window.location.href = "/";
    });

    $('#resetForm').click(function (e) { 
        e.preventDefault();
        oForm = $(this).closest('form');
        oForm.find('input:text').each( function(nIdx,sField){
            setTimeout(function(){
                $(sField).val('')
            },100);
        })
    });

    $('.numerico').on('input', function (evt) {
        $(this).val($(this).val().replace(/[^0-9]/g, ''));
    });

    $('.isNumber').on('input', function (evt) {
        $(this).val($(this).val().replace(/[^0-9]/g, ''));
    });
	
	$(".notaCero").keyup(function() {
		this.value = parseFloat(this.value.replace(/,/g, "")).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
	});	
	
	$( ".notaCero" ).blur(function() {
		//this.value = parseFloat(this.value).toFixed(2);
	});

    $('.select2').select2({
        language: 'es',
        placeholder: 'Seleccione una Opción',
        allowClear: true,
        width: 'resolve',
    });

    $('.multiValue').select2({
        language: 'es',
        tags: true,
        tokenSeparators: [''],
        placeholder: 'Seleccione una Opción',
        allowClear: true,
        width: 'resolve'
    });

    //Date picker
    $('.calendario').datepicker({
		language: "es",
		format: 'dd-mm-yyyy',
		icons: {
			date: "fa fa-calendar",
			up:   "fa fa-arrow-up",
			down: "fa fa-arrow-down"
		},
        orientation: "bottom",
		changeMonth: true,
		changeYear: true,
		todayHighlight: true,
		showButtonPanel: true,
		todayHighlight: true,
      	autoclose: true,
		onSelect: function( dateText, inst){
			$('.calendario').val(dateText);
			$(".calendario").datepicker("destroy");
            showMessage(dateText);
		}
    });

    $('.yearList').datepicker({
        language: "es",
        format: "yyyy",
        weekStart: 1,
        orientation: "bottom",       
        keyboardNavigation: false,
        viewMode: "years",
        minViewMode: "years",
        todayHighlight: true,
        autoclose: true,
    });

    $('.dateYear').datepicker({
        language: "es",
        format: "yyyy",
        weekStart: 1,
        orientation: "bottom",       
        keyboardNavigation: false,
        viewMode: "years",
        minViewMode: "years",
        todayHighlight: true,
        autoclose: true,
        clearBtn: false
    });

    $('.datepicker').datepicker({
		language: "es",
		format: "dd-mm-yyyy",
		icons: {
			date: "fa fa-calendar",
			up:   "fa fa-arrow-up",
			down: "fa fa-arrow-down"
		},
        orientation: "bottom",
        immediateUpdates: true,
		changeMonth: true,
		changeYear: true,
		todayHighlight: true,
		showButtonPanel: true,
		todayHighlight: true,
      	autoclose: true,
		onSelect: function( dateText, inst){
			$('.calendario').val(dateText);
			$(".calendario").datepicker("destroy");
		}
    });

    $('.timepicker').timepicker({
        showInputs: false,
        minuteStep: 5,
    });

    $('#EstudianteAsignado').change(function (e) { 
        let nVal = $(this).val();        
        if ( nVal != '') {
            if (nVal == 0) {
                $('#EstudianteCodigoOpsu').val('SIN ASIGNACION');
                $('#EstudianteCodigoTitulo').focus();
            } else {
                $('#EstudianteCodigoOpsu').val('');
            }
        }else{
            $('#EstudianteCodigoOpsu').val('');
        }
        e.preventDefault();
    });

    $('#EstudianteEstadoId').change(function (e) { 
        let nId = $(this).val();
        if ( nId != '') {
            $.ajax({
                type: "GET",
                url: basePath + "estudiantes/getMunicipios",
                data: { nEstadoId : nId},
                dataType: "json",
                success: function (response) {
                    let data = response;
                    if ( data  ) {
                        $("#EstudianteMunicipioId").empty();
                        $("#EstudianteMunicipioId").append('<option>Seleccione una Opción</option>');
                        $.each(data, function(key, value) {
                            $("#EstudianteMunicipioId").append('<option value="' + key + '">' + value +'</option>');
                        });
                    }
                }
            });
        }else{
            $("#EstudianteMunicipioId").empty();
        }
        e.preventDefault();
    });
    
    $('#EstudianteMunicipioId').change(function (e) { 
        let nId = $(this).val();
        if ( nId != '') {
            $.ajax({
                type: "GET",
                url: basePath + "estudiantes/getParroquias",
                data: { nMunicipioId : nId},
                dataType: "json",
                success: function (response) {
                    let data = response;
                    if ( data  ) {
                        $("#EstudianteParroquiaId").empty();
                        $("#EstudianteParroquiaId").append('<option>Seleccione una Opción</option>');
                        $.each(data, function(key, value) {
                            $("#EstudianteParroquiaId").append('<option value="' + key + '">' + value +'</option>');
                        });
                    }
                }
            });
        }else{
            $("#EstudianteParroquiaId").empty();
        }
        e.preventDefault();
    });

    $('#CursoTrayectoId').change(function (e) { 
        let nPrograma = $('#CursoProgramaId').val();
        let nTrayecto = $(this).val()
        if (nTrayecto != '') {
            $.ajax({
                cache: false,
                type: "POST",					
                url: basePath + "cursos/getAsignaturas",
                data: {
                    'Programa' : nPrograma,
                    'Trayecto' : nTrayecto
                },
                dataType: "json",
                beforeSend: function(){
                    $('#CursoAsignaturaId').empty();
                },
                success: function (response) {
                    $.each(response, function(key, value) {
                        $("#CursoAsignaturaId").append('<option></option>');
                        $("#CursoAsignaturaId").append('<option value="' + key + '">' + value +'</option>');
                    });
                }
            });				
        }
        e.preventDefault();			
    });

    $('#PostgradoCursoPostgradoOfertaId').change(function (e) {
        e.preventDefault();
        if ( $(this).val() != '') {
            let nOferta = $('#PostgradoCursoPostgradoOfertaId').val();
            $.ajax({
                cache: false,
                type: "POST",
                url: basePath + "postgrado_cursos/getDetalleOferta",
                data: {'nOferta' : nOferta},
                dataType: "json",
                success: function (response) {
                    $('#PostgradoCursoProgramaId').val(response);
                }
            });
        }
    });

    $('#PostgradoCursoPostgradoTrayectoId').change(function (e) { 
        let nPrograma = $('#PostgradoCursoProgramaId').val();
        let nTrayecto = $(this).val()
        if (nTrayecto != '') {
            $.ajax({
                cache: false,
                type: "POST",					
                url: basePath + "postgrado_cursos/getAsignaturas",
                data: {
                    'Programa' : nPrograma,
                    'Trayecto' : nTrayecto
                },
                dataType: "json",
                beforeSend: function(){
                    $('#PostgradoCursoPostgradoAsignaturaId').empty();
                },
                success: function (response) {
                    $("#PostgradoCursoPostgradoAsignaturaId").append('<option></option>');
                    $.each(response, function(key, value) {                        
                        $("#PostgradoCursoPostgradoAsignaturaId").append('<option value="' + key + '">' + value +'</option>');
                    });
                }
            });				
        }
        e.preventDefault();			
    });

    ToolTipStyling = function() {
        $('.tool-tip,[data-toggle="tooltip"]').tooltip({
            container: 'body',
            animation: true,
            delay: {
                show: 100,
                hide: 100
            }
        });
    };
    
    ToolTipStyling();
    
    $('table').on('post-body.bs.table', function() {
        ToolTipStyling();
    });
    
    tooltipTitleSetter = function(that) {
        return $(that).val() === "" ? ' ' : $(that).val();
    };
    
    $('textarea.tool-tip').hover(function() {
      $(this).attr("title", tooltipTitleSetter(this))
          .tooltip('fixTitle');
    });

	window.setTimeout(function() {
		$('.alert').fadeTo(500, 0).slideUp(500, function(){
			$(this).remove(); 
		});
	}, 5000);

    let elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
    elems.forEach(function(html) {
        let switchery = new Switchery(html);
    });

});

function showInfoBar(caption){
    $("#infoBar").remove();
    $(document.body).append("<div id=infoBar class='oculto'><table width=100%><tr nowrap id=infoContent><td width=30></td><td align=left>"+caption+"</td><td width=60 align=left><div id=infoClose>[cerrar]</div></td></tr></table></div>");
    $("#infoClose").click(hideInfoBar);
    $("#infoClose").css("border-color","#ffffff");
    $("#infoClose").css("border","7");
    $("#infoClose").css("cursor","pointer");
    $("#infoContent").css("font-weight","bold");
    $("#infoContent").css("font","25px Arial,Verdana,sans-serif;");
    $("#infoContent").css("color","white");
    $("#infoBar").css("background-color","#ff9900").css("position","absolute").css("z-index","2000");
    $(window).resize(info_position);
    $(window).scroll(info_position);
    info_position();
    $("#infoBar").show('slow');
}

function hideInfoBar(){
    $("#infoBar").hide('slow');
}

function info_position(){
    var scrollPosition = $(window).scrollTop();
    $("#infoBar").css("top",scrollPosition+"px");
    $("#infoContent").css("height","45px");
    $("#infoBar").css("left","0px");
    $("#infoBar").css("width",
    $(window).width());
}

function timeoutSession(ms){
    d = new Date();
    var timeout = ms;
    var logoutTime = d.getTime() + timeout;
    var stateInfoVar = false;
    var lastPing = d.getTime();
    $.cookie('logoutTime',logoutTime);
    $.cookie('SameSite','None');
    $(document).bind("keydown click",function(event){
        d = new Date();
        var t = d.getTime();
        if( stateInfoVar ){
            stateInfoVar = false;
            hideInfoBar();
        }
        logoutTime = t + timeout;
        $.cookie('logoutTime',logoutTime);
        if(t-lastPing>=5*60*1000){
            lastPing = t;
            //$.get("Ping.php");
        }
    });
    var id = setInterval(function(){
        d = new Date();
        t = d.getTime();
        l = $.cookie('logoutTime');
        if(l&&l>logoutTime)logoutTime=l;
        if( t >= logoutTime ){
            clearInterval(id);
            url = window.location.href.split('/');
            url[url.length-1] = "<?php echo $this->Html->url('/logout);?>"; //basePath + 'logout';
            window.location.href = urlClose;
        }else if( t >= logoutTime-60000){
            txt = String( parseInt((logoutTime-t)/1000))+' segundos';
            if($("#infoBar").is(':visible')){
                $("#infoTimeOut").html(txt);
            }
        else if(stateInfoVar==false){
            stateInfoVar = true;
            showInfoBar('ATENCIÓN: Su sesión se cerrará en <span id="infoTimeOut">'+txt+'</span>. Almacene sus cambios.');}}
        else{
            if(stateInfoVar){
                stateInfoVar = false;
                hideInfoBar();
            }
        }
    },1000);
}

function delayTimer(delay){
    var timer;
    return function(fn,runNow){
        if(timer){
            clearTimeout(timer);
            delete timer;
        }
        if(fn){
            if(runNow)
            fn();
        else{
            timer = setTimeout(function(){fn();delete timer;},delay);
        }}
    return timer;}
}

function setModalMaxHeight(element){
    this.$element     = $(element);  
    this.$content     = this.$element.find('.modal-content');
    var borderWidth   = this.$content.outerHeight() - this.$content.innerHeight();
    var dialogMargin  = $(window).width() < 768 ? 20 : 60;
    var contentHeight = $(window).height() - (dialogMargin + borderWidth);
    var headerHeight  = this.$element.find('.modal-header').outerHeight() || 0;
    var footerHeight  = this.$element.find('.modal-footer').outerHeight() || 0;
    var maxHeight     = contentHeight - (headerHeight + footerHeight);
    this.$content.css({
        'overflow': 'hidden'
    });    
    this.$element
      .find('.modal-body').css({
        'max-height': maxHeight,
        'overflow-y': 'auto'
    });
}

function do_load(){
    setFocus("IDEstudiante"); 
    validateKeyInputObject(getObject('IDEstudiante'),fcnNumber);
    validateKeyInputObject(getObject('Cedula'),fcnNumber);
    getObject('Apellidos').style.textTransform='uppercase';
    validateKeyInputObject(getObject('Apellidos'),fcnPersonalName);
    getObject('Nombres').style.textTransform='uppercase';
    validateKeyInputObject(getObject('Nombres'),fcnPersonalName); 
}

function validateKeyInputObject(obj,fcn){
    addEvent(obj,'keypress',function(evt){
        let refValue = obj.value;
        let refPos = getSelectionPosInputText(obj);
        setTimeout(function(e){
            let b = obj.value.length > 0 ? fcn.test(obj.value) :true;
        });
    });
}

function showMessage(sText,sImage){
    Swal.fire({
        title: sText,
        text: "S.A.C.E",
        icon: sImage === null ? "success" : sImage
    });
}

function confirmaBorrar(sText){
    return Swal.fire({
        title: sText = "" ? "Seguro de eliminar estos datos.? ": sText,
        text: "S.A.C.E.",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, Eliminalo!",
        cancelButtonText: "Cancelar"
    }).then( response => {
        Swal.close();
        return response.value;
    });
}

function confirmaGrabar(){
    return Swal.fire({
        title: "Seguro de grabar estos datos.? ",
        text: "S.A.C.E.",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, Grabar!",
        cancelButtonText: "Cancelar"
    }).then( response => {
        Swal.close();
        return response.value;
    });
}

function confirmaEliminar(sText){
    return Swal.fire({
        title: sText = "" ? "Seguro de eliminar estos datos.? ": sText,
        text: "S.A.C.E.",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, Eliminalo!",
        cancelButtonText: "Cancelar"
    }).then( response => {
        Swal.close();
        return response.value;
    });
}

var validate = function(e) {
    var t = e.value;
    e.value = (t.indexOf(".") >= 0) ? (t.substr(0, t.indexOf(".")) + t.substr(t.indexOf("."), 3)) : t;
}


function enforceNumberValidation(ele) {
    if ($(ele).data('decimal') != null) {
        // found valid rule for decimal
        var decimal = parseInt($(ele).data('decimal')) || 0;
        var val = $(ele).val();
        if (decimal > 0) {
            var splitVal = val.split('.');
            if (splitVal.length == 2 && splitVal[1].length > decimal) {
                // user entered invalid input
                $(ele).val(splitVal[0] + '.' + splitVal[1].substr(0, decimal));
            }
        } else if (decimal == 0) {
            // do not allow decimal place
            var splitVal = val.split('.');
            if (splitVal.length > 1) {
                // user entered invalid input
                $(ele).val(splitVal[0]); // always trim everything after '.'
            }
        }
    }
}