<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    @page {
        margin: 200px 25px 140px 25px; /* top, right, bottom, left */
        font-size: 8px;
        font-family: Arial, Helvetica, sans-serif;
    }
    header {
        position: fixed;
        top: -158px;
        left: 0;
        right: 0;
        text-align: center;

    }
    table, tr, td,th
    {
        border: 1px solid #000;      /* línea negra simple en todas las celdas */
        padding: 0;                  /* sin espacio interno */
        margin: 0;
    }

    .sin-borde
    {
        border: none !important;     
        padding: 0;                 
        margin: 0;  
    }


    footer {
        position: fixed;
        bottom: -40px;
        left: 0;
        right: 0;
        height: 30px;

        text-align: center;
        font-size: 8px;
        font-family: Arial, Helvetica, sans-serif;
        line-height: 15px;
    }
    .cabecera
    {
        background-color: #0047a9;
        color: white;

    }
    .subcabecera
    {
        background-color: lightgray;
        color: black;

    }

        table.firma {
      border-collapse: collapse;
      border-spacing: 0;
      width: 100%;
      text-align: center;
    }
    table.firma td {
      border: none;
      padding: 20px 0 5px 0; /* espacio para la línea */
    }
    /* Línea de firma en medio de los dos renglones */
    table.firma tr.linea td {
      border-top: 1px solid #000;
    }
    .peque
    {
        font-size: 5px;
    }
    </style>
</head>
<body>


<header>
<table width="100%" border="1" cellpading="0" cellspacing="0" >
    <tr >
        <th  style="height: 40px;"  width="8%" align="center">
            <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('images/cecyteg.png'))) }}" alt="Logo" style="width:35px;">

        </th>
        <th width="85%" align="center">REGISTRO DE HORAS PRÁCTICA EN LABORATORIOS, TALLERES Y CENTROS DE CÓMPUTO</th>
        <th  width="7%" align="center">
            CÓDIGO: <br>
            FO236-004/D
        </th>
    </tr>
</table>
<div align="left">

<table width="100%" class="sin-borde" >
    <tr class="sin-borde">
        <td width="80%"  class="sin-borde">Unidad<br> Académica: <u>Pénjamo</u></td>
        <td  class="sin-borde">
            <table width="100px"  class="sin-borde">
                <tr  class="sin-borde">
                    <td  align="right" class="sin-borde">Laboratorio: </td>
                    <td ></td>
                </tr>
                    
                <tr>
                    <td  align="right" class="sin-borde">Taller: </td>
                    <td></td>
                </tr>
                <tr>
                    <td  align="right" class="sin-borde">Centro de cómputo</td>
                    <td>X</td>
                </tr>
            
            </table>

        </td>
    </tr>
</table>


<table class="sin-borde" border="0" cellpadding="0" cellspacing="0" width="100%">
    <tr  class="sin-borde"  >
        <th colspan="3"  class="sin-borde" height="30px" class="sin-borde"></th>
        <th colspan="4"   class="cabecera"> Para llenado exclusivo de Tallerista, Laboratorista y/o docente</th>
        <th colspan="9"  class="sin-borde"></th>
    </tr>
    <tr class="cabecera">
        <th width="2%" rowspan="2" style="height: 40px;" align="center">No.</th>
        <th width="4%" rowspan="2" align="center">Fecha</th>
        <th width="17%" rowspan="2" align="center">Nombre del usuario</th>
        <th width="6%" rowspan="2" align="center">Semestre</th>
        <th width="6%" rowspan="2" align="center">Grupo</th>
        <th width="7%" rowspan="2" align="center">Carrera</th>
        <th width="7%" rowspan="2" align="center">
            UAC, Asignatura, Módulo o Submódulo
        </th>

        <th colspan="4" align="center">Tipo de usuario</th>

        <th width="16%" rowspan="2" align="center">
            Actividad o nombre de la práctica
        </th>
        <th width="5%" rowspan="2" align="center">Hora de entrada</th>
        <th width="5%" rowspan="2" align="center">Hora de salida</th>
        <th width="5%" rowspan="2" align="center">No. Equipo de Cómputo</th>
        <th width="9%" rowspan="2" align="center">Observaciones</th>
    </tr>

    <tr>
        <th width="3%" class="peque" align="center">ESTUDIAN<br>TE</th>
        <th width="3%" class="peque" align="center">DOCENTE</th>
        <th width="3%" class="peque" align="center">ADMVO</th>
        <th width="3%" class="peque" align="center">EXTERNO</th>
    </tr>
</table>
</div>
</header>

<footer>
<table class="sin-borde" style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 9px;">
    <tr class="sin-borde">
        <!-- ELABORÓ -->
        <td class="sin-borde" style="width: 50%; text-align: center; vertical-align: top; padding: 0 20px;">
            <div style="font-weight: bold; margin-bottom: 38px;">
                ELABORÓ
                       
            </div>
            <div>Juan José Gallardo Mendoza</div>
            <div style="border-top: 1px solid #000; width: 70%; margin: 0 auto 4px auto;">
        
            </div>

            <div style="font-size: 8px;">
                Nombre y firma<br>
                Encargado (a) de Laboratorio, taller o<br>
                centro de cómputo
            </div>
        </td>

        <!-- REVISÓ -->
        <td  class="sin-borde" style="width: 50%; text-align: center; vertical-align: top; padding: 0 20px;">
            <div style="font-weight: bold; margin-bottom: 38px;">
                REVISÓ
            </div>
            <div>Norma Arellano Juárez</div>
            <div style="border-top: 1px solid #000; width: 70%; margin: 0 auto 4px auto;"></div>

            <div style="font-size: 8px;">
                Nombre y firma<br>
                Responsable de Docentes
            </div>
        </td>
    </tr>
</table>

</footer>

<main>

    <table border="1" cellpadding="0" cellspacing="0" width="100%">

        @php($no = 1)
        @if (isset($registros))

        @foreach ($registros as $registro)

            <tr>

                {{-- No. --}}
                <td width="2%" align="center">
                    {{ $no++ }}
                </td>

                {{-- Fecha --}}
                <td width="4%" align="center" class="peque">
                    {{ $registro->created_at
                        ->timezone('America/Mexico_City')
                        ->format('d-m-Y') }}
                </td>

                {{-- Nombre del usuario --}}
                <td width="17%">
                    &nbsp;{{ $registro->usuario->nombre }}
                </td>

                {{-- Semestre --}}
                <td width="6%" align="center">

                </td>

                {{-- Grupo --}}
                <td width="6%" align="center">
                    {{ $registro->usuario->grupo  }}
                </td>

                {{-- Carrera --}}
                <td width="7%" align="center">

                </td>

                {{-- UAC / Asignatura / Módulo / Submódulo --}}
                <td width="7%" align="center">
                </td>

                {{-- Tipo de usuario --}}
                <td width="3%" align="center">
                    {{ $registro->usuario->tipo == 'ALUMNO' ? 'X' : '' }}
                </td>

                <td width="3%" align="center">
                    {{ $registro->usuario->tipo == 'DOCENTE' ? 'X' : '' }}
                </td>

                <td width="3%" align="center">
                    {{ $registro->usuario->tipo == 'ADMINISTRATIVO' ? 'X' : '' }}
                </td>

                <td width="3%" align="center">
                    {{ $registro->usuario->tipo == 'EXTERNO' ? 'X' : '' }}
                </td>

                {{-- Actividad --}}
                <td width="16%">
                    {{ $registro->actividad->nombre ?? '' }}
                </td>

                {{-- Hora de entrada --}}
                <td width="5%" align="center">
                    {{ $registro->created_at
                        ->timezone('America/Mexico_City')
                        ->format('H:i') }}
                </td>

                {{-- Hora de salida --}}
                <td width="5%" align="center">
                    {{ $registro->ended_at
                        ? $registro->ended_at
                            ->timezone('America/Mexico_City')
                            ->format('H:i')
                        : '' }}
                </td>

                {{-- No. Equipo --}}
                <td width="5%" align="center">
                    {{ $registro->ip ?? '' }}
                </td>

                {{-- Observaciones --}}
                <td width="9%">
    
                </td>

            </tr>

        @endforeach
                
        @endif

        @if(isset($actividades))
        @foreach ($actividades as $actividad)

            <tr>

                {{-- No. --}}
                <td width="2%" align="center">
                    {{ $no++ }}
                </td>

                {{-- Fecha --}}
                <td width="4%" align="center" class="peque">
                    {{ $actividad->fecha_entrada
                        ? $actividad->fecha_entrada
                            ->format('d-m-Y')
                        : '' }}
                </td>

                {{-- Nombre del usuario --}}
                <td width="17%">
                    &nbsp;{{ $actividad->profesor ?? "" }}
                </td>

                {{-- Semestre --}}
                <td width="6%" align="center">
                        {{ $actividad->semestre ?? ""  }}
                </td>

                {{-- Grupo --}}
                <td width="6%" align="center">
                    {{ $actividad->grupo ?? ""  }}
                </td>

                {{-- Carrera --}}
                <td width="7%" align="center">
                    {{ $actividad->carrera ?? ""  }}
                </td>

                {{-- UAC / Asignatura / Módulo / Submódulo --}}
                <td width="7%" align="center">
                     {{ $actividad->asignatura ?? ""  }}
                </td>

                {{-- Tipo de usuario --}}
                <td width="3%" align="center">
                    
                </td>

                <td width="3%" align="center">
                     {{ $actividad->asignatura!="Administrativa" ? "X":""  }}
                </td>

                <td width="3%" align="center">
                  {{ $actividad->asignatura=="Administrativa" ? "X":""  }}
                </td>

                <td width="3%" align="center">
                   
                </td>

                {{-- Actividad --}}
                <td width="16%">
                    {{ $actividad->nombre ?? '' }}
                </td>

                {{-- Hora de entrada --}}
                <td width="5%" align="center">
                    {{ $actividad->fecha_entrada->format('H:i') }}
                </td>

                {{-- Hora de salida --}}
                <td width="5%" align="center">
                    {{ $actividad->ended_at
                        ? $actividad->ended_at
                            ->format('H:i')
                        : '' }}
                </td>

                {{-- No. Equipo --}}
                <td width="5%" align="center">
                    {{ $actividad->equipo ?? '' }}
                </td>

                {{-- Observaciones --}}
                <td width="9%">
    
                </td>

            </tr>

        @endforeach
        @endif

    </table>

</main>


</body>
</html>