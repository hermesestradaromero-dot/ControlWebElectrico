<?php

session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 0) {
  header('location: login.php');
} 
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>COMUNICACION JHL .JSON_v01</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
  <script src="https://kit.fontawesome.com/7e5b2d153f.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="stylo.css" />

  <script defer src="indx.js"></script>

  <style type="text/css">
    .imglapiz {
      width: 20px;
      height: 20px;
    }

    .reloj {

      width: 25px;
      height: 25px;
      margin-left: 12px;
      /*background-color: greenyellow;*/

    }

    .contenedor {
      background: #2d2d2d;
      width: 400px;
      height: 45px;
      border: white 1px solid;
      border-radius: 8px;
      color: white;
      margin: auto;
      padding-left: 10px;
      padding-right: 5px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .contenedor2 {
      background: #111111;
      width: 400px;
      height: 45px;
      border: white 1px solid;
      border-radius: 4px;
      color: white;
      margin: auto;
      padding-left: 10px;
      padding-right: 5px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .contenedor3 {

      width: 430px;
      height: 45px;
      margin: auto;
      padding-left: 10px;
      padding-right: 5px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }


    .switch {
      position: relative;
      display: inline-block;
      width: 60px;
      height: 34px;
    }

    /* Hide default HTML checkbox */
    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #fff;
      -webkit-transition: .2s;
      transition: .2s;
    }

    .slid {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #fff;
      -webkit-transition: .2s;
      transition: .2s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 26px;
      width: 26px;
      left: 4px;
      bottom: 4px;
      background-color: black;
      -webkit-transition: .2s;
      transition: .2s;
    }

    .slid:before {
      position: absolute;
      content: "";
      height: 26px;
      width: 26px;
      left: 4px;
      bottom: 4px;
      background-color: black;
      -webkit-transition: .2s;
      transition: .2s;
    }


    input:checked+.slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    input:checked+.slid {
      background-color: blue;
    }

    input:checked+.slid:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
      background-color: white;

    }

    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }

    .slid.square {
      border-radius: 3px;
    }

    .slid.square:before {
      border-radius: 10%;
    }


    .ventana1 {
      background: #111111;
      width: 50%;
      height: 80%;
      position: fixed;
      top: 50px;
      left: 300px;
    }
  </style>


  <script type="text/javascript">
    /*////////////////////////////////////////////// JSON Vs SQL (THE NAME TEXT) ///////////////////////////////////////*/

    function getCambio() {

      var cambio = $.ajax({ //GUARDAMOS EN UNA VARIABLE EL RESULTADO DE LA CONSULTA AJAX

        url: 'consultaJson.php', //indicamos la ruta donde esta alojada el dato SQL
        dataType: 'JSON', //indicamos que es de tipo texto en formato JSON
        async: false //ponemos el parametro asyn a falso
      }).responseText;

      var objvar = JSON.parse(cambio); // trae toda la base de mysqul variables de etiquetas de texto para los botones

      var bar1 = objvar.variable;
      document.getElementById('texto').innerHTML = bar1;
      var bar2 = objvar.variable_2;
      document.getElementById('texto2').innerHTML = bar2;
      var bar3 = objvar.variable_3;
      document.getElementById('texto3').innerHTML = bar3;
      var bar4 = objvar.variable_4;
      document.getElementById('texto4').innerHTML = bar4;
      var bar5 = objvar.variable_5;
      document.getElementById('texto5').innerHTML = bar5;
      var bar6 = objvar.variable_6;
      document.getElementById('texto6').innerHTML = bar6;

    }

    setInterval(getCambio, 100); //Ejecuta la funcion cada 100 milisegundos

    //----------------------------------Envia datos de texto botones pasivos a Mysqli -----------------------------

    $(function() {

      $('#lapiz1').click(function() {
        var onecambio = prompt("Cambiar el texto entre (5-25) Caracteres");
        var dat = 'cambvar=' + onecambio;

        $.ajax({
          type: 'POST',
          url: 'sustituir.php',
          data: dat
        });
      });

      $('#lapiz2').click(function() {
        var doscambio = prompt("Cambiar el texto entre (5-25) Caracteres");
        var dat2 = 'cambvar2=' + doscambio;

        $.ajax({
          type: 'POST',
          url: 'sustituir.php',
          data: dat2
        });
      });


      $('#lapiz3').click(function() {
        var trescambio = prompt("Cambiar el texto entre (5-25) Caracteres");
        var dat2 = 'cambvar3=' + trescambio;

        $.ajax({
          type: 'POST',
          url: 'sustituir.php',
          data: dat2
        });
      });

      $('#lapiz4').click(function() {
        var cuatrocambio = prompt("Cambiar el texto entre (5-25) Caracteres");
        var dat2 = 'cambvar4=' + cuatrocambio;

        $.ajax({
          type: 'POST',
          url: 'sustituir.php',
          data: dat2
        });
      });

      //----------------------------------Envia datos de texto botones Potencia a Mysqli -----------------------------//


      $('#lapiz5').click(function() {
        var cincocambio = prompt("Cambiar el texto entre (5-25) Caracteres");
        var dat5 = 'cambvar5=' + cincocambio;

        $.ajax({
          type: 'POST',
          url: 'sustituir.php',
          data: dat5
        });
      });

      $('#lapiz6').click(function() {
        var seixcambio = prompt("Cambiar el texto entre (5-25) Caracteres");
        var dat6 = 'cambvar6=' + seixcambio;

        $.ajax({
          type: 'POST',
          url: 'sustituir.php',
          data: dat6
        });
      });

    });
  </script>



  <script type="text/javascript">
    //-------------------------------- JS-Vs-AJAX ------------------------------//

    function getb1() {


      var f = new Date();
      var nanio = f.getFullYear();
      var nnumdia = f.getDay();
      var nmes = f.getMonth() + 1;
      var ndias = f.getDate();
      var nhoras = f.getHours();
      var nminutos = f.getMinutes();
      var nsegundos = f.getSeconds();


      var sql = $.ajax({
        url: 'solicitudSQL.php',
        dataType: 'JSON',
        async: false
      }).responseText;

      var objs = JSON.parse(sql); //los convierte el dato en objeto

      //-----------------------------------------------VARIABLES ACTUADOR_1---------------------------//
      var int_b1 = parseInt(objs.int_b1);
      var out_b1 = parseInt(objs.out_b1);
      var hb1 = parseInt(objs.hb1);
      var h2b1 = parseInt(objs.h2b1);
      var minb1 = parseInt(objs.minb1);
      var min2b1 = parseInt(objs.min2b1);
      var time_b1 = (objs.time_b1);
      var time_b1_a1 = [time_b1[0], time_b1[2], time_b1[4], time_b1[6], time_b1[8], time_b1[10], time_b1[12]];
      var time_b1_a2 = parseInt(time_b1_a1[nnumdia]);
      var time2_b1 = (objs.time2_b1);
      var time2_b1_a1 = [time2_b1[0], time2_b1[2], time2_b1[4], time2_b1[6], time2_b1[8], time2_b1[10], time2_b1[12]];
      var time2_b1_a2 = parseInt(time2_b1_a1[nnumdia]);
      var on_b1 = parseInt(objs.on_b1);
      var on2_b1 = parseInt(objs.on2_b1);
      var off_b1 = parseInt(objs.off_b1);
      var off2_b1 = parseInt(objs.off2_b1);
      //-----------------------------------------------VARIABLES ACTUADOR_2---------------------------//
      var int_b2 = parseInt(objs.int_b2);
      var out_b2 = parseInt(objs.out_b2);
      var hb2 = parseInt(objs.hb2);
      var h2b2 = parseInt(objs.h2b2);
      var minb2 = parseInt(objs.minb2);
      var min2b2 = parseInt(objs.min2b2);
      var time_b2 = (objs.time_b2);
      var time2_b2 = (objs.time2_b2);
      var time_b2_a1 = [time_b2[0], time_b2[2], time_b2[4], time_b2[6], time_b2[8], time_b2[10], time_b2[12]];
      var time2_b2_a1 = [time2_b2[0], time2_b2[2], time2_b2[4], time2_b2[6], time2_b2[8], time2_b2[10], time2_b2[12]];
      var time_b2_a2 = parseInt(time_b2_a1[nnumdia]);
      var time2_b2_a2 = parseInt(time2_b2_a1[nnumdia]);
      var on_b2 = parseInt(objs.on_b2);
      var on2_b2 = parseInt(objs.on2_b2);
      var off_b2 = parseInt(objs.off_b2);
      var off2_b2 = parseInt(objs.off2_b2);

      //-----------------------------------------------VARIABLES ACTUADOR_3---------------------------//
      var int_b3 = parseInt(objs.int_b3);
      var out_b3 = parseInt(objs.out_b3);
      var hb3 = parseInt(objs.hb3);
      var h2b3 = parseInt(objs.h2b3);
      var minb3 = parseInt(objs.minb3);
      var min2b3 = parseInt(objs.min2b3);
      var time_b3 = (objs.time_b3);
      var time2_b3 = (objs.time2_b3);
      var time_b3_a1 = [time_b3[0], time_b3[2], time_b3[4], time_b3[6], time_b3[8], time_b3[10], time_b3[12]];
      var time2_b3_a1 = [time2_b3[0], time2_b3[2], time2_b3[4], time2_b3[6], time2_b3[8], time2_b3[10], time2_b3[12]];
      var time_b3_a2 = parseInt(time_b3_a1[nnumdia]);
      var time2_b3_a2 = parseInt(time2_b3_a1[nnumdia]);
      var on_b3 = parseInt(objs.on_b3);
      var on2_b3 = parseInt(objs.on2_b3);
      var off_b3 = parseInt(objs.off_b3);
      var off2_b3 = parseInt(objs.off2_b3);

      //-----------------------------------------------VARIABLES ACTUADOR_4---------------------------//
      var int_pb1 = parseInt(objs.int_pb1);
      var out_pb1 = parseInt(objs.out_pb1);
      var hpb1 = parseInt(objs.hpb1);
      var h2pb1 = parseInt(objs.h2pb1);
      var minpb1 = parseInt(objs.minpb1);
      var min2pb1 = parseInt(objs.min2pb1);
      var time_pb1 = (objs.time_pb1);
      var time2_pb1 = (objs.time2_pb1);
      var time_pb1_a1 = [time_pb1[0], time_pb1[2], time_pb1[4], time_pb1[6], time_pb1[8], time_pb1[10], time_pb1[12]];
      var time2_pb1_a1 = [time2_pb1[0], time2_pb1[2], time2_pb1[4], time2_pb1[6], time2_pb1[8], time2_pb1[10], time2_pb1[12]];
      var time_pb1_a2 = parseInt(time_pb1_a1[nnumdia]);
      var time2_pb1_a2 = parseInt(time2_pb1_a1[nnumdia]);
      var on_pb1 = parseInt(objs.on_pb1);
      var on2_pb1 = parseInt(objs.on2_pb1);
      var off_pb1 = parseInt(objs.off_pb1);
      var off2_pb1 = parseInt(objs.off2_pb1);

      //-----------------------------------------------VARIABLES ACTUADOR_5---------------------------//

      var int_pb2 = parseInt(objs.int_pb2);
      var out_pb2 = parseInt(objs.out_pb2);
      var hpb2 = parseInt(objs.hpb2);
      var h2pb2 = parseInt(objs.h2pb2);
      var minpb2 = parseInt(objs.minpb2);
      var min2pb2 = parseInt(objs.min2pb2);
      var time_pb2 = (objs.time_pb2);
      var time2_pb2 = (objs.time2_pb2);
      var time_pb2_a1 = [time_pb2[0], time_pb2[2], time_pb2[4], time_pb2[6], time_pb2[8], time_pb2[10], time_pb2[12]];
      var time2_pb2_a1 = [time2_pb2[0], time2_pb2[2], time2_pb2[4], time2_pb2[6], time2_pb2[8], time2_pb2[10], time2_pb2[12]];
      var time_pb2_a2 = parseInt(time_pb2_a1[nnumdia]);
      var time2_pb2_a2 = parseInt(time2_pb2_a1[nnumdia]);
      var on_pb2 = parseInt(objs.on_pb2);
      var on2_pb2 = parseInt(objs.on2_pb2);
      var off_pb2 = parseInt(objs.off_pb2);
      var off2_pb2 = parseInt(objs.off2_pb2);

      //-----------------------------------------------VARIABLES ACTUADOR_6 ---------------------------//
      var int_pb3 = parseInt(objs.int_pb3);
      var out_pb3 = parseInt(objs.out_pb3);
      var hpb3 = parseInt(objs.hpb3);
      var h2pb3 = parseInt(objs.h2pb3);
      var minpb3 = parseInt(objs.minpb3);
      var min2pb3 = parseInt(objs.min2pb3);
      var time_pb3 = (objs.time_pb3);
      var time2_pb3 = (objs.time2_pb3);
      var time_pb3_a1 = [time_pb3[0], time_pb3[2], time_pb3[4], time_pb3[6], time_pb3[8], time_pb3[10], time_pb3[12]];
      var time2_pb3_a1 = [time2_pb3[0], time2_pb3[2], time2_pb3[4], time2_pb3[6], time2_pb3[8], time2_pb3[10], time2_pb3[12]];
      var time_pb3_a2 = parseInt(time_pb3_a1[nnumdia]);
      var time2_pb3_a2 = parseInt(time2_pb3_a1[nnumdia]);
      var on_pb3 = parseInt(objs.on_pb3);
      var on2_pb3 = parseInt(objs.on2_pb3);
      var off_pb3 = parseInt(objs.off_pb3);
      var off2_pb3 = parseInt(objs.off2_pb3);
      var IAC1 = (objs.I_AC_b1);
      var IAC2 = (objs.I_AC_b2);
      var IAC3 = (objs.I_AC_b3);




      //------------------------------ CONTROL TEMPORIZADOR AUTOMATICO PARA ACTUADOR_1 (CTO_1) ------------------------------//

      if (on_b1 == 1 && time_b1_a2 == nnumdia && nhoras == hb1 && nminutos == minb1 && nsegundos <= 5 || on2_b1 == 1 && time2_b1_a2 == nnumdia && nhoras == h2b1 && nminutos == min2b1 && nsegundos <= 5) {
        control = 1;
        var varb1 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'b1/controlAuto.php',
          data: varb1,
        });
      }

      if (off_b1 == 1 && time_b1_a2 == nnumdia && nhoras == hb1 && nminutos == minb1 && nsegundos <= 5 || off2_b1 == 1 && time2_b1_a2 == nnumdia && nhoras == h2b1 && nminutos == min2b1 && nsegundos <= 5 || IAC1 >= 1.98) {
        control = 0;
        var varb1 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'b1/controlAuto.php',
          data: varb1,
        });
      }

      //-------------------------------- CONTROL TEMPORIZADOR AUTOMATICO PARA ACTUADOR_2 (CTO_2) ------------------------------//

      if (on_b2 == 1 && time_b2_a2 == nnumdia && nhoras == hb2 && nminutos == minb2 && nsegundos <= 5 || on2_b2 == 1 && time2_b2_a2 == nnumdia && nhoras == h2b2 && nminutos == min2b2 && nsegundos <= 5) {
        control = 1;
        var varb2 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'b2/controlAuto.php',
          data: varb2,
        });
      }

      if (off_b2 == 1 && time_b2_a2 == nnumdia && nhoras == hb2 && nminutos == minb2 && nsegundos <= 5 || off2_b2 == 1 && time2_b2_a2 == nnumdia && nhoras == h2b2 && nminutos == min2b2 && nsegundos <= 5 || IAC2 >= 1.98) {
        control = 0;
        var varb2 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'b2/controlAuto.php',
          data: varb2,
        });
      }


      //-------------------------------- CONTROL TEMPORIZADOR AUTOMATICO PARA ACTUADOR_3 (CTO_3) ------------------------------//

      if (on_b3 == 1 && time_b3_a2 == nnumdia && nhoras == hb3 && nminutos == minb3 && nsegundos <= 5 || on2_b3 == 1 && time2_b3_a2 == nnumdia && nhoras == h2b3 && nminutos == min2b3 && nsegundos <= 5) {
        control = 1;
        var varb3 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'b3/controlAuto.php',
          data: varb3,
        });
      }

      if (off_b3 == 1 && time_b3_a2 == nnumdia && nhoras == hb3 && nminutos == minb3 && nsegundos <= 5 || off2_b3 == 1 && time2_b3_a2 == nnumdia && nhoras == h2b3 && nminutos == min2b3 && nsegundos <= 5 || IAC3 >= 1.98) {
        control = 0;
        var varb3 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'b3/controlAuto.php',
          data: varb3,
        });
      }



      //-------------------- CONTROL TEMPORIZADOR AUTOMATICO PARA ACTUADOR_4 (CTO_4) ------------------------------//

      if (on_pb1 == 1 && time_pb1_a2 == nnumdia && nhoras == hpb1 && nminutos == minpb1 && nsegundos <= 5 || on2_pb1 == 1 && time2_pb1_a2 == nnumdia && nhoras == h2pb1 && nminutos == min2pb1 && nsegundos <= 5) {
        control = 1;
        var varpb1 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'pb1/controlAuto.php',
          data: varpb1,
        });
      }

      if (off_pb1 == 1 && time_pb1_a2 == nnumdia && nhoras == hpb1 && nminutos == minpb1 && nsegundos <= 5 || off2_pb1 == 1 && time2_pb1_a2 == nnumdia && nhoras == h2pb1 && nminutos == min2pb1 && nsegundos <= 5) {
        control = 0;
        var varpb1 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'pb1/controlAuto.php',
          data: varpb1,
        });
      }


      //------------------------------- CONTROL TEMPORIZADOR AUTOMATICO PARA ACTUADOR_5 (CTO_5) ------------------------------//

      if (on_pb2 == 1 && time_pb2_a2 == nnumdia && nhoras == hpb2 && nminutos == minpb2 && nsegundos <= 5 || on2_pb2 == 1 && time2_pb2_a2 == nnumdia && nhoras == h2pb2 && nminutos == min2pb2 && nsegundos <= 5) {
        control = 1;
        var varpb2 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'pb2/controlAuto.php',
          data: varpb2,
        });
      }

      if (off_pb2 == 1 && time_pb2_a2 == nnumdia && nhoras == hpb2 && nminutos == minpb2 && nsegundos <= 5 || off2_pb2 == 1 && time2_pb2_a2 == nnumdia && nhoras == h2pb2 && nminutos == min2pb2 && nsegundos <= 5) {
        control = 0;
        var varpb2 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'pb2/controlAuto.php',
          data: varpb2,
        });
      }


      //------------------------------- CONTROL TEMPORIZADOR AUTOMATICO PARA ACTUADOR_6 (CTO_6) ------------------------------//

      if (on_pb3 == 1 && time_pb3_a2 == nnumdia && nhoras == hpb3 && nminutos == minpb3 && nsegundos <= 5 || on2_pb3 == 1 && time2_pb3_a2 == nnumdia && nhoras == h2pb3 && nminutos == min2pb3 && nsegundos <= 5) {
        control = 1;
        var varpb3 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'pb3/controlAuto.php',
          data: varpb3,
        });
      }

      if (off_pb3 == 1 && time_pb3_a2 == nnumdia && nhoras == hpb3 && nminutos == minpb3 && nsegundos <= 5 || off2_pb3 == 1 && time2_pb3_a2 == nnumdia && nhoras == h2pb3 && nminutos == min2pb3 && nsegundos <= 5) {
        control = 0;
        var varpb3 = 'control=' + control;
        $.ajax({
          type: 'POST',
          url: 'pb3/controlAuto.php',
          data: varpb3,
        });
      }


      //----------------------------------IMP COLOR A RELOJ CUNDO ESTA PROGRAMADO ALCUADOR_1------------//
      let sum = 0;
      for (let i = 0; i < time_b1_a1.length; i++) {
        sum += parseInt(time_b1_a1[i]);
      }

      let sum2 = 0;
      for (let i = 0; i < time2_b1_a1.length; i++) {
        sum2 += parseInt(time2_b1_a1[i]);
      }

      var coloReloj1 = document.getElementById('reloj1');

      if (sum == 56 && sum2 == 56) {

        coloReloj1.style.backgroundColor = "#2d2d2d";
      } else {
        coloReloj1.style.backgroundColor = "greenyellow";
      }


      //----------------------------------DA COLOR A RELOJ CUNDO ESTA PROGRAMADO ALCUADOR_1------------//
      let sum3 = 0;
      for (let i = 0; i < time_b2_a1.length; i++) {
        sum3 += parseInt(time_b2_a1[i]);
      }

      let sum4 = 0;
      for (let i = 0; i < time2_b2_a1.length; i++) {
        sum4 += parseInt(time2_b2_a1[i]);
      }

      var coloReloj2 = document.getElementById('reloj2');

      if (sum3 == 56 && sum4 == 56) {

        coloReloj2.style.backgroundColor = "#2d2d2d";
      } else {
        coloReloj2.style.backgroundColor = "greenyellow";
      }


      //----------------------------------DA COLOR A RELOJ CUNDO ESTA PROGRAMADO ALCUADOR_3------------//
      let sum5 = 0;
      for (let i = 0; i < time_b3_a1.length; i++) {
        sum5 += parseInt(time_b3_a1[i]);
      }

      let sum6 = 0;
      for (let i = 0; i < time2_b3_a1.length; i++) {
        sum6 += parseInt(time2_b3_a1[i]);
      }

      var coloReloj3 = document.getElementById('reloj3');

      if (sum5 == 56 && sum6 == 56) {

        coloReloj3.style.backgroundColor = "#2d2d2d";
      } else {
        coloReloj3.style.backgroundColor = "greenyellow";
      }


      //----------------------------------DA COLOR A RELOJ CUNDO ESTA PROGRAMADO ALCUADOR_4------------//
      let sum7 = 0;
      for (let i = 0; i < time_pb1_a1.length; i++) {
        sum7 += parseInt(time_pb1_a1[i]);
      }

      let sum8 = 0;
      for (let i = 0; i < time2_pb1_a1.length; i++) {
        sum8 += parseInt(time2_pb1_a1[i]);
      }

      var coloReloj4 = document.getElementById('reloj4');

      if (sum7 == 56 && sum8 == 56) {

        coloReloj4.style.backgroundColor = "#111111";
      } else {
        coloReloj4.style.backgroundColor = "greenyellow";
      }


      //----------------------------------DA COLOR A RELOJ CUNDO ESTA PROGRAMADO ALCUADOR_5------------//
      let sum9 = 0;
      for (let i = 0; i < time_pb2_a1.length; i++) {
        sum9 += parseInt(time_pb2_a1[i]);
      }

      let sum10 = 0;
      for (let i = 0; i < time2_pb2_a1.length; i++) {
        sum10 += parseInt(time2_pb2_a1[i]);
      }

      var coloReloj5 = document.getElementById('reloj5');

      if (sum9 == 56 && sum10 == 56) {

        coloReloj5.style.backgroundColor = "#111111";
      } else {
        coloReloj5.style.backgroundColor = "greenyellow";
      }


      //----------------------------------DA COLOR A RELOJ CUNDO ESTA PROGRAMADO ALCUADOR_6------------//
      let sum11 = 0;
      for (let i = 0; i < time_pb3_a1.length; i++) {
        sum11 += parseInt(time_pb3_a1[i]);
      }

      let sum12 = 0;
      for (let i = 0; i < time2_pb3_a1.length; i++) {
        sum12 += parseInt(time2_pb3_a1[i]);
      }

      var coloReloj6 = document.getElementById('reloj6');

      if (sum11 == 56 && sum12 == 56) {

        coloReloj6.style.backgroundColor = "#111111";
      } else {
        coloReloj6.style.backgroundColor = "greenyellow";
      }

      //----------- PRUEBAS RELOJ -----------//

      //var relojDig = `${nanio}-${nmes}-${ndias} ${nhoras}:${nminutos}:${nsegundos}`;
      //document.getElementById('titulo8').innerHTML = relojDig;

      //--------- BUSCA EL ESTADO CHECKED DE LOS BOTONES EN LA BASE SQL Y LOS ACTUALIZA EN TIEMPO REAL ---------------//

      if (out_b1 == 1) {
        $('#send').prop("checked", true);
      } else {
        $('#send').prop("checked", false);
      };

      if (out_b2 == 1) {
        $('#send2').prop("checked", true);
      } else {
        $('#send2').prop("checked", false);
      };

      if (out_b3 == 1) {
        $('#send3').prop("checked", true);
      } else {
        $('#send3').prop("checked", false);
      };

      if (out_pb1 == 1) {
        $('#send4').prop("checked", true);
      } else {
        $('#send4').prop("checked", false);
      };

      if (out_pb2 == 1) {
        $('#send5').prop("checked", true);
      } else {
        $('#send5').prop("checked", false);
      };

      if (out_pb3 == 1) {
        $('#send6').prop("checked", true);
      } else {
        $('#send6').prop("checked", false);
      };

      //------------------CAMBIA EL COLOR DE BOTONES Y TEXTO CON ESTADO ON/OFF DE LOS ACTUADORES ----------------//

      var colorbutton = document.getElementById('slider');
      if (int_b1 == 1) {
        colorbutton.style.backgroundColor = "#6acbfa";
      } else {
        colorbutton.style.backgroundColor = "#ffffff";
      }

      var colorbutton2 = document.getElementById('slider2');
      if (int_b2 == 1) {
        colorbutton2.style.backgroundColor = "#6acbfa";
      } else {
        colorbutton2.style.backgroundColor = "#ffffff";
      }

      var colorbutton3 = document.getElementById('slider3');
      if (int_b3 == 1) {
        colorbutton3.style.backgroundColor = "#6acbfa";
      } else {
        colorbutton3.style.backgroundColor = "#ffffff";
      }

      var colorbutton4 = document.getElementById('texto4');
      if (int_pb1 == 1) {
        colorbutton4.style.color = "yellow";
      } else {
        colorbutton4.style.color = "#555555";
      }

      var colorbutton5 = document.getElementById('texto5');
      if (int_pb2 == 1) {
        colorbutton5.style.color = "yellow";
      } else {
        colorbutton5.style.color = "#555555";
      }

      var colorbutton6 = document.getElementById('texto6');
      if (int_pb3 == 1) {
        colorbutton6.style.color = "yellow";
      } else {
        colorbutton6.style.color = "#555555";
      }

    }
    setInterval(getb1, 100);

    //----------------------------------------- CONTROL CON CLICK DE ACTUADORES -----------------------------------//

    $(document).ready(function() {

      $('[type="checkbox"]').click(function() {

        if ($('#send').is(':checked')) {
          checkbox1 = 1;
        } else {
          checkbox1 = 0;
        }

        if ($('#send2').is(':checked')) {
          checkbox2 = 1;
        } else {
          checkbox2 = 0;
        }

        if ($('#send3').is(':checked')) {
          checkbox3 = 1;
        } else {
          checkbox3 = 0;
        }

        if ($('#send4').is(':checked')) {
          checkbox4 = 1;
        } else {
          checkbox4 = 0;
        }

        if ($('#send5').is(':checked')) {
          checkbox5 = 1;
        } else {
          checkbox5 = 0;
        }

        if ($('#send6').is(':checked')) {
          checkbox6 = 1;
        } else {
          checkbox6 = 0;
        }

        var datos = 'var1=' + checkbox1 + '&var2=' + checkbox2 + '&var3=' + checkbox3 + '&var4=' + checkbox4 + '&var5=' + checkbox5 + '&var6=' + checkbox6;

        $.ajax({
          type: 'POST',
          url: 'controlCheck.php',
          data: datos,
        });
      });
    });
  </script>

</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="#" class="logo nav-link">Usuario: <?= $_SESSION['roles'][2] ?></a>
      <button class="nav-toggle" aria-label="Abrir menu">
        <i class="fas fa-bars"></i>
      </button>
      <ul class="nav-menu">
        <li class="nav-menu-item">
          <a href="#" class="nav-menu-link nav-link"><?= $_SESSION['roles'][11] ?></a>
        </li>
        <li class="nav-menu-item">
          <a href="salir.php" class="nav-menu-link nav-link">Salir</a>
        </li>
      </ul>
    </nav>
  </header>
  <br></br>



  <div class="row p-1">

    <h1 class="text-center">Elementos Pasivos</h1>

    <div class="contenedor">
      <div><img id="lapiz1" class="imglapiz" src="lapiz.png"><a href="reloj1.php" target="_blank"><img id="reloj1" class="reloj" src="reloj.png"></a></div>
      <h6 id="texto"></h6>
      <div><label class="switch"><input type="checkbox" value="" id="send" /><span id="slider" class="slider round"></span></label>
      </div>
    </div>

    <div class="contenedor">
      <div><img id="lapiz2" class="imglapiz" src="lapiz.png"><a href="reloj2.php" target="_blank"><img id="reloj2" class="reloj" src="reloj.png"></a></div>
      <h6 id="texto2"></h6>
      <div><label class="switch"><input type="checkbox" value="" id="send2" /><span id="slider2" class="slider round"></span></label>
      </div>
    </div>

    <div class="contenedor">
      <div><img id="lapiz3" class="imglapiz" src="lapiz.png"><a href="reloj3.php" target="_blank"><img id="reloj3" class="reloj" src="reloj.png"></a></div>
      <h6 id="texto3"></h6>
      <div><label class="switch"><input type="checkbox" value="" id="send3" /><span id="slider3" class="slider round"></span></label>
      </div>
    </div>


    <h1 class="text-center">Equipos de Potencia</h1>

    <div class="contenedor2">
      <div><img id="lapiz4" class="imglapiz" src="lapiz.png"><a href="reloj4.php" target="_blank"><img id="reloj4" class="reloj" src="reloj.png"></a></div>
      <h6 id="texto4"></h6>
      <div><label class="switch"><input type="checkbox" value="" id="send4" /><span id="slider4" class="slid square"></span></label>
      </div>
    </div>

    <div class="contenedor2">
      <div><img id="lapiz5" class="imglapiz" src="lapiz.png"><a href="reloj5.php" target="_blank"><img id="reloj5" class="reloj" src="reloj.png"></a></div>
      <h6 id="texto5"></h6>
      <div><label class="switch"><input type="checkbox" value="" id="send5" /><span id="slider5" class="slid square"></span></label>
      </div>
    </div>

    <div class="contenedor2">
      <div><img id="lapiz6" class="imglapiz" src="lapiz.png"><a href="reloj6.php" target="_blank"><img id="reloj6" class="reloj" src="reloj.png"></a></div>
      <h6 id="texto6"></h6>
      <div><label class="switch"><input type="checkbox" value="" id="send6" /><span id="slider6" class="slid square"></span></label>
      </div>
    </div>
  </div>
  <br></br>



  </body>


</html>