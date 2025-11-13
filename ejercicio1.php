<?php
    #CULMINAR LA LÓGICA PARA OBTENER EL DÍA
    $dia= $_GET['cbxdia'];
    $dia_sel="";
    $prof1="";
    $curso1="";
    $prof2 = "";
    $curso2 = "";
    $hora1 = "";
    $hora2 = "";
     $mod1 = "";
     $mod2 = "";
    switch($dia){
        
        case 1:
             $dia_sel="Lunes";
            $prof1="LUIGI VICTOR COLQUE CARCAUSTO";
             $curso1 = "BACKEND DEVELOPER WEB - TAL";
            $hora1 = "1:30 p.m. - 5:30 p.m.";
             $mod1 = "Presencial";
             break;
        case 2:
            $dia_sel="Martes";
            $prof1="LUIGI VICTOR COLQUE CARCAUSTO";
             $curso1 = "BACKEND DEVELOPER WEB - TAL";
            $hora1 = "1:30 p.m. - 5:30 p.m.";
             $mod1 = "Presencial";
            break;
        case 3:
             $dia_sel = "Miércoles";
        $prof1 = "JULISSA KARINA GONZALES";
        $curso1 = "INGLÉS III";
        $hora1 = "10:15 a.m. - 11:45 p.m.";
        $mod1 = "Virtual";

        $prof2 = "JOSSELYN MAMANI BELLIDO";
        $curso2 = "TÉCNICAS DE LA COMUNICACIÓN";
        $hora2 = "4:30 p.m. - 6:00 p.m.";
        $mod2 = "Virtual";
        break;  
             case 4:
            $dia_sel="Jueves";
            $prof1="JESUS ROMERO VILLANUEVA";
            $curso1="BACKEND DEVELOPER WEB - TEC";
            $hora1 = "1:46 p.m. - 6:00 p.m.";
            $mod1="Presencial";
        break;
        case 5:
            $dia_sel="Viernes";
            break;

    default:
        $dia_sel = "Seleccione un día";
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
    </tr>
    <tr>
       <td><?= $hora1 ?></td>
        <td><?= $prof1 ?></td>
        <td><?= $curso1 ?></td>
        <td><?= $mod1 ?></td>
    </tr>
    
    <?php if ($curso2 != "") { ?>
    <tr>
        <td><?= $hora2 ?></td>
        <td><?= $prof2 ?></td>
        <td><?= $curso2 ?></td>
        <td><?= $mod2 ?></td>
        
     </tr>
    <?php } ?>
    </table>

