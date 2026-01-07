<?php

session_start();

if (!isset($_SESSION['rol'])) {
    header('location: login.php');
} else {
    if ($_SESSION['rol'] != 0) {
        header('location: login.php');
    }
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>COMUNICACION JHL .JSON_v01/CONTRO DE TIEMPOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/7e5b2d153f.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="stylo.css" />
    <script defer src="indx.js"></script>

    <script language="javascript" type="text/javascript">
        function closed() {
            window.open('', '_parent', '');
            window.close();
        }
    </script>

 
    <style type="text/css">


.cajaParametros {

width:155px;
height: 70px;
padding: 10px;
position : fixed;
background:yellow;
font-size: 1px;
border: beige 1px solid;
box-shadow: 0 10px 15px rgb(0, 0, 0, .2);

}

        .contenedor {
            background: #fff;
            width: 230px;
            height: 55px;
            border: white 1px solid;
            border-radius: 4px;
            color: white;
            margin: auto;
            padding-left: 5px;
            padding-right: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .contenedor2 {
            background: #fff;
            width: 240px;
            height: 55px;
            border: white 1px solid;
            box-shadow: 0 5px 25px rgb(0, 0, 0, .2);
            color: black;
            margin: auto;
            padding-left: 25px;
            padding-right: 25px;
            display: flex;
            align-items: center;
            justify-content: space-around;
        }

        .contenedor3 {
            background: #fff;
            width: 240px;
            height: 55px;
            border: white 1px solid;
            color: black;
            margin: auto;
            padding-left: 0px;
            padding-right: 0px;
            display: flex;
            align-items: center;
            justify-content: space-around;
        }



        .box select {

            background: #111;
            color: #fff;
            padding: 10px;
            border: none;
            font-size: 20px;
            box-shadow: 0 5px 25px rgb(0, 0, 0, .2);
            outline: namespace;
        }

        input[type="text"] {

            font-size: 25px;
            width: 50px;
            height: 40px;
            padding: 1px;
            border: none;

        }

        .mintr {
            text-align: right;
        }

        .punt {
            color: #000;
            font-size: 25px;

        }
    </style>


<script type="text/javascript">
        function getCam() {

            var cambio = $.ajax({
                url: 'consultaJson.php',
                dataType: 'JSON',
                async: false
            }).responseText;

            var objvar = JSON.parse(cambio);
            var bar = objvar.variable;
            document.getElementById('titulo').innerHTML = bar;

        }
        setInterval(getCam, 500);
    </script>


    <script type="text/javascript">
        function getProp() {

            var baseSql = $.ajax({

                url: 'solicitudSQL.php',
                dataType: 'JSON',
                async: false
            }).responseText;

            var objeto = JSON.parse(baseSql);
            var time_p = (objeto.time_b1);
            var time2_p = (objeto.time2_b1);
            var on_b1 = parseInt(objeto.on_b1);
            var on2_b1 = parseInt(objeto.on2_b1);
            var off_b1 = parseInt(objeto.off_b1);
            var off2_b1 = parseInt(objeto.off2_b1);
            var hb1 = (objeto.hb1);
            var h2b1 = (objeto.h2b1);
            var minb1 = (objeto.minb1);
            var min2b1 = (objeto.min2b1);
            var I_AC = (objeto.I_AC_b1);
            var tempb1 = (objeto.temp_b1);

            document.getElementById('intensidad').innerHTML = I_AC;
            document.getElementById('temperatura').innerHTML = tempb1;
            ///////////////////////////// DISPLAY RELOJ AM/PM GRUPO_1 //////////////////////////////
            

            document.getElementById("mnuto").value = minb1;
            if (hb1 >= 12) {
                var franja = "PM";
            } else {
                var franja = "AM";
            }
            document.getElementById("franja").value = franja;

            if (hb1 >= 13) {
                var hba = hb1 - 12;
                document.getElementById("hra").value = hba;
                document.getElementById("franja").value = franja;
            } else {
                document.getElementById("hra").value = hb1;
            }

            ///////////////////////////// DISPLAY RELOJ AM/PM GRUPO_2 //////////////////////////////
            document.getElementById("mnuto2").value = min2b1;

            if (h2b1 >= 12) {
                var franja2 = "PM";
            } else {
                var franja2 = "AM";
            }

            document.getElementById("franja2").value = franja2;

            if (h2b1 >= 13) {
                var hbb = h2b1 - 12;
                document.getElementById("h2ra").value = hbb;
                document.getElementById("franja2").value = franja2;
            } else {
                document.getElementById("h2ra").value = h2b1;
            }


            ////////////////////////// ACTUALIZA POCISION DE LOS BOTONES PRENDIDO/APAGADO GRUPO_1 ///////////

            if (on_b1 == 1) {
                $('#on_b1').prop("checked", true);
            };
            if (off_b1 == 1) {
                $('#off_b1').prop("checked", true);
            };

            ////////////////////////// ACTUALIZA POCISION DE LOS BOTONES PRENDIDO/APAGADO GRUPO_2 ///////////

            if (on2_b1 == 1) {
                $('#on2_b1').prop("checked", true);
            };
            if (off2_b1 == 1) {
                $('#off2_b1').prop("checked", true);
            };

            /////////////////////////////////////////ACTUALIZA ESTADO BOTONES DE SEMANA_1//////////////////

            if (parseInt(time_p[0]) == 0) {
                $('#domingo').prop("checked", true);
            } else {
                $('#domingo').prop("checked", false);
            };
            if (parseInt(time_p[2]) == 1) {
                $('#lunes').prop("checked", true);
            } else {
                $('#lunes').prop("checked", false);
            };
            if (parseInt(time_p[4]) == 2) {
                $('#martes').prop("checked", true);
            } else {
                $('#martes').prop("checked", false);
            };
            if (parseInt(time_p[6]) == 3) {
                $('#miercoles').prop("checked", true);
            } else {
                $('#miercoles').prop("checked", false);
            };
            if (parseInt(time_p[8]) == 4) {
                $('#jueves').prop("checked", true);
            } else {
                $('#jueves').prop("checked", false);
            };
            if (parseInt(time_p[10]) == 5) {
                $('#viernes').prop("checked", true);
            } else {
                $('#viernes').prop("checked", false);
            };
            if (parseInt(time_p[12]) == 6) {
                $('#sabado').prop("checked", true);
            } else {
                $('#sabado').prop("checked", false);
            };

            ///////////////////////////////////////// ACTUALIZA ESTADO BOTONES DE SEMANA_2//////////////////

            if (parseInt(time2_p[0]) == 0) {
                $('#domingo2').prop("checked", true);
            } else {
                $('#domingo2').prop("checked", false);
            };
            if (parseInt(time2_p[2]) == 1) {
                $('#lunes2').prop("checked", true);
            } else {
                $('#lunes2').prop("checked", false);
            };
            if (parseInt(time2_p[4]) == 2) {
                $('#martes2').prop("checked", true);
            } else {
                $('#martes2').prop("checked", false);
            };
            if (parseInt(time2_p[6]) == 3) {
                $('#miercoles2').prop("checked", true);
            } else {
                $('#miercoles2').prop("checked", false);
            };
            if (parseInt(time2_p[8]) == 4) {
                $('#jueves2').prop("checked", true);
            } else {
                $('#jueves2').prop("checked", false);
            };
            if (parseInt(time2_p[10]) == 5) {
                $('#viernes2').prop("checked", true);
            } else {
                $('#viernes2').prop("checked", false);
            };
            if (parseInt(time2_p[12]) == 6) {
                $('#sabado2').prop("checked", true);
            } else {
                $('#sabado2').prop("checked", false);
            };


        }

        setInterval(getProp, 200);

        /////////////////////////////////////////////////////////////////////////////////////



        $(document).ready(function() {

            $('#envioDhm1').click(function() {

                var hora1 = $("#hora1").val();
                var minuto1 = $("#minuto1").val();

                var datos = '&hora1=' + hora1 + '&minuto1=' + minuto1;

                $.ajax({
                    type: 'POST',
                    url: 'b1/controlHora.php',
                    data: datos,

                });
            });


            $('#envioDhm2').click(function() {



                var hora2 = $("#hora2").val();
                var minuto2 = $("#minuto2").val();


                var datos = '&hora2=' + hora2 + '&minuto2=' + minuto2;

                $.ajax({
                    type: 'POST',
                    url: 'b1/controlHora2.php',
                    data: datos,

                });
            });




            $('[type="radio"]').click(function() {

                if ($('#on_b1').is(':checked')) {
                    onb1 = 1;
                } else {
                    onb1 = 0;
                }
                if ($('#off_b1').is(':checked')) {
                    offb1 = 1;
                } else {
                    offb1 = 0;
                }
                if ($('#on2_b1').is(':checked')) {
                    on2b1 = 1;
                } else {
                    on2b1 = 0;
                }
                if ($('#off2_b1').is(':checked')) {
                    off2b1 = 1;
                } else {
                    off2b1 = 0;
                }

                var datos = 'on_b1=' + onb1 + '&off_b1=' + offb1 + '&on2_b1=' + on2b1 + '&off2_b1=' + off2b1;

                $.ajax({
                    type: 'POST',
                    url: 'b1/controlTime.php',
                    data: datos,
                });
            });

            $('[type="checkbox"]').click(function() {
                if ($('#domingo').is(':checked')) {
                    dom = 0;
                } else {
                    dom = 8;
                }
                if ($('#lunes').is(':checked')) {
                    lun = 1;
                } else {
                    lun = 8;
                }
                if ($('#martes').is(':checked')) {
                    mar = 2;
                } else {
                    mar = 8;
                }
                if ($('#miercoles').is(':checked')) {
                    mie = 3;
                } else {
                    mie = 8;
                }
                if ($('#jueves').is(':checked')) {
                    jue = 4;
                } else {
                    jue = 8;
                }
                if ($('#viernes').is(':checked')) {
                    vie = 5;
                } else {
                    vie = 8;
                }
                if ($('#sabado').is(':checked')) {
                    sab = 6;
                } else {
                    sab = 8;
                }

                /////////////////////////////////////////////////////GRUPO#2///////////////////// 

                if ($('#domingo2').is(':checked')) {
                    dom2 = 0;
                } else {
                    dom2 = 8;
                }
                if ($('#lunes2').is(':checked')) {
                    lun2 = 1;
                } else {
                    lun2 = 8;
                }
                if ($('#martes2').is(':checked')) {
                    mar2 = 2;
                } else {
                    mar2 = 8;
                }
                if ($('#miercoles2').is(':checked')) {
                    mie2 = 3;
                } else {
                    mie2 = 8;
                }
                if ($('#jueves2').is(':checked')) {
                    jue2 = 4;
                } else {
                    jue2 = 8;
                }
                if ($('#viernes2').is(':checked')) {
                    vie2 = 5;
                } else {
                    vie2 = 8;
                }
                if ($('#sabado2').is(':checked')) {
                    sab2 = 6;
                } else {
                    sab2 = 8;
                }

                var sem = [dom, lun, mar, mie, jue, vie, sab];
                var sem2 = [dom2, lun2, mar2, mie2, jue2, vie2, sab2];
                var datos = 'time_b1=' + sem + '&time2_b1=' + sem2;

                $.ajax({
                    type: 'POST',
                    url: 'b1/controlSemana.php',
                    data: datos,
                });
            });
        });
    </script>

</head>

<body>
    <header class="header">

        <nav class="nav">
            <a href="javascript:closed();" class="logo nav-link"><span id="titulo"></span></a>
            <button class="nav-toggle" aria-label="Abrir menu">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-menu">
                <li class="nav-menu-item">
                    <a href="#" class="nav-menu-link nav-link"><?= $_SESSION['roles'][11] ?></a>
                </li>
                <li class="nav-menu-item">
                    <a href="javascript:closed();" class="nav-menu-link nav-link">CLOSE</a>
                </li>
            </ul>
        </nav>
    </header>

    <div class="cajaParametros">
    <h6><i>Corriente </i><b><span id="intensidad"></b></span> A</h6>
    <h6><i>Temp </i><b><span id="temperatura"></b></span> °C</h6>
    </div>
    <br>

    
    <div class="text-center">CONTROL AUTÓMATA TIEMPOS DE ENCENDIDO Y APAGADO EQUIPOS</div>
    
    <br></br>

    <div class="container">
        <div class="d-flex flex-row">

            <div class="col-9">
                <div class="contenedor2">
                    <div class="box1">
                        <input type="text" class="mintr" id="hra" name="hra" readonly="readonly"><br>
                    </div>
                    <div class="punt">:</div>
                    <div class="box1">
                        <input type="text" id="mnuto" name="mnuto" readonly="readonly">
                    </div>
                    <div class="box1">
                        <input type="text" id="franja" name="franja" readonly="readonly">
                    </div>
                </div>

                <div class="contenedor3">
                    <input type="radio" class="btn-check" name="options-outlined" id="on_b1" autocomplete="off">
                    <label class="btn btn-outline-success" for="on_b1">Prender</label>
                    <input type="radio" class="btn-check" name="options-outlined" id="off_b1" autocomplete="off">
                    <label class="btn btn-outline-danger" for="off_b1">Apagar</label>
                </div>
                <br></br>

                <div class="contenedor">
                    <div class="box">
                        <select name="hora1" id="hora1">
                            <option selected value="00">HORA</option>
                            <option>00</option>
                            <option>01</option>
                            <option>02</option>
                            <option>03</option>
                            <option>04</option>
                            <option>05</option>
                            <option>06</option>
                            <option>07</option>
                            <option>08</option>
                            <option>09</option>
                            <option>10</option>
                            <option>11</option>
                            <option>12</option>
                            <option>13</option>
                            <option>14</option>
                            <option>15</option>
                            <option>16</option>
                            <option>17</option>
                            <option>18</option>
                            <option>19</option>
                            <option>20</option>
                            <option>21</option>
                            <option>22</option>
                            <option>23</option>
                        </select>

                    </div>

                    <div class="punt">:</div>

                    <div class="box">
                        <select id="minuto1" name="minuto1">
                            <option selected value="00">MINUTO</option>
                            <option>00</option>
                            <option>01</option>
                            <option>02</option>
                            <option>03</option>
                            <option>04</option>
                            <option>05</option>
                            <option>06</option>
                            <option>07</option>
                            <option>08</option>
                            <option>09</option>
                            <option>10</option>
                            <option>11</option>
                            <option>12</option>
                            <option>13</option>
                            <option>14</option>
                            <option>15</option>
                            <option>16</option>
                            <option>17</option>
                            <option>18</option>
                            <option>19</option>
                            <option>20</option>
                            <option>21</option>
                            <option>22</option>
                            <option>23</option>
                            <option>24</option>
                            <option>25</option>
                            <option>26</option>
                            <option>27</option>
                            <option>28</option>
                            <option>29</option>
                            <option>30</option>
                            <option>31</option>
                            <option>32</option>
                            <option>33</option>
                            <option>34</option>
                            <option>35</option>
                            <option>36</option>
                            <option>37</option>
                            <option>38</option>
                            <option>39</option>
                            <option>40</option>
                            <option>41</option>
                            <option>42</option>
                            <option>43</option>
                            <option>44</option>
                            <option>45</option>
                            <option>46</option>
                            <option>47</option>
                            <option>48</option>
                            <option>49</option>
                            <option>40</option>
                            <option>41</option>
                            <option>42</option>
                            <option>43</option>
                            <option>44</option>
                            <option>45</option>
                            <option>46</option>
                            <option>47</option>
                            <option>48</option>
                            <option>49</option>
                            <option>50</option>
                            <option>51</option>
                            <option>52</option>
                            <option>53</option>
                            <option>54</option>
                            <option>55</option>
                            <option>56</option>
                            <option>57</option>
                            <option>58</option>
                            <option>59</option>
                        </select>
                    </div>

                </div>

                <div class="contenedor3">
                    <button type="submit" class="btn btn-secondary" id="envioDhm1" name="submit">PROGRAMA ON/OFF</button>
                </div>

            </div>

            <div class="col-3">

                <div class=" form-check">
                    <input type="checkbox" class="btn-check" id="domingo">
                    <label class="btn btn-outline-primary" for="domingo">Dom</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="lunes">
                    <label class="btn btn-outline-primary" for="lunes">Lun</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="martes">
                    <label class="btn btn-outline-primary" for="martes">Mar</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="miercoles">
                    <label class="btn btn-outline-primary" for="miercoles">Mie</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="jueves">
                    <label class="btn btn-outline-primary" for="jueves">Jue</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="viernes">
                    <label class="btn btn-outline-primary" for="viernes">Vie</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="sabado">
                    <label class="btn btn-outline-primary" for="sabado">Sab</label>
                </div>

            </div>
        </div>
    </div>
    <br></br>
    <br></br>


    <div class="container">
        <div class="d-flex flex-row">

            <div class="col-9">
                <div class="contenedor2">
                    <div class="box1">
                        <input type="text" class="mintr" id="h2ra" name="h2ra" readonly="readonly"><br>
                    </div>
                    <div class="punt">:</div>
                    <div class="box1">
                        <input type="text" id="mnuto2" name="mnuto2" readonly="readonly">
                    </div>
                    <div class="box1">
                        <input type="text" id="franja2" name="franja2" readonly="readonly">
                    </div>
                </div>

                <div class="contenedor3">
                    <input type="radio" class="btn-check" name="options-outlined2" id="on2_b1" autocomplete="off">
                    <label class="btn btn-outline-success" for="on2_b1">Prender</label>
                    <input type="radio" class="btn-check" name="options-outlined2" id="off2_b1" autocomplete="off">
                    <label class="btn btn-outline-danger" for="off2_b1">Apagar</label>
                </div>
                <br></br>

                <div class="contenedor">
                    <div class="box">
                        <select id="hora2" name="hora2">
                            <option selected value="00">HORA</option>
                            <option>00</option>
                            <option>01</option>
                            <option>02</option>
                            <option>03</option>
                            <option>04</option>
                            <option>05</option>
                            <option>06</option>
                            <option>07</option>
                            <option>08</option>
                            <option>09</option>
                            <option>10</option>
                            <option>11</option>
                            <option>12</option>
                            <option>13</option>
                            <option>14</option>
                            <option>15</option>
                            <option>16</option>
                            <option>17</option>
                            <option>18</option>
                            <option>19</option>
                            <option>20</option>
                            <option>21</option>
                            <option>22</option>
                            <option>23</option>
                        </select>

                    </div>

                    <div class="punt">:</div>

                    <div class="box">
                        <select id="minuto2" name="minuto2">
                            <option selected value="00">MINUTO</option>
                            <option>00</option>
                            <option>01</option>
                            <option>02</option>
                            <option>03</option>
                            <option>04</option>
                            <option>05</option>
                            <option>06</option>
                            <option>07</option>
                            <option>08</option>
                            <option>09</option>
                            <option>10</option>
                            <option>11</option>
                            <option>12</option>
                            <option>13</option>
                            <option>14</option>
                            <option>15</option>
                            <option>16</option>
                            <option>17</option>
                            <option>18</option>
                            <option>19</option>
                            <option>20</option>
                            <option>21</option>
                            <option>22</option>
                            <option>23</option>
                            <option>24</option>
                            <option>25</option>
                            <option>26</option>
                            <option>27</option>
                            <option>28</option>
                            <option>29</option>
                            <option>30</option>
                            <option>31</option>
                            <option>32</option>
                            <option>33</option>
                            <option>34</option>
                            <option>35</option>
                            <option>36</option>
                            <option>37</option>
                            <option>38</option>
                            <option>39</option>
                            <option>40</option>
                            <option>41</option>
                            <option>42</option>
                            <option>43</option>
                            <option>44</option>
                            <option>45</option>
                            <option>46</option>
                            <option>47</option>
                            <option>48</option>
                            <option>49</option>
                            <option>40</option>
                            <option>41</option>
                            <option>42</option>
                            <option>43</option>
                            <option>44</option>
                            <option>45</option>
                            <option>46</option>
                            <option>47</option>
                            <option>48</option>
                            <option>49</option>
                            <option>50</option>
                            <option>51</option>
                            <option>52</option>
                            <option>53</option>
                            <option>54</option>
                            <option>55</option>
                            <option>56</option>
                            <option>57</option>
                            <option>58</option>
                            <option>59</option>
                        </select>
                    </div>

                </div>

                <div class="contenedor3">
                    <button type="submit" class="btn btn-secondary" id="envioDhm2" name="submit">PROGRAMA ON/OFF</button>
                </div>

            </div>

            <div class="col-3">

                <div class=" form-check">
                    <input type="checkbox" class="btn-check" id="domingo2">
                    <label class="btn btn-outline-primary" for="domingo2">Dom</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="lunes2">
                    <label class="btn btn-outline-primary" for="lunes2">Lun</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="martes2">
                    <label class="btn btn-outline-primary" for="martes2">Mar</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="miercoles2">
                    <label class="btn btn-outline-primary" for="miercoles2">Mie</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="jueves2">
                    <label class="btn btn-outline-primary" for="jueves2">Jue</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="viernes2">
                    <label class="btn btn-outline-primary" for="viernes2">Vie</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="btn-check" id="sabado2">
                    <label class="btn btn-outline-primary" for="sabado2">Sab</label>
                </div>

            </div>
        </div>
    </div>


</body>

</html>