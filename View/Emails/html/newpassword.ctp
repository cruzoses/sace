<?php
    $message = "";
    $message .= "<html>";
    $message .= "<head>";
    $message .= "<link rel='stylesheet' type='text/css' href='/css/components/bootstrap/css/bootstrap.min.css'/>";
    $message .= "<link rel='stylesheet' type='text/css' href='/css/components/adminlte/css/AdminLTE.min.css'/>";
    $message .= "</head>";    
    $message .= "<div class='box box-info box-solid'>";
    $message .= "<div class='box-header with-border'>";
    $message .= "<h3 class='box-title'><i class='fa fa-cogs'></i>&nbsp;Solicitud de Cambio de Contraseña</h3>";
    $message .= "</div>";
    $message .= "<div class='box-body table-responsive no-padding'>";
    $message .= "<table class='table table-bordered table-hover table-condensed'>";
    $message .= "<tbody>";
    $message .= "<tr>";
    $message .= "<td>";
    $message .= "<h3>Nueva Contraseña : $new_password </h3></br>";
    $message .= "<br/><br/>Atentamente";
    $message .= "<br/><br/> Soporte U.P.T.B.A.L";
    $message .= "</td>";
    $message .= "</tr>";					
    $message .= "</tbody>";
    $message .= "</table>";
    $message .= "</div>";
    $message .= "</div>";
    $message .= "</html>";
    
    echo $message;
