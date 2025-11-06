<?php
    #CULMINAR LA LÓGICA PARA OBTENER EL DÍA
    $dia= $_GET['cbxdia'];
    $dia_sel="";
    $prof1="";
    $curso1="";
    switch($dia){
        case 1:
            $dia_sel="Lunes";
        break;
        case 4:
            $dia_sel="Jueves";
            $prof1="Jesús";
            $curso1="BACKEND DEVELOPER WEB - TEC";
        break;
    }
?>
<h1>
    Horario: <?=$dia_sel?>
</h1>
<hr color='red'>
<table border="1">
    <tr>
        <th>Hora</th>
        <th>Docente</th>
        <th>Curso</th>
        <th>Entorno</th>
        <th>Ambiente</th>
    </tr>
    <tr>
        <td></td>
        <td> <?=$prof1?> </td>
        <td> <?=$curso1?> </td>
        <td></td>
        <td></td>
    </tr>
</table>

